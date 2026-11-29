# System Design Document (SDD) — Jaben?
**Version:** 1.0 (Baseline — Updated as modules are integrated)

---

## 1. High-Level Architecture
The system follows a three-tier client-server architecture:
1. **Presentation Layer:** Responsive HTML5/CSS3/JS web interfaces (and future Android app) communicating exclusively via `fetch()` HTTP requests.
2. **Application & Compute Layer:** PHP 8 REST endpoints handling authentication, validation, and database persistence, invoking compiled C/C++ binaries for compute-heavy tasks.
3. **Data Layer:** MySQL relational database (`jaben_db`) enforcing referential integrity via foreign keys.

---

## 2. Database Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o| DRIVERS : "has profile"
    USERS ||--o{ RIDES : "books as passenger"
    DRIVERS ||--o{ RIDES : "fulfills"
    RIDES ||--o| RATINGS : "receives"
    USERS ||--o{ RATINGS : "writes"

    USERS {
        int user_id PK
        string full_name
        string email UK
        string phone UK
        string password_hash
        enum role
        enum status
    }

    DRIVERS {
        int driver_id PK
        int user_id FK
        string license_no UK
        string vehicle_model
        string plate_number UK
        boolean is_online
        decimal current_lat
        decimal current_lng
        decimal rating_avg
    }

    RIDES {
        int ride_id PK
        int passenger_id FK
        int driver_id FK
        decimal pickup_lat
        decimal pickup_lng
        decimal dropoff_lat
        decimal dropoff_lng
        decimal distance_km
        int duration_min
        decimal estimated_fare
        decimal final_fare
        enum status
    }

    FARE_RULES {
        int rule_id PK
        decimal base_fare
        decimal per_km_rate
        decimal per_min_rate
        decimal surge_multiplier
    }

    RATINGS {
        int rating_id PK
        int ride_id FK
        int reviewer_id FK
        int reviewee_id FK
        tinyint score
        string comment
    }
```

---

## 3. Trip Lifecycle State Machine

```mermaid
stateDiagram-v2
    [*] --> REQUESTED : Passenger books ride
    REQUESTED --> MATCHED : C++ matcher assigns driver
    REQUESTED --> CANCELLED : Passenger cancels / No drivers
    MATCHED --> DRIVER_ARRIVED : Driver reaches pickup
    MATCHED --> CANCELLED : Passenger cancels
    DRIVER_ARRIVED --> IN_PROGRESS : Passenger boards
    IN_PROGRESS --> COMPLETED : Driver ends trip
    COMPLETED --> [*]
    CANCELLED --> [*]
```

---

## 4. Native C/C++ Engine CLI Contracts

### 4.1 Fare Calculator (`engine/bin/fare_calculator.exe`)
* **Command:** `fare_calculator.exe <distance_km> <duration_min> <base_fare> <per_km> <per_min> <surge>`
* **Stdout:** `{"estimated_fare": 245.50}`

### 4.2 Driver Matcher (`engine/bin/driver_matcher.exe`)
* **Command:** `driver_matcher.exe <pickup_lat> <pickup_lng> <drivers_csv_path>`
* **CSV Format:** `driver_id,current_lat,current_lng,rating_avg`
* **Stdout:** `{"matched_driver_id": 1, "distance_km": 1.25, "eta_min": 3}` or `{"matched_driver_id": null}`