
# Requirements Traceability Matrix

**Project:** Jaben — Ride-Hailing Web Platform  
**Document:** Requirements Traceability Matrix  
**Version:** 1.2  
**Author:** Nafez  
**Date:** 2026-12-05  
**Change in 1.2:** status of every requirement updated after the v1.0 regression run (`docs/TEST_REPORT.md`). Test IDs: unit F/M and command-line C = `docs/ENGINE_TEST_REPORT.md`; TC-* = Postman; S1 to S18 = browser checks in `docs/TEST_REPORT.md` section 4.

## 1. Purpose

This document maps the functional and non-functional requirements defined in the Software Requirements Specification (SRS) to their corresponding user stories and verification activities.

It ensures that requirements are accounted for during design, development, and testing.

## 2. Traceability Matrix

### 2.1 Authentication Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-AUTH-01 | Register as a passenger or driver using name, email, phone number and password. | US-01 | Must | Functional test | Verified: S2 (browser) |
| FR-AUTH-02 | Store passwords as secure hashes rather than plain text. | US-01 | Must | Security test | Verified: code check `password_hash` in register.php; bcrypt hashes in `users` |
| FR-AUTH-03 | Authenticate users and direct passengers to the booking page, drivers to the driver dashboard, and admins to the admin dashboard. | US-01 | Must | Functional test | Verified: TC-AUTH-03, TC-ADM-01, S3, S5, S14 |
| FR-AUTH-04 | Allow users to log out and end their active session. | US-01 | Must | Functional test | Verified: TC-AUTH-04, TC-AUTH-05 |

### 2.2 Passenger Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-PAS-01 | Select pickup and drop-off locations on a map. | US-04 | Must | UI / functional test | Verified: S4 |
| FR-PAS-02 | Display an estimated fare before booking a ride. | US-02 | Must | Functional test | Verified: TC-FARE-01, S4 |
| FR-PAS-03 | Show base fare, distance charge and surge component. | US-03 | Should | Functional test | Verified: TC-FARE-01, S4 |
| FR-PAS-04 | Book a ride and assign the best available driver within 60 seconds or report no driver found. | US-04 | Must | Integration test | Verified: TC-PAS-01, S7 |
| FR-PAS-05 | Display the matched driver's name, vehicle number and rating. | US-05 | Must | Functional test | Verified: TC-PAS-01, S7 |
| FR-PAS-06 | Display ride status to the passenger. | US-06 | Must | Functional test | Verified: TC-PAS-03, TC-PAS-05, S9 |
| FR-PAS-07 | Allow the passenger to cancel a ride before pickup. | US-07 | Must | Functional test | Verified: TC-PAS-10, TC-PAS-11, S12 |
| FR-PAS-08 | Allow the passenger to rate the driver from 1 to 5 after ride completion. | US-08 | Should | Functional test | Verified: TC-PAS-06 to 08, S11 |

### 2.3 Driver Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-DRI-01 | Allow the driver to switch availability between online and offline. | US-09 | Must | Functional test | Verified: TC-DRV-01, TC-DRV-05, S5, S13 |
| FR-DRI-03 | Allow the driver to view pickup location, drop-off location and fare for an assigned ride. | US-10 | Must | Functional test | Verified: TC-DRV-04, S8 |
| FR-DRI-04 | Allow the driver to update ride status to arrived, in progress and completed in the correct order. | US-11 | Must | State-transition test | Verified: TC-DRV-06 to 09, S9 |

### 2.4 Fare and Surge Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-FARE-01 | Calculate estimated fare using the specified fare formula and round to two decimal places. | US-02 | Must | Unit test | Verified: unit F1 to F3, F10 |
| FR-FARE-02 | Read fare parameters from the fare_rules table using the specified default values. | US-02 | Must | Integration test | Verified: TC-FARE-01 (default rates), TC-CR01-04 (new row used) |
| FR-FARE-03 | Reject negative distance, duration or rates. | — | Must | Boundary / unit test | Verified: unit F7, F8 |
| FR-FARE-04 | Reject non-numeric input, including NaN and infinity. | — | Must | Boundary / unit test | Verified: unit F9, command-line C3 |
| FR-FARE-05 | Return base, distance, time and surge components for display. | US-03 | Should | Unit / API test | Verified: unit F11 to F13, TC-FARE-01 |
| FR-FARE-06 | Keep the completed ride fare equal to the booking estimate. | US-02 | Should | Integration test | Verified: TC-DRV-09, TC-PAS-05, S10 |
| FR-SURGE-01 | Restrict the surge multiplier to values between 1.0 and 5.0 inclusive. | US-02 | Must | Boundary / unit test | Verified: unit F4 to F6, TC-CR01-02 |
| FR-SURGE-02 | Let the admin change fare rules, including surge (CR-01). | — | Should | API test TC-CR01-01, TC-CR01-02 | Verified: TC-CR01-01 to 05, S16 |
| FR-SURGE-03 | Display the surge multiplier before booking confirmation when it is above 1.0. | US-03 | Should | UI / functional test | Verified: S16 (surge label and "Busy time" warning shown) |

### 2.5 Driver Matching Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-MATCH-01 | Consider only online drivers who are not currently on another ride. | US-04, US-09 | Must | Integration test | Verified: TC-PAS-01 (online driver matched), code check `book_ride.php` |
| FR-MATCH-02 | Calculate driver-to-pickup distance using Haversine distance. | US-04 | Must | Unit test | Verified: unit M1, M2 |
| FR-MATCH-03 | Ignore drivers more than 5.0 km from the pickup location. | US-04 | Must | Boundary / unit test | Verified: unit M4 to M6 |
| FR-MATCH-04 | Calculate eligible driver scores using distance and rating, with the specified rating defaults. | US-04 | Must | Unit test | Verified: unit M8, M9, M17 |
| FR-MATCH-05 | Break score ties by distance, then by lower driver ID. | US-04 | Must | Unit test | Verified: unit M7, M10 |
| FR-MATCH-06 | Report no driver found within 60 seconds when no eligible driver is available. | US-04 | Must | Integration test | Verified: command-line C6 (`matched_driver_id: null`) |
| FR-MATCH-07 | Return ETA in whole minutes using an average city speed of 20 km/h and a minimum of one minute. | US-04 | Should | Unit test | Verified: unit M12 |
| FR-MATCH-08 | Skip invalid-coordinate or malformed driver records without crashing. | US-04 | Must | Robustness test | Verified: unit M11, M15 |

### 2.6 Administration Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-ADM-01 | Display total users, online drivers, active rides and revenue on the admin dashboard. | US-12 | Must | Functional test | Verified: TC-ADM-02, TC-ADM-05, S14 |
| FR-ADM-02 | Allow the admin to suspend or reactivate a user. | US-13 | Should | Functional / authorization test | Verified: TC-ADM-03, S15 |
| FR-ADM-03 | Store each ride's times, pickup, drop-off and fare. | US-12 | Must | Database / integration test | Verified: TC-PAS-05 (times and final fare stored) |
| FR-ADM-04 | Save new fare rates as a new fare_rules row; the newest row is used (CR-01). | — | Should | API test TC-CR01-02, TC-CR01-03 | Verified: TC-CR01-03, TC-CR01-04 |
| FR-ADM-05 | Reject fare rates outside the allowed ranges (CR-01). | — | Must | API test TC-CR01-04, boundary test | Verified: TC-CR01-02, S17 |

### 2.7 Non-Functional Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| NFR-PERF-01 | Fare estimate API responds in under 1 second on the demonstration laptop. | US-02 | Must | Performance test | Verified: Postman average 17 ms; engine_timing I2 |
| NFR-PERF-02 | Driver matcher responds in under 500 milliseconds for 1,000 online drivers. | US-04 | Should | Performance test | Verified: unit M18, engine_timing I4 |
| NFR-SEC-01 | Store passwords using PHP password_hash with bcrypt. | US-01 | Must | Security inspection / test | Verified: code check register.php / login.php |
| NFR-SEC-02 | Handle values passed to engine programs using escapeshellarg(). | — | Must | Security inspection | Verified: TC-SEC-01, engine_timing I5 (v1.0 runs the engine with no shell at all, see ENGINE_TEST_REPORT section 6) |
| NFR-SEC-03 | Use prepared statements for SQL queries. | — | Must | Code inspection / security test | Verified: code check (PDO prepared statements in every endpoint) |
| NFR-SEC-04 | Reject driver and admin API requests without the required role using HTTP 403. | US-09, US-12 | Must | Authorization test | Verified: TC-SEC-02, TC-SEC-03 |
| NFR-REL-01 | Identical fare and matching inputs produce identical outputs. | — | Must | Repeatability test | Verified: unit M10, engine_timing (20 identical runs) |
| NFR-REL-02 | All engine unit tests shall pass before an engine change is merged. | — | Must | Automated test suite | Verified: GitHub Actions CI runs all engine tests on every PR |
| NFR-USE-01 | A new passenger can book a ride within four clicks or fewer after login. | US-04 | Should | Usability test | Verified: S7 (pickup, drop-off, Book = 3 clicks) |
| NFR-USE-02 | Display fares in BDT with two decimal places and the ৳ symbol. | US-02 | Should | UI inspection / test | Verified: S4 |
| NFR-PORT-01 | Run on Windows 10/11 and Linux with XAMPP, PHP 8 and MySQL 8. | — | Must | Environment compatibility test | Verified: Windows XAMPP (Run B) and Linux (Run A) |
| NFR-PORT-02 | Build engine programs using build.bat or build.sh with GCC/G++. | — | Must | Build verification | Verified: build.bat (Windows), build.sh (CI) |
| NFR-MAIN-01 | Keep fare and matching logic separate from command-line wrappers for unit testing. | — | Should | Architecture / code inspection | Verified: code check (`fare.c`, `matcher.cpp` separate from wrappers) |

## 3. Traceability Status

| Status | Meaning |
|---|---|
| Specified | Requirement documented in the SRS |
| Designed | Requirement represented in the system design |
| Implemented | Requirement implemented in the system |
| Verified | Requirement successfully tested |

## 4. Notes

- Requirement IDs, descriptions and priorities match SRS version 1.1.
- User Story IDs follow the user stories documented in the SRS and user-stories.md.
- A dash (—) means the requirement has no direct user story and is checked through technical or system verification.
- FR-DRI-02 is intentionally excluded because its behavior duplicates FR-MATCH-01.
- FR-DRI-05 is not present in the current SRS.
- FR-SURGE-02 moved from Won't to Should by change request CR-01 (SRS v1.1) and is implemented in v1.0.
- Verified means at least one listed test passed in the v1.0 regression run.
- If a browser check (S1 to S18) fails, change that row back to Implemented and open a bug issue.

## 5. Design References

| Requirement Group | Design Reference |
|---|---|
| FR-AUTH | [API Specification](design/api-spec.md), [ERD](design/erd.md) |
| FR-PAS | [Use Cases](design/use-cases.md), [Booking Activity](design/activity-booking.md), [Booking Sequence](design/sequence-book-ride.md) |
| FR-DRI | [API Specification](design/api-spec.md), [Trip State](design/state-trip.md) |
| FR-FARE | [Engine Design](design/engine-design.md), [ERD](design/erd.md) |
| FR-SURGE | [Engine Design](design/engine-design.md), [UI Style Guide](design/ui-style-guide.md) |
| FR-MATCH | [Engine Design](design/engine-design.md) |
| FR-ADM | [Admin Wireframe](design/admin-wireframe.md), [API Specification](design/api-spec.md) |
| NFR-PERF | [Architecture](design/architecture.md), [Engine Design](design/engine-design.md) |
| NFR-SEC | [Architecture](design/architecture.md), [API Specification](design/api-spec.md) |
| NFR-REL | [Engine Design](design/engine-design.md), [Test Plan](TEST_PLAN.md) |
| NFR-USE | [UI Style Guide](design/ui-style-guide.md), [Wireframes](design/wireframes.md) |
| NFR-PORT | [Architecture](design/architecture.md) |
| NFR-MAIN | [Architecture](design/architecture.md), [Engine Design](design/engine-design.md) |

Consolidated design baseline: [SDD v1.0](SDD.md).

Design review record: [Design Review Minutes](meetings/2026-12-04-design-review.md).
