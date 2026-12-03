
# Requirements Traceability Matrix

**Project:** Jaben — Ride-Hailing Web Platform  
**Document:** Requirements Traceability Matrix  
**Version:** 1.1  
**Author:** Nafez  
**Date:** 2026-12-04


## 1. Purpose

This document maps the functional and non-functional requirements defined in the Software Requirements Specification (SRS) to their corresponding user stories and verification activities.

It ensures that requirements are accounted for during design, development, and testing.

## 2. Traceability Matrix

### 2.1 Authentication Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-AUTH-01 | Register as a passenger or driver using name, email, phone number and password. | US-01 | Must | Functional test | Specified |
| FR-AUTH-02 | Store passwords as secure hashes rather than plain text. | US-01 | Must | Security test | Specified |
| FR-AUTH-03 | Authenticate users and direct passengers to the booking page, drivers to the driver dashboard, and admins to the admin dashboard. | US-01 | Must | Functional test | Specified |
| FR-AUTH-04 | Allow users to log out and end their active session. | US-01 | Must | Functional test | Specified |

### 2.2 Passenger Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-PAS-01 | Select pickup and drop-off locations on a map. | US-04 | Must | UI / functional test | Specified |
| FR-PAS-02 | Display an estimated fare before booking a ride. | US-02 | Must | Functional test | Specified |
| FR-PAS-03 | Show base fare, distance charge and surge component. | US-03 | Should | Functional test | Specified |
| FR-PAS-04 | Book a ride and assign the best available driver within 60 seconds or report no driver found. | US-04 | Must | Integration test | Specified |
| FR-PAS-05 | Display the matched driver's name, vehicle number and rating. | US-05 | Must | Functional test | Specified |
| FR-PAS-06 | Display ride status to the passenger. | US-06 | Must | Functional test | Specified |
| FR-PAS-07 | Allow the passenger to cancel a ride before pickup. | US-07 | Must | Functional test | Specified |
| FR-PAS-08 | Allow the passenger to rate the driver from 1 to 5 after ride completion. | US-08 | Should | Functional test | Specified |

### 2.3 Driver Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-DRI-01 | Allow the driver to switch availability between online and offline. | US-09 | Must | Functional test | Specified |
| FR-DRI-03 | Allow the driver to view pickup location, drop-off location and fare for an assigned ride. | US-10 | Must | Functional test | Specified |
| FR-DRI-04 | Allow the driver to update ride status to arrived, in progress and completed in the correct order. | US-11 | Must | State-transition test | Specified |

### 2.4 Fare and Surge Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-FARE-01 | Calculate estimated fare using the specified fare formula and round to two decimal places. | US-02 | Must | Unit test | Specified |
| FR-FARE-02 | Read fare parameters from the fare_rules table using the specified default values. | US-02 | Must | Integration test | Specified |
| FR-FARE-03 | Reject negative distance, duration or rates. | — | Must | Boundary / unit test | Specified |
| FR-FARE-04 | Reject non-numeric input, including NaN and infinity. | — | Must | Boundary / unit test | Specified |
| FR-FARE-05 | Return base, distance, time and surge components for display. | US-03 | Should | Unit / API test | Specified |
| FR-FARE-06 | Keep the completed ride fare equal to the booking estimate. | US-02 | Should | Integration test | Specified |
| FR-SURGE-01 | Restrict the surge multiplier to values between 1.0 and 5.0 inclusive. | US-02 | Must | Boundary / unit test | Specified |
| FR-SURGE-02 | Keep fare-rule changes, including surge changes, out of v1.0 and require change request CR-01. | — | Won't | Scope inspection | Specified |
| FR-SURGE-03 | Display the surge multiplier before booking confirmation when it is above 1.0. | US-03 | Should | UI / functional test | Specified |

### 2.5 Driver Matching Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-MATCH-01 | Consider only online drivers who are not currently on another ride. | US-04, US-09 | Must | Integration test | Specified |
| FR-MATCH-02 | Calculate driver-to-pickup distance using Haversine distance. | US-04 | Must | Unit test | Specified |
| FR-MATCH-03 | Ignore drivers more than 5.0 km from the pickup location. | US-04 | Must | Boundary / unit test | Specified |
| FR-MATCH-04 | Calculate eligible driver scores using distance and rating, with the specified rating defaults. | US-04 | Must | Unit test | Specified |
| FR-MATCH-05 | Break score ties by distance, then by lower driver ID. | US-04 | Must | Unit test | Specified |
| FR-MATCH-06 | Report no driver found within 60 seconds when no eligible driver is available. | US-04 | Must | Integration test | Specified |
| FR-MATCH-07 | Return ETA in whole minutes using an average city speed of 20 km/h and a minimum of one minute. | US-04 | Should | Unit test | Specified |
| FR-MATCH-08 | Skip invalid-coordinate or malformed driver records without crashing. | US-04 | Must | Robustness test | Specified |

### 2.6 Administration Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-ADM-01 | Display total users, online drivers, active rides and revenue on the admin dashboard. | US-12 | Must | Functional test | Specified |
| FR-ADM-02 | Allow the admin to suspend or reactivate a user. | US-13 | Should | Functional / authorization test | Specified |
| FR-ADM-03 | Store each ride's times, pickup, drop-off and fare. | US-12 | Must | Database / integration test | Specified |

### 2.7 Non-Functional Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| NFR-PERF-01 | Fare estimate API responds in under 1 second on the demonstration laptop. | US-02 | Must | Performance test | Specified |
| NFR-PERF-02 | Driver matcher responds in under 500 milliseconds for 1,000 online drivers. | US-04 | Should | Performance test | Specified |
| NFR-SEC-01 | Store passwords using PHP password_hash with bcrypt. | US-01 | Must | Security inspection / test | Specified |
| NFR-SEC-02 | Handle values passed to engine programs using escapeshellarg(). | — | Must | Security inspection | Specified |
| NFR-SEC-03 | Use prepared statements for SQL queries. | — | Must | Code inspection / security test | Specified |
| NFR-SEC-04 | Reject driver and admin API requests without the required role using HTTP 403. | US-09, US-12 | Must | Authorization test | Specified |
| NFR-REL-01 | Identical fare and matching inputs produce identical outputs. | — | Must | Repeatability test | Specified |
| NFR-REL-02 | All engine unit tests shall pass before an engine change is merged. | — | Must | Automated test suite | Specified |
| NFR-USE-01 | A new passenger can book a ride within four clicks or fewer after login. | US-04 | Should | Usability test | Specified |
| NFR-USE-02 | Display fares in BDT with two decimal places and the ৳ symbol. | US-02 | Should | UI inspection / test | Specified |
| NFR-PORT-01 | Run on Windows 10/11 and Linux with XAMPP, PHP 8 and MySQL 8. | — | Must | Environment compatibility test | Specified |
| NFR-PORT-02 | Build engine programs using build.bat or build.sh with GCC/G++. | — | Must | Build verification | Specified |
| NFR-MAIN-01 | Keep fare and matching logic separate from command-line wrappers for unit testing. | — | Should | Architecture / code inspection | Specified |

## 3. Traceability Status

| Status | Meaning |
|---|---|
| Specified | Requirement documented in the SRS |
| Designed | Requirement represented in the system design |
| Implemented | Requirement implemented in the system |
| Verified | Requirement successfully tested |

## 4. Notes

- Requirement IDs, descriptions and priorities match the current SRS version 1.0.
- User Story IDs follow the user stories documented in the SRS and user-stories.md.
- A dash (—) means the requirement has no direct user story and is checked through technical or system verification.
- FR-DRI-02 is intentionally excluded because its behavior duplicates FR-MATCH-01.
- FR-DRI-05 is not present in the current SRS.
- FR-SURGE-02 remains Won't for v1.0 and is not treated as a v1.0 implementation requirement.
- All statuses remain Specified because design, implementation and verification have not yet been confirmed.
- This matrix should be updated when requirements change or when design, implementation and testing are completed.
