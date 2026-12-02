# REST API Specification — Jaben?
**Base URL:** `http://localhost/Jaben/api`  
**Response Envelope:** Every endpoint returns JSON in the following format:
```json
{
  "success": true,
  "message": "Human-readable status message",
  "data": {}
}
```

---

## 1. Authentication Endpoints (Implemented)

### `POST /auth/register.php`
Registers a new passenger or driver account.
* **Request Body:**
  ```json
  {
    "full_name": "Rahim Ahmed",
    "email": "rahim@example.com",
    "phone": "01711111111",
    "password": "password123",
    "role": "passenger"
  }
  ```
  *(If `role` is `"driver"`, also include `"license_no"`, `"vehicle_model"`, and `"plate_number"`.)*

### `POST /auth/login.php`
Authenticates user credentials and initializes session state.
* **Request Body:**
  ```json
  {
    "email": "arif@jaben.com",
    "password": "password"
  }
  ```

### `POST /auth/logout.php`
Destroys active user session.

---

## 2. Planned Endpoints (In Development)
* `POST /passenger/estimate_fare.php` — Invokes `fare_calculator.exe` and returns estimated fare.
* `POST /passenger/book_ride.php` — Creates ride record and invokes `driver_matcher.exe`.
* `GET /passenger/ride_status.php?ride_id={id}` — Returns current trip state and assigned driver info.
* `POST /passenger/rate_driver.php` — Saves 1–5 rating and recalculates driver average.
* `POST /driver/toggle_online.php` — Updates driver availability (`is_online`).
* `POST /driver/update_location.php` — Updates driver GPS coordinates.
* `POST /driver/update_status.php` — Advances ride through `DRIVER_ARRIVED`, `IN_PROGRESS`, `COMPLETED`.
* `GET /admin/dashboard_stats.php` — Returns KPI metrics and active rides list.
* `POST /admin/manage_users.php` — Toggles user status between `active` and `suspended`.