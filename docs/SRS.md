# Software Requirements Specification (SRS) — Jaben?
**Version:** 1.0 (Baseline — Subject to iterative updates during implementation)

---

## 1. Purpose & Scope
**Jaben?** automates point-to-point urban ride booking by connecting passengers with nearby available drivers, calculating transparent trip fares, and giving administrators real-time operational visibility.

---

## 2. Functional Requirements

### 2.1 Authentication & Account Management
* **FR-01:** Users must be able to register as either a `passenger` or `driver` with a unique email and phone number.
* **FR-02:** Driver registration must capture license number, vehicle model, and plate number.
* **FR-03:** Users must authenticate via email and password, receiving role-based session state.
* **FR-04:** Suspended accounts must be blocked from logging in or booking/accepting rides.

### 2.2 Passenger Module
* **FR-05:** Passengers must select pickup and drop-off coordinates on an interactive map.
* **FR-06:** The system must display estimated distance, duration, and fare before booking confirmation.
* **FR-07:** Passengers must be able to request a ride and view live trip status updates (`REQUESTED` to `COMPLETED`).
* **FR-08:** Passengers may cancel a ride prior to `IN_PROGRESS` status.
* **FR-09:** Upon trip completion, passengers must be able to submit a 1–5 star rating for the driver.

### 2.3 Driver Module
* **FR-10:** Drivers must be able to toggle availability between `ONLINE` and `OFFLINE`.
* **FR-11:** Online drivers must transmit updated latitude/longitude coordinates.
* **FR-12:** Drivers must view matched ride requests and advance trip stages (`DRIVER_ARRIVED` -> `IN_PROGRESS` -> `COMPLETED`).

### 2.4 Automated Matching & Fare Engine
* **FR-13:** Fare estimation must be computed by a compiled C binary using configurable base, per-km, per-minute, and surge parameters.
* **FR-14:** Driver matching must be computed by a compiled C++ binary using Haversine distance within a 5 km radius weighted by driver rating.

### 2.5 Administrative Monitoring
* **FR-15:** Administrators must view total users, online drivers, active trips, and cumulative revenue.
* **FR-16:** Administrators must be able to activate or suspend passenger and driver accounts.

---

## 3. Non-Functional Requirements
* **NFR-01 (Android Readiness):** All backend endpoints must return stateless JSON payloads over HTTP so a native Android client can consume the exact same API.
* **NFR-02 (Security):** Passwords must be hashed using `PASSWORD_BCRYPT`; all SQL queries must use PDO prepared statements; shell arguments passed to C/C++ binaries must be sanitized via `escapeshellarg()`.
* **NFR-03 (Performance):** Native C/C++ matching and fare calculations must execute in under 100 ms per request.