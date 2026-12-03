# Trip State Diagram

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-03 | Nafez | First draft for the design review |

The life of one ride. The states are the `rides.status` values in database/schema.sql.
Supports FR-PAS-04, FR-PAS-06, FR-PAS-07, FR-MATCH-06, US-11.

```mermaid
stateDiagram-v2
    [*] --> REQUESTED : Passenger clicks Book
    REQUESTED --> MATCHED : Matcher finds a driver
    REQUESTED --> CANCELLED : No driver within 5 km / passenger cancels
    MATCHED --> DRIVER_ARRIVED : Driver clicks Arrived
    MATCHED --> CANCELLED : Passenger cancels
    DRIVER_ARRIVED --> IN_PROGRESS : Driver clicks Start trip
    IN_PROGRESS --> COMPLETED : Driver clicks Complete
    COMPLETED --> [*]
    CANCELLED --> [*]
