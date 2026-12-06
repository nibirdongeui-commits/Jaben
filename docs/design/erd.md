# Entity-Relationship Diagram

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Nibir | First draft, matches database/schema.sql |

Implemented in `database/schema.sql`. Supports FR-AUTH-01, FR-PAS-04 to FR-PAS-08,
FR-ADM-01 to FR-ADM-03 and FR-FARE-02.

## 1. Diagram
```mermaid
erDiagram
    USERS ||--o| DRIVERS : "has driver profile"
    USERS ||--o{ RIDES : "books (as passenger)"
    DRIVERS ||--o{ RIDES : "is assigned"
    RIDES ||--o| RATINGS : "gets"
    USERS ||--o{ RATINGS : "writes (reviewer)"
    USERS ||--o{ RATINGS : "receives (reviewee)"

    USERS {
        int user_id PK
        varchar full_name
        varchar email UK
        varchar phone UK
        varchar password_hash
        enum role "passenger | driver | admin"
        enum status "active | suspended"
        timestamp created_at
    }
    DRIVERS {
        int driver_id PK
        int user_id FK,UK
        varchar license_no UK
        varchar vehicle_model
        varchar plate_number UK
        tinyint is_online
        decimal current_lat
        decimal current_lng
        decimal rating_avg
    }
    RIDES {
        int ride_id PK
        int passenger_id FK
        int driver_id FK "null until matched"
        decimal pickup_lat
        decimal pickup_lng
        varchar pickup_address
        decimal dropoff_lat
        decimal dropoff_lng
        varchar dropoff_address
        decimal distance_km
        int duration_min
        decimal estimated_fare
        decimal final_fare
        enum status
        timestamp requested_at
        timestamp completed_at
    }
    RATINGS {
        int rating_id PK
        int ride_id FK,UK
        int reviewer_id FK
        int reviewee_id FK
        tinyint score "1 to 5"
        varchar comment
        timestamp created_at
    }
    FARE_RULES {
        int rule_id PK
        decimal base_fare
        decimal per_km_rate
        decimal per_min_rate
        decimal surge_multiplier
        timestamp updated_at
    }
```

## 2. Tables
| Table | What it stores | Key rules |
|---|---|---|
| `users` | Every account (passenger, driver, admin) | email and phone unique; password stored hashed (FR-AUTH-02); `status` = suspended blocks login (FR-ADM-02) |
| `drivers` | Extra data for driver accounts | exactly one per driver user (`user_id` unique); `rating_avg` starts at 5.00 (new driver counts as 5.0, FR-MATCH-04) |
| `rides` | Every ride request and trip | `driver_id` empty until matched; `status` follows the trip state diagram; `final_fare` = `estimated_fare` at completion (FR-FARE-06); times stored (FR-ADM-03) |
| `ratings` | One rating per completed ride | `ride_id` unique (only one rating per ride); score 1 to 5 (FR-PAS-08) |
| `fare_rules` | Current fare rates | the newest row is used (FR-FARE-02); a new row is added when rates change (CR-01, Day 4) |

## 3. Relationships
| From | To | Type | Meaning |
|---|---|---|---|
| users | drivers | 1 to 0..1 | A user may have one driver profile |
| users | rides | 1 to many | A passenger books many rides |
| drivers | rides | 1 to many | A driver is assigned many rides over time |
| rides | ratings | 1 to 0..1 | A ride gets at most one rating |
| users | ratings | 1 to many (twice) | A user writes ratings and receives ratings |

## 4. Design decisions
- **One users table with a role column** instead of three tables: login works the same for everyone,
  and driver-only data lives in `drivers`.
- **Ride status as ENUM** with exactly the 6 states of the trip state diagram, so the database
  itself rejects unknown states.
- **`fare_rules` keeps history:** a rate change inserts a new row, so old rides keep the price they
  were quoted.
- **Normalisation:** every table is in 3rd normal form; the only stored total is
  `drivers.rating_avg`, kept for speed and recalculated when a rating is saved.
- **Seed data:** 1 admin, 2 passengers, 3 drivers (2 online near Dhaka) and the default fare rule,
  enough to demo a full ride. All seed passwords are `password`.