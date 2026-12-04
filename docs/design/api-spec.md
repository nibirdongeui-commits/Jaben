# API Specification

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Nibir | All v1.0 endpoints for the design review |

Base URL: `http://localhost/Jaben/api`. All bodies are JSON. Login uses a PHP session cookie,
so the browser must send `credentials: 'include'` with `fetch()`.

## 1. Common rules
Every response has the same envelope:
```json
{ "success": true, "message": "Human-readable text", "data": { } }
```
| HTTP code | When |
|---|---|
| 200 | OK |
| 201 | Created (register, book ride) |
| 400 | Missing or invalid input |
| 401 | Not logged in, or wrong email/password |
| 403 | Logged in but wrong role, or account suspended (NFR-SEC-04) |
| 404 | Ride or user not found |
| 405 | Wrong HTTP method |
| 409 | Not allowed in the ride's current state (e.g. cancel after pickup) |
| 500 | Database or engine error |

Role check: every endpoint except register and login calls `require_role(...)` from `api/config/auth_guard.php`.

## 2. Auth

### POST `/auth/register.php`  (FR-AUTH-01, FR-AUTH-02)
Request:
```json
{ "full_name": "Tania Akter", "email": "tania@example.com", "phone": "01711111111",
  "password": "secret123", "role": "passenger" }
```
Drivers also send `"license_no"`, `"vehicle_model"`, `"plate_number"`.
Success 201: `data: { "user_id": 7, "role": "passenger" }`
Errors: 400 missing field / password under 6 characters / bad role; 409 email or phone already used.

### POST `/auth/login.php`  (FR-AUTH-03)
Request: `{ "email": "arif@jaben.com", "password": "password" }`
Success 200: `data: { "user_id": 2, "driver_id": null, "full_name": "Arif Rahman", "email": "arif@jaben.com", "role": "passenger" }`
Errors: 400 missing field; 401 wrong email or password; 403 account suspended.
The page then redirects by role: passenger → `public/passenger/`, driver → `public/driver/`, admin → `public/admin/`.

### POST `/auth/logout.php`  (FR-AUTH-04)
No body. Success 200: `data: null`. Ends the session.

## 3. Passenger  (role: passenger)

### POST `/passenger/estimate_fare.php`  (FR-PAS-02, FR-PAS-03, FR-FARE-01, FR-FARE-05, FR-SURGE-03)
Request:
```json
{ "pickup_lat": 23.7808, "pickup_lng": 90.4071, "dropoff_lat": 23.7509, "dropoff_lng": 90.3935 }
```
Server: distance_km = Haversine(pickup, drop-off); duration_min = ceil(distance_km / 20 × 60);
rates from the newest `fare_rules` row; runs `fare_calculator`.
Success 200:
```json
{ "distance_km": 3.60, "duration_min": 11, "estimated_fare": 167.70,
  "breakdown": { "base": 50.00, "distance_part": 79.20, "time_part": 38.50, "surge": 1.00, "surge_part": 0.00 } }
```
Errors: 400 missing or invalid coordinates; 500 engine error.

### POST `/passenger/book_ride.php`  (FR-PAS-04, FR-PAS-05, FR-MATCH-01 to 08)
Request: the 4 coordinates plus `"pickup_address"` and `"dropoff_address"` (text).
Server: re-calculates the fare (never trusts a fare sent by the browser), inserts the ride as
REQUESTED, writes the free online drivers to a CSV, runs `driver_matcher`.
- Driver found → ride becomes MATCHED with `driver_id`.
- No driver → ride becomes CANCELLED.
Success 201 (matched):
```json
{ "ride_id": 12, "status": "MATCHED", "estimated_fare": 167.70,
  "driver": { "driver_id": 1, "full_name": "Karim Uddin", "vehicle_model": "Toyota Axio",
              "plate_number": "DHK-GA-11-2345", "rating_avg": 4.90, "distance_km": 0.73, "eta_min": 3 } }
```
Success 200 (no driver): `{ "ride_id": 12, "status": "CANCELLED", "driver": null }` with message "No driver found".
Errors: 400 invalid input; 409 passenger already has an active ride; 500 engine error.

### GET `/passenger/ride_status.php?ride_id=12`  (FR-PAS-05, FR-PAS-06)
Polled every 3 seconds by the trip page. `ride_id` is optional (v1.1): without it the passenger's newest ride is returned, or `data: null` with message "No rides yet". This lets the page resume a trip after a reload.
The response also has `rated` (true or false) so the page knows whether to show the rating stars.
Success 200: `{ "ride_id": 12, "status": "DRIVER_ARRIVED", "estimated_fare": 167.70, "final_fare": null, "driver": { ...same as above... } }`
Errors: 404 ride not found or not this passenger's.

### POST `/passenger/cancel_ride.php`  (FR-PAS-07)
Request: `{ "ride_id": 12 }`. Allowed only in REQUESTED or MATCHED.
Success 200: `{ "ride_id": 12, "status": "CANCELLED" }`
Errors: 404; 409 "Ride can no longer be cancelled".

### POST `/passenger/rate_driver.php`  (FR-PAS-08)
Request: `{ "ride_id": 12, "score": 5, "comment": "Safe driver" }`. Ride must be COMPLETED and not yet rated.
Server saves the rating and updates `drivers.rating_avg`.
Success 201: `{ "rating_id": 4, "new_rating_avg": 4.92 }`
Errors: 400 score not 1 to 5; 404; 409 not completed or already rated.

## 4. Driver  (role: driver)

### POST `/driver/toggle_online.php`  (US-09)
Request: `{ "is_online": true }`. Success 200: `{ "is_online": true }`.
Error 409: cannot go offline during an active ride.

### POST `/driver/update_location.php`
Request: `{ "lat": 23.7808, "lng": 90.4071 }`. Success 200: `{ "lat": 23.7808, "lng": 90.4071 }`.
Error 400: coordinates out of range.

### GET `/driver/current_ride.php`  (US-10)
Polled every 3 seconds by the driver dashboard.
Changed in v1.1: the response also carries the driver's own state, so the dashboard needs one call.
Success 200: `{ "driver": { "is_online": true, "lat": 23.78, "lng": 90.40, "rating_avg": 4.9 }, "ride": { "ride_id": 12, "status": "MATCHED", "passenger_name": "Arif Rahman", "pickup_address": "...", "dropoff_address": "...", "pickup_lat": ..., "pickup_lng": ..., "dropoff_lat": ..., "dropoff_lng": ..., "distance_km": 3.6, "duration_min": 11, "estimated_fare": 167.70 } }`
Without an active ride, `ride` is `null`.

### POST `/driver/update_status.php`  (US-11, FR-PAS-06)
Request: `{ "ride_id": 12, "status": "DRIVER_ARRIVED" }`.
Only these changes are allowed (see `state-trip.md`):
MATCHED → DRIVER_ARRIVED → IN_PROGRESS → COMPLETED. On COMPLETED the server sets
`final_fare = estimated_fare` (FR-FARE-06) and `completed_at`.
Success 200: `{ "ride_id": 12, "status": "IN_PROGRESS", "final_fare": null }` (`final_fare` is set when the status is COMPLETED).
Errors: 400 unknown status; 404 not this driver's ride; 409 "Illegal status change".

## 5. Admin  (role: admin)

### GET `/admin/dashboard_stats.php`  (FR-ADM-01)
Success 200:
```json
{ "total_users": 6, "online_drivers": 2, "active_rides": 1, "total_revenue": 1250.75,
  "rides_per_day": [ { "date": "2026-12-04", "count": 5 } ] }
```
`active_rides` = status MATCHED, DRIVER_ARRIVED or IN_PROGRESS. `total_revenue` = sum of `final_fare` of COMPLETED rides.

### GET `/admin/manage_users.php`  (FR-ADM-02)
Success 200: list of `{ "user_id", "full_name", "email", "role", "status" }`.

### POST `/admin/manage_users.php`  (FR-ADM-02)
Request: `{ "user_id": 3, "status": "suspended" }` (or `"active"`).
Success 200: `{ "user_id": 3, "status": "suspended" }`. Errors: 400 bad status; 404; 409 admin cannot suspend themselves.

### GET `/admin/fare_rules.php`  (CR-01, FR-ADM-04, added in v1.1)
Success 200: `{ "current": { "rule_id": 2, "base_fare": 60, "per_km_rate": 25, "per_min_rate": 4, "surge_multiplier": 1.5, "updated_at": "..." }, "history": [ ...last 5 rows, newest first... ] }`

### POST `/admin/fare_rules.php`  (CR-01, FR-ADM-04, FR-ADM-05, added in v1.1)
Request: `{ "base_fare": 60, "per_km_rate": 25, "per_min_rate": 4, "surge_multiplier": 1.5 }`.
Adds a new `fare_rules` row; new estimates use it at once.
Success 201: same shape as GET (`current` is the new row).
Errors: 400 a value is missing, not a number, or out of range (base 0 to 1000, per-km 0 to 500, per-minute 0 to 100, surge 1.0 to 5.0); 403 not an admin.

## 6. Endpoint summary
| # | Method | Path | Role | Owner | Day |
|---|---|---|---|---|---|
| 1 | POST | /auth/register.php | any | Rakib | Thu |
| 2 | POST | /auth/login.php | any | Rakib | Thu |
| 3 | POST | /auth/logout.php | logged in | Rakib | Thu |
| 4 | POST | /passenger/estimate_fare.php | passenger | Rakib | Thu |
| 5 | POST | /passenger/book_ride.php | passenger | Rakib | Thu |
| 6 | GET | /passenger/ride_status.php | passenger | Rakib | Fri |
| 7 | POST | /passenger/cancel_ride.php | passenger | Rakib | Fri |
| 8 | POST | /passenger/rate_driver.php | passenger | Rakib | Fri |
| 9 | POST | /driver/toggle_online.php | driver | Rakib | Fri |
| 10 | POST | /driver/update_location.php | driver | Rakib | Fri |
| 11 | GET | /driver/current_ride.php | driver | Rakib | Fri |
| 12 | POST | /driver/update_status.php | driver | Rakib | Fri |
| 13 | GET | /admin/dashboard_stats.php | admin | Nafez | Thu |
| 14 | GET/POST | /admin/manage_users.php | admin | Nafez | Thu |
| 15 | GET/POST | /admin/fare_rules.php | admin | Nafez | Fri (CR-01) |