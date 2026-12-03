# Use Cases

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Shakib | First draft for the design review |

Based on docs/requirements/user-stories.md (US-01 to US-13) and the SRS.

## 1. Use case diagram
Actors are on the outside; use cases are inside the Jaben system box.
"include" means the use case always uses the other one.

```mermaid
flowchart LR
    Passenger(["👤 Passenger"])
    Driver(["👤 Driver"])
    Admin(["👤 Admin"])
    Engine(["⚙ Matching Engine"])

    subgraph Jaben["Jaben system"]
        UC1(["Register"])
        UC2(["Log in / Log out"])
        UC3(["Estimate fare"])
        UC4(["Book ride"])
        UC5(["Follow trip status"])
        UC6(["Cancel ride"])
        UC7(["Rate driver"])
        UC8(["Go online / offline"])
        UC9(["See assigned ride"])
        UC10(["Update trip status"])
        UC11(["Complete trip"])
        UC12(["View dashboard totals"])
        UC13(["Suspend / reactivate user"])
    end

    Passenger --- UC1
    Passenger --- UC2
    Passenger --- UC3
    Passenger --- UC4
    Passenger --- UC5
    Passenger --- UC6
    Passenger --- UC7
    Driver --- UC1
    Driver --- UC2
    Driver --- UC8
    Driver --- UC9
    Driver --- UC10
    Driver --- UC11
    Admin --- UC2
    Admin --- UC12
    Admin --- UC13
    UC4 -. "include" .-> UC3
    UC4 --- Engine
    UC11 -. "include" .-> UC10
```

| Use case | Actor(s) | User story | Requirements |
|---|---|---|---|
| Register | Passenger, Driver | US-01 | FR-AUTH-01, FR-AUTH-02 |
| Log in / Log out | All | US-01 | FR-AUTH-03, FR-AUTH-04 |
| Estimate fare | Passenger | US-02, US-03 | FR-PAS-02, FR-PAS-03, FR-FARE-01, FR-FARE-05 |
| Book ride | Passenger, Matching Engine | US-04, US-05 | FR-PAS-04, FR-PAS-05, FR-MATCH-01 to 08 |
| Follow trip status | Passenger | US-06 | FR-PAS-06 |
| Cancel ride | Passenger | US-07 | FR-PAS-07 |
| Rate driver | Passenger | US-08 | FR-PAS-08 |
| Go online / offline | Driver | US-09 | (driver module) |
| See assigned ride | Driver | US-10 | FR-PAS-04 |
| Update trip status / Complete trip | Driver | US-11 | FR-PAS-06, FR-FARE-06 |
| View dashboard totals | Admin | US-12 | FR-ADM-01 |
| Suspend / reactivate user | Admin | US-13 | FR-ADM-02 |

## 2. Use case description: Book ride
| Field | Description |
|---|---|
| ID | UC-04 |
| Actors | Passenger (primary), Matching Engine (secondary) |
| Goal | The passenger gets a driver assigned for a trip |
| Precondition | The passenger is logged in and has no active ride |
| Trigger | The passenger clicks **Book** after seeing the fare |
| Postcondition (success) | A ride exists with status MATCHED and an assigned driver |
| Postcondition (failure) | The ride is stored as CANCELLED and the passenger is told no driver was found |
| Requirements | FR-PAS-01, FR-PAS-02, FR-PAS-04, FR-PAS-05, FR-MATCH-01 to FR-MATCH-08, NFR-USE-01 |

**Main flow**
1. The passenger clicks the pickup point on the map.
2. The passenger clicks the drop-off point on the map.
3. The system shows the estimated fare and its breakdown (includes UC-03 Estimate fare).
4. The passenger clicks **Book**.
5. The system saves the ride as REQUESTED.
6. The system asks the Matching Engine for the best online driver within 5 km.
7. The engine returns a driver.
8. The system saves the ride as MATCHED with that driver.
9. The system shows the driver's name, vehicle, plate number, rating and ETA.

**Alternative flows**
- **3a. Surge above 1.0:** the fare shows the surge multiplier before the Book button (FR-SURGE-03).
- **4a. Passenger changes their mind:** they pick a new point; the flow goes back to step 3.
- **7a. No driver within 5 km:** the system saves the ride as CANCELLED and shows "No driver found, please try again" (FR-MATCH-06).
- **5a. Passenger already has an active ride:** the system shows "You already have an active ride" and opens the trip page.
- **Any step: engine or database error:** the system shows "Something went wrong, please try again" and nothing is booked.

## 3. Use case description: Complete trip
| Field | Description |
|---|---|
| ID | UC-11 |
| Actors | Driver (primary), Passenger (sees the result) |
| Goal | The driver takes the passenger from pickup to drop-off and closes the ride |
| Precondition | The driver is logged in, online, and a ride is assigned (status MATCHED) |
| Trigger | The driver sees the assigned ride on the dashboard |
| Postcondition | The ride is COMPLETED with final fare = estimated fare; the passenger can rate the driver |
| Requirements | FR-PAS-06, FR-FARE-06, FR-PAS-08, US-10, US-11 |

**Main flow**
1. The dashboard shows the assigned ride: pickup, drop-off, fare and passenger name.
2. The driver reaches the pickup and clicks **Arrived**. Status becomes DRIVER_ARRIVED.
3. The passenger's trip page shows "Driver has arrived" within 3 seconds.
4. The passenger gets in; the driver clicks **Start trip**. Status becomes IN_PROGRESS.
5. The passenger's Cancel button disappears.
6. At the drop-off the driver clicks **Complete**. Status becomes COMPLETED.
7. The system sets the final fare to the estimated fare.
8. The driver sees "Trip completed, ৳ fare"; the passenger sees the final fare and a rating form.

**Alternative flows**
- **2a. Passenger cancels before step 4:** the ride becomes CANCELLED; the driver's dashboard shows "Ride cancelled by passenger" and goes back to waiting.
- **Any step: driver clicks a button out of order:** buttons only appear for the next allowed step, and the server refuses illegal changes (409).
