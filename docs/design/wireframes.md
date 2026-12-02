# Wireframes

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Shakib | Login, register, booking, trip status, driver dashboard |

Low-fidelity wireframes. Layout uses Bootstrap 5; maps use Leaflet + OpenStreetMap.
The admin dashboard wireframe is in docs/design/admin-wireframe.md (Nafez).

## 1. Login (US-01, FR-AUTH-03)
File: `public/index.html`
```
+------------------------------------------------+
|  JABEN                                          |
+------------------------------------------------+
|                                                |
|            Log in to Jaben                     |
|                                                |
|   Email     [______________________]           |
|   Password  [______________________]           |
|                                                |
|             [      Log in       ]              |
|                                                |
|   ! Invalid email or password   (red, hidden)  |
|                                                |
|   No account?  Register                        |
+------------------------------------------------+
```
- After login: passenger → booking page, driver → driver dashboard, admin → admin dashboard.

## 2. Register (US-01, FR-AUTH-01)
File: `public/register.html`
```
+------------------------------------------------+
|  JABEN                                          |
+------------------------------------------------+
|   Create an account                            |
|                                                |
|   I am a:  (o) Passenger   ( ) Driver          |
|   Full name [______________________]           |
|   Email     [______________________]           |
|   Phone     [______________________]           |
|   Password  [______________________]           |
|                                                |
|   -- shown only for Driver --                  |
|   License no.   [__________________]           |
|   Vehicle model [__________________]           |
|   Plate number  [__________________]           |
|                                                |
|             [     Register      ]              |
|   Already have an account?  Log in             |
+------------------------------------------------+
```

## 3. Passenger booking (US-02, US-03, US-04, FR-PAS-01 to FR-PAS-05)
File: `public/passenger/index.html`
```
+------------------------------------------------------------------+
|  JABEN        Hi, Tania                              [Log out]    |
+------------------------------------------------------------------+
|                                        |  Book a ride             |
|                                        |                          |
|                                        |  Pickup:   (click map)   |
|             LEAFLET MAP                |  Drop-off: (click map)   |
|                                        |                          |
|        (P) pickup marker               |  Distance   3.60 km      |
|                 \                      |  Time       11 min       |
|                  \                     |  ----------------------  |
|                   (D) drop-off marker  |  Base         ৳ 50.00    |
|                                        |  Distance     ৳ 79.20    |
|                                        |  Time         ৳ 38.50    |
|                                        |  Surge x1.0   ৳ 0.00     |
|                                        |  Total       ৳ 167.70    |
|                                        |                          |
|                                        |  [       Book       ]    |
|                                        |  [   Clear points   ]    |
+------------------------------------------------------------------+
|  Map data © OpenStreetMap contributors                            |
+------------------------------------------------------------------+
```
- First click = pickup, second click = drop-off; the fare appears by itself.
- After **Book**: a spinner "Finding a driver..." then the trip status page,
  or the message "No driver found, please try again".
- On a phone the panel goes under the map.

## 4. Trip status (US-05, US-06, US-07, US-08, FR-PAS-05 to FR-PAS-08)
File: `public/passenger/trip.html`
```
+------------------------------------------------------------------+
|  JABEN        Hi, Tania                              [Log out]    |
+------------------------------------------------------------------+
|  Your ride                                                        |
|                                                                   |
|  [x] Requested -> [x] Matched -> [ ] Arrived -> [ ] On trip -> [ ] Done |
|                                                                   |
|  +-------------------------------+   +--------------------------+ |
|  | Driver: Karim Uddin   ★ 4.90  |   |                          | |
|  | Toyota Axio                    |   |     small map: driver,   | |
|  | Plate: DHK-GA-11-2345          |   |     pickup, drop-off     | |
|  | Arrives in about 3 min         |   |                          | |
|  +-------------------------------+   +--------------------------+ |
|                                                                   |
|  Fare: ৳ 167.70                                                   |
|                                                                   |
|  [ Cancel ride ]   (only before the trip starts)                  |
|                                                                   |
|  -- after COMPLETED --                                            |
|  Rate your driver:  ☆ ☆ ☆ ☆ ☆                                     |
|  Comment [_____________________________]   [ Submit rating ]      |
+------------------------------------------------------------------+
```
- The page asks the server for the status every 3 seconds.

## 5. Driver dashboard (US-09, US-10, US-11)
File: `public/driver/index.html`
```
+------------------------------------------------------------------+
|  JABEN DRIVER     Karim Uddin  ★ 4.90                [Log out]    |
+------------------------------------------------------------------+
|  Status:  [ OFFLINE |(ONLINE)]   <- switch                        |
|                                                                   |
|  +--------------------------------+  +--------------------------+ |
|  |                                |  | Current ride             | |
|  |        LEAFLET MAP             |  |                          | |
|  |   (me) my location             |  | Passenger: Arif Rahman   | |
|  |   click map = move me          |  | Pickup:  Farmgate        | |
|  |   (P) pickup  (D) drop-off     |  | Drop-off: Dhanmondi 27   | |
|  |                                |  | Fare:  ৳ 167.70          | |
|  |                                |  | Status: MATCHED          | |
|  |                                |  |                          | |
|  |                                |  | [ Arrived ]              | |
|  |                                |  | [ Start trip ] (grey)    | |
|  |                                |  | [ Complete ]   (grey)    | |
|  +--------------------------------+  +--------------------------+ |
|                                                                   |
|  No ride:  "Waiting for a ride request..."                        |
+------------------------------------------------------------------+
```
- Only the next allowed button is active: Arrived → Start trip → Complete.
- Location is simulated: clicking the map moves the driver (no real GPS, SRS 2.5).
- The page checks for a new ride every 3 seconds.

## 6. Screen flow
```mermaid
flowchart LR
    Login --> Register
    Register --> Login
    Login -- passenger --> Booking
    Booking -- Book --> Trip[Trip status]
    Trip -- completed / cancelled --> Booking
    Login -- driver --> DriverDash[Driver dashboard]
    Login -- admin --> AdminDash[Admin dashboard]
```
