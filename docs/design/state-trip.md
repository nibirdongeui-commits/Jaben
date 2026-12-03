
# Trip State Diagram

| Version | Date | Author | Change |
|---|---|---|---|
| 0.2 | 2026-12-03 | Nafez | Corrected first draft for design review |

The life of one ride. The states are the `rides.status` values in `database/schema.sql`. Supports FR-PAS-04, FR-PAS-06, FR-PAS-07, FR-MATCH-06, US-11.

## State transitions

```mermaid
stateDiagram-v2
    [*] --> REQUESTED
    REQUESTED --> MATCHED: Driver found
    REQUESTED --> CANCELLED: No driver within 5 km / passenger cancels
    MATCHED --> DRIVER_ARRIVED: Driver clicks Arrived
    MATCHED --> CANCELLED: Passenger cancels
    DRIVER_ARRIVED --> IN_PROGRESS: Driver clicks Start trip
    IN_PROGRESS --> COMPLETED: Driver clicks Complete
    COMPLETED --> [*]
    CANCELLED --> [*]
```

## State descriptions

| State | Meaning |
|---|---|
| REQUESTED | Passenger has requested a ride |
| MATCHED | A driver has been assigned |
| DRIVER_ARRIVED | Driver has arrived at the pickup location |
| IN_PROGRESS | The ride has started |
| COMPLETED | The ride has finished |
| CANCELLED | The ride has been cancelled |

## Important rules

- A new ride starts in `REQUESTED`.
- A ride moves to `MATCHED` when a driver is found.
- A ride can be cancelled before it starts.
- Only a ride in `DRIVER_ARRIVED` can move to `IN_PROGRESS`.
- A completed or cancelled ride is a terminal state.
