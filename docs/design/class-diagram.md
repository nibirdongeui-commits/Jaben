# Class Diagram

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Nibir | First draft for the design review |

The logical view of the system (course template section 4). PHP is written as plain scripts,
so each class maps to a table and the endpoints that act on it (see section 2).

## 1. Diagram
```mermaid
classDiagram
    class User {
        <<abstract>>
        +int userId
        +string fullName
        +string email
        +string phone
        -string passwordHash
        +Role role
        +Status status
        +register()
        +login(email, password) bool
        +logout()
    }
    class Passenger {
        +estimateFare(pickup, dropoff) FareEstimate
        +bookRide(pickup, dropoff) Ride
        +cancelRide(rideId)
        +rateDriver(rideId, score, comment) Rating
    }
    class Driver {
        +int driverId
        +string licenseNo
        +string vehicleModel
        +string plateNumber
        +bool isOnline
        +float currentLat
        +float currentLng
        +float ratingAvg
        +toggleOnline(bool)
        +updateLocation(lat, lng)
        +currentRide() Ride
        +updateRideStatus(rideId, status)
    }
    class Admin {
        +dashboardStats() Stats
        +setUserStatus(userId, status)
    }
    class Ride {
        +int rideId
        +Location pickup
        +Location dropoff
        +float distanceKm
        +int durationMin
        +float estimatedFare
        +float finalFare
        +RideStatus status
        +datetime requestedAt
        +datetime completedAt
        +canCancel() bool
        +advanceTo(RideStatus) bool
    }
    class FareRule {
        +float baseFare
        +float perKmRate
        +float perMinRate
        +float surgeMultiplier
        +current() FareRule
    }
    class Rating {
        +int score
        +string comment
    }
    class FareCalculator {
        <<C program>>
        +calculate(distance, duration, rule) FareEstimate
    }
    class DriverMatcher {
        <<C++ program>>
        +findBest(pickup, drivers) Match
    }
    class RideStatus {
        <<enumeration>>
        REQUESTED
        MATCHED
        DRIVER_ARRIVED
        IN_PROGRESS
        COMPLETED
        CANCELLED
    }

    User <|-- Passenger
    User <|-- Driver
    User <|-- Admin
    Passenger "1" --> "0..*" Ride : books
    Driver "1" --> "0..*" Ride : drives
    Ride "1" --> "0..1" Rating : has
    Ride --> RideStatus
    Ride ..> FareRule : priced with
    Passenger ..> FareCalculator : uses (via API)
    Passenger ..> DriverMatcher : uses (via API)
```

## 2. Class-to-code mapping (course template section 6)
| Class | Table | Code |
|---|---|---|
| User | `users` | `api/auth/*.php`, `api/config/auth_guard.php` |
| Passenger | `users` (role = passenger) | `api/passenger/*.php` |
| Driver | `users` + `drivers` | `api/driver/*.php` |
| Admin | `users` (role = admin) | `api/admin/*.php` |
| Ride | `rides` | `api/passenger/book_ride.php`, `ride_status.php`, `cancel_ride.php`, `api/driver/update_status.php` |
| FareRule | `fare_rules` | read in `estimate_fare.php`, changed by CR-01 |
| Rating | `ratings` | `api/passenger/rate_driver.php` |
| FareCalculator | - | `engine/src/fare.c`, `fare_calculator.c` |
| DriverMatcher | - | `engine/src/matcher.cpp`, `driver_matcher.cpp` |

## 3. Design notes
- **Inheritance:** Passenger, Driver and Admin share login and profile data, so they extend User.
  In the database this is one `users` table with a `role` column (single-table inheritance).
- **Encapsulation:** `passwordHash` is private; only `login()` checks it.
- **Ride owns its rules:** `canCancel()` and `advanceTo()` hold the state rules, so every endpoint
  checks a status change the same way.