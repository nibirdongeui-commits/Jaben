# Sequence Diagrams

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Nibir | Book a ride, driver advances trip |

Course template section 4. Supports US-02, US-04, US-05, US-06, US-10, US-11.

## 1. Book a ride (FR-PAS-02, FR-PAS-04, FR-PAS-05)
```mermaid
sequenceDiagram
    actor P as Passenger
    participant UI as Booking page
    participant API as PHP API
    participant DB as MySQL
    participant F as fare_calculator (C)
    participant M as driver_matcher (C++)

    P->>UI: Click pickup and drop-off on map
    UI->>API: POST estimate_fare.php (coordinates)
    API->>DB: SELECT newest fare_rules row
    DB-->>API: base, per_km, per_min, surge
    API->>API: distance (Haversine), duration
    API->>F: run with 6 escaped arguments
    F-->>API: {"estimated_fare": 167.70, breakdown}
    API-->>UI: 200 fare + breakdown
    UI-->>P: Show ৳ 167.70 and breakdown

    P->>UI: Click Book
    UI->>API: POST book_ride.php
    API->>F: re-calculate fare
    F-->>API: fare
    API->>DB: INSERT ride (REQUESTED)
    API->>DB: SELECT online drivers not on a ride
    DB-->>API: driver rows
    API->>API: write drivers to temp CSV
    API->>M: run with pickup lat, lng, CSV path
    alt driver found
        M-->>API: {"matched_driver_id": 1, "distance_km": 0.73, "eta_min": 3}
        API->>DB: UPDATE ride SET driver_id = 1, status = MATCHED
        API-->>UI: 201 ride + driver details
        UI-->>P: Show driver name, plate, rating, ETA
    else no driver within 5 km
        M-->>API: {"matched_driver_id": null}
        API->>DB: UPDATE ride SET status = CANCELLED
        API-->>UI: 200 "No driver found"
        UI-->>P: Show "No driver found, try again"
    end
```

## 2. Driver advances the trip (FR-PAS-06, US-10, US-11)
```mermaid
sequenceDiagram
    actor D as Driver
    participant DUI as Driver dashboard
    participant API as PHP API
    participant DB as MySQL
    participant PUI as Passenger trip page

    loop every 3 s
        DUI->>API: GET current_ride.php
        API->>DB: SELECT active ride for this driver
        API-->>DUI: ride (MATCHED) with pickup, drop-off, fare
    end
    D->>DUI: Click Arrived
    DUI->>API: POST update_status.php (DRIVER_ARRIVED)
    API->>API: check MATCHED → DRIVER_ARRIVED is allowed
    API->>DB: UPDATE ride status
    API-->>DUI: 200
    loop every 3 s
        PUI->>API: GET ride_status.php
        API-->>PUI: status DRIVER_ARRIVED
    end
    D->>DUI: Click Start trip
    DUI->>API: POST update_status.php (IN_PROGRESS)
    API->>DB: UPDATE ride status
    D->>DUI: Click Complete
    DUI->>API: POST update_status.php (COMPLETED)
    API->>DB: UPDATE status, final_fare = estimated_fare, completed_at = now
    API-->>DUI: 200
    PUI->>API: GET ride_status.php
    API-->>PUI: COMPLETED, final fare
    PUI-->>PUI: Show rating form
    Note over API: Any other change (e.g. MATCHED → COMPLETED)<br/>returns 409 "Illegal status change"
```