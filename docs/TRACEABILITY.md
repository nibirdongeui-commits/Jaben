# Requirements Traceability Matrix

**Project:** Jaben — Ride-Hailing Web Platform  
**Document:** Requirements Traceability Matrix  
**Version:** 1.3  
**Author:** Nafez  
**Student ID:** 20244141  
**Date:** 2026-12-06  

**Change in 1.3:** Updated verification statuses to distinguish previous automated test results from pending final release verification. Added traceability for service area validation, map restrictions and active trip map locking introduced by PR #64 and PR #67.

## 1. Purpose

This document maps functional and non-functional requirements defined in the Software Requirements Specification (SRS) to user stories, design references and verification activities.

It ensures that requirements are accounted for during design, implementation and testing.

Test evidence is documented in `docs/TEST_REPORT.md` and `docs/ENGINE_TEST_REPORT.md`.

Test ID conventions:

- F and M: Engine unit tests.
- C: Engine command-line contract checks.
- TC: Functional and API test cases.
- S1 to S18: Original browser tests.
- S19 to S27: Additional regression checks.

## 2. Traceability Matrix

### 2.1 Authentication Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-AUTH-01 | Register as a passenger or driver using name, email, phone number and password. | US-01 | Must | Functional test | Implemented; S2 pending |
| FR-AUTH-02 | Store passwords as secure hashes rather than plain text. | US-01 | Must | Security test | Previous code inspection: password_hash and bcrypt |
| FR-AUTH-03 | Authenticate users and direct passengers to the booking page, drivers to the driver dashboard, and admins to the admin dashboard. | US-01 | Must | Functional test | Previous pass: TC-AUTH-03, TC-ADM-01; S3, S5, S14 pending |
| FR-AUTH-04 | Allow users to log out and end their active session. | US-01 | Must | Functional test | Previous pass: TC-AUTH-04, TC-AUTH-05 |

### 2.2 Passenger Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-PAS-01 | Select pickup and drop-off locations on a map. | US-04 | Must | UI / functional test | Implemented; S4 pending |
| FR-PAS-02 | Display an estimated fare before booking a ride. | US-02 | Must | Functional test | Previous pass: TC-FARE-01; S4 pending |
| FR-PAS-03 | Show base fare, distance charge and surge component. | US-03 | Should | Functional test | Previous pass: TC-FARE-01; S4 pending |
| FR-PAS-04 | Book a ride and assign the best available driver within 60 seconds or report no driver found. | US-04 | Must | Integration test | Previous pass: TC-PAS-01; S7 pending |
| FR-PAS-05 | Display the matched driver's name, vehicle number and rating. | US-05 | Must | Functional test | Previous pass: TC-PAS-01; S7 pending |
| FR-PAS-06 | Display ride status to the passenger. | US-06 | Must | Functional test | Previous pass: TC-PAS-03, TC-PAS-05; S9 pending |
| FR-PAS-07 | Allow the passenger to cancel a ride before pickup. | US-07 | Must | Functional test | Previous pass: TC-PAS-10, TC-PAS-11; S12 pending |
| FR-PAS-08 | Allow the passenger to rate the driver from 1 to 5 after ride completion. | US-08 | Should | Functional test | Previous pass: TC-PAS-06 to 08; S11 pending |

### 2.3 Driver Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-DRI-01 | Allow the driver to switch availability between online and offline. | US-09 | Must | Functional test | Previous pass: TC-DRV-01, TC-DRV-05; S5, S13 pending |
| FR-DRI-03 | Allow the driver to view pickup location, drop-off location and fare for an assigned ride. | US-10 | Must | Functional test | Previous pass: TC-DRV-04; S8 pending |
| FR-DRI-04 | Allow the driver to update ride status to arrived, in progress and completed in the correct order. | US-11 | Must | State-transition test | Previous pass: TC-DRV-06 to 09; S9 pending |

### 2.4 Fare and Surge Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-FARE-01 | Calculate estimated fare using the specified fare formula and round to two decimal places. | US-02 | Must | Unit test | Previous pass: F1 to F3, F10 |
| FR-FARE-02 | Read fare parameters from the fare_rules table using the specified default values. | US-02 | Must | Integration test | Previous pass: TC-FARE-01, TC-CR01-04 |
| FR-FARE-03 | Reject negative distance, duration or rates. | — | Must | Boundary / unit test | Previous pass: F7, F8 |
| FR-FARE-04 | Reject non-numeric input, including NaN and infinity. | — | Must | Boundary / unit test | Previous pass: F9; command-line C3 reported |
| FR-FARE-05 | Return base, distance, time and surge components for display. | US-03 | Should | Unit / API test | Previous pass: F11 to F13, TC-FARE-01 |
| FR-FARE-06 | Keep the completed ride fare equal to the booking estimate. | US-02 | Should | Integration test | Previous pass: TC-DRV-09, TC-PAS-05; S10 pending |
| FR-SURGE-01 | Restrict the surge multiplier to values between 1.0 and 5.0 inclusive. | US-02 | Must | Boundary / unit test | Previous pass: F4 to F6, TC-CR01-02 |
| FR-SURGE-02 | Let the admin change fare rules, including surge (CR-01). | — | Should | API test TC-CR01-01, TC-CR01-02 | Previous pass: TC-CR01-01 to 05; S16 pending |
| FR-SURGE-03 | Display the surge multiplier before booking confirmation when it is above 1.0. | US-03 | Should | UI / functional test | Implemented; S16 pending |

### 2.5 Driver Matching Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-MATCH-01 | Consider only online drivers who are not currently on another ride. | US-04, US-09 | Must | Integration test | Previous pass: TC-PAS-01; book_ride.php inspection |
| FR-MATCH-02 | Calculate driver-to-pickup distance using Haversine distance. | US-04 | Must | Unit test | Previous pass: M1, M2 |
| FR-MATCH-03 | Ignore drivers more than 5.0 km from the pickup location. | US-04 | Must | Boundary / unit test | Previous pass: M4 to M6; final retest after PR #63 pending |
| FR-MATCH-04 | Calculate eligible driver scores using distance and rating, with the specified rating defaults. | US-04 | Must | Unit test | Previous pass: M8, M9, M17 |
| FR-MATCH-05 | Break score ties by distance, then by lower driver ID. | US-04 | Must | Unit test | Previous pass: M7, M10 |
| FR-MATCH-06 | Report no driver found within 60 seconds when no eligible driver is available. | US-04 | Must | Integration test | Command-line C6 reported pass; final retest pending |
| FR-MATCH-07 | Return ETA in whole minutes using an average city speed of 20 km/h and a minimum of one minute. | US-04 | Should | Unit test | Previous pass: M12 |
| FR-MATCH-08 | Skip invalid-coordinate or malformed driver records without crashing. | US-04 | Must | Robustness test | Previous pass: M11, M15 |

### 2.6 Administration Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-ADM-01 | Display total users, online drivers, active rides and revenue on the admin dashboard. | US-12 | Must | Functional test | Previous pass: TC-ADM-02, TC-ADM-05; S14 pending |
| FR-ADM-02 | Allow the admin to suspend or reactivate a user. | US-13 | Should | Functional / authorization test | Previous pass: TC-ADM-03; S15 pending |
| FR-ADM-03 | Store each ride's times, pickup, drop-off and fare. | US-12 | Must | Database / integration test | Previous pass: TC-PAS-05 |
| FR-ADM-04 | Save new fare rates as a new fare_rules row; the newest row is used (CR-01). | — | Should | API test TC-CR01-02, TC-CR01-03 | Previous pass: TC-CR01-03, TC-CR01-04 |
| FR-ADM-05 | Reject fare rates outside the allowed ranges (CR-01). | — | Must | API test TC-CR01-04, boundary test | Previous pass: TC-CR01-02; S17 pending |

### 2.7 Non-Functional Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| NFR-PERF-01 | Fare estimate API responds in under 1 second on the demonstration laptop. | US-02 | Must | Performance test | Team-reported API average 17 ms; previous Windows API average 65 ms; fare-specific final verification pending |
| NFR-PERF-02 | Driver matcher responds in under 500 milliseconds for 1,000 online drivers. | US-04 | Should | Performance test | Previous pass: M18, engine_timing I4; team-reported 3.3 ms; Windows average 19.8 ms |
| NFR-SEC-01 | Store passwords using PHP password_hash with bcrypt. | US-01 | Must | Security inspection / test | Previous code inspection: register.php and login.php |
| NFR-SEC-02 | Handle values passed to engine programs using escapeshellarg(). | — | Must | Security inspection | Previous pass: TC-SEC-01, engine_timing I5; PR #57 replaces shell execution with proc_open argument arrays |
| NFR-SEC-03 | Use prepared statements for SQL queries. | — | Must | Code inspection / security test | Previous code inspection: PDO prepared statements |
| NFR-SEC-04 | Reject driver and admin API requests without the required role using HTTP 403. | US-09, US-12 | Must | Authorization test | Previous pass: TC-SEC-02, TC-SEC-03 |
| NFR-REL-01 | Identical fare and matching inputs produce identical outputs. | — | Must | Repeatability test | Previous pass: M10 and engine integration checks |
| NFR-REL-02 | All engine unit tests shall pass before an engine change is merged. | — | Must | Automated test suite | CI configured; previous result 31/31; latest CI verification pending |
| NFR-USE-01 | A new passenger can book a ride within four clicks or fewer after login. | US-04 | Should | Usability test | Implemented; S7 pending |
| NFR-USE-02 | Display fares in BDT with two decimal places and the ৳ symbol. | US-02 | Should | UI inspection / test | Implemented; S4 pending |
| NFR-PORT-01 | Run on Windows 10/11 and Linux with XAMPP, PHP 8 and MySQL 8. | — | Must | Environment compatibility test | Previous Windows regression passed; Linux results reported by team |
| NFR-PORT-02 | Build engine programs using build.bat or build.sh with GCC/G++. | — | Must | Build verification | Previous Windows build passed; Linux build reported; final build pending |
| NFR-MAIN-01 | Keep fare and matching logic separate from command-line wrappers for unit testing. | — | Should | Architecture / code inspection | Implemented; previous inspection of fare.c and matcher.cpp |

## 3. Additional Defect Fix Traceability

The following identifiers are supplementary regression tracking IDs. They do not replace or modify approved SRS requirement IDs.

### 3.1 Service Area and Map Improvements

| Tracking ID | Improvement | Related Requirement | Implementation | Test | Status |
|---|---|---|---|---|---|
| FIX-01 | Prevent repeated world maps | FR-PAS-01 | PR #64 | S19 | Merged; retest pending |
| FIX-02 | Restrict selection to supported region | FR-PAS-01 | PR #64 | S20 | Merged; retest pending |
| FIX-03 | Reject unsupported fare estimates | FR-PAS-02 | PR #64 | S21 | Merged; retest pending |
| FIX-04 | Reject unsupported ride bookings | FR-PAS-04 | PR #64 | S22 | Merged; retest pending |
| FIX-05 | Preserve supported local fare calculations | FR-FARE-01 | PR #64 | S23 | Merged; retest pending |
| FIX-06 | Reject invalid geographical coordinates | NFR-SEC-02 | PR #64 | S24 | Merged; retest pending |
| FIX-07 | Prevent repeated booking submissions through UI | FR-PAS-04 | PR #64 | S25 | Merged; retest pending |
| FIX-08 | Ignore outdated fare responses | FR-PAS-02 | PR #64 | S26 | Merged; retest pending |
| FIX-09 | Lock passenger map during active trips | FR-PAS-06 | PR #67 | S27 | Merged; retest pending |

### 3.2 Service Area Configuration

| Boundary | Value |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

The configured service area represents a rectangular operating region around Dhaka and nearby areas.

Both pickup and destination must be within the supported region.

Server-side APIs enforce the service area independently of frontend restrictions.

### 3.3 Related Source Files

| File | Responsibility |
|---|---|
| api/config/geo.php | Coordinate and service area validation |
| api/passenger/estimate_fare.php | Reject unsupported fare requests |
| api/passenger/book_ride.php | Reject unsupported bookings |
| public/assets/js/booking.js | Map restrictions and booking protection |
| public/assets/js/trip.js | Active trip interaction |

## 4. Traceability Status

| Status | Meaning |
|---|---|
| Specified | Requirement documented in the SRS |
| Designed | Requirement represented in the system design |
| Implemented | Requirement implemented in source code |
| Previous pass | Associated test passed in an earlier regression run |
| Reported pass | Result recorded in another team member's report |
| Pending | Test or final verification not yet complete |
| Merged | Implementation integrated into develop |
| Verified | Successfully tested against the identified release candidate |

Previous successful tests do not automatically establish that subsequent changes are verified.

## 5. Regression Test Summary

| Test Category | Total | Passed | Failed | Status |
|---|---|---|---|---|
| Engine unit tests | 31 | 31 | 0 | Previous run |
| Engine command-line checks | 9 | 9 | 0 | Team-reported run |
| PHP engine integration | 5 | 5 | 0 | Previous run |
| Postman assertions | 77 | 77 | 0 | Previous run |
| Original browser tests | 18 | Pending | Pending | Final verification required |
| Additional regression checks | 9 | Pending | Pending | Final verification required |

### Previous Performance Measurements

| Metric | Team-reported Linux | Windows |
|---|---|---|
| PHP version | 8.3 | 8.2.12 |
| Fare calculator average | 1.3 ms | 17.6 ms |
| Fare calculator maximum | Not recorded here | 33.9 ms |
| Driver matcher average | 3.3 ms | 19.8 ms |
| Driver matcher maximum | Not recorded here | 28.3 ms |
| API average response | 17 ms | 65 ms |
| Postman execution duration | Not recorded here | 8.95 seconds |

Complete regression evidence is maintained in `docs/TEST_REPORT.md`.

## 6. Notes

- Requirement IDs, descriptions and priorities are retained from the existing SRS v1.1 traceability matrix.
- User Story IDs follow the SRS and user-stories.md.
- A dash means the requirement has no direct user story.
- FR-DRI-02 is intentionally excluded because its behavior duplicates FR-MATCH-01.
- FR-DRI-05 is not present in the current SRS.
- FR-SURGE-02 moved from Won't to Should through CR-01.
- PR #43 implemented administrator fare rules and related API tests.
- PR #57 corrected Windows engine execution.
- PR #63 corrected floating-point tolerance at the driver matching radius.
- PR #64 introduced service area validation and map restrictions.
- PR #67 introduced active trip map locking.
- Additional FIX identifiers are defect tracking references rather than newly approved SRS requirements.
- Browser tests S1 to S18 and additional tests S19 to S27 must be updated using actual results.
- The latest integrated release candidate requires final regression verification.
- Failed tests must be documented and investigated before final release approval.

## 7. Design References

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

Consolidated design baseline: [SDD](SDD.md).

Design review record: [Design Review Minutes](meetings/2026-12-04-design-review.md).

## 8. Related Documents

- [Software Requirements Specification](SRS.md)
- [Software Design Description](SDD.md)
- [Test Plan](TEST_PLAN.md)
- [Test Cases](TEST_CASES.md)
- [Test Report](TEST_REPORT.md)
- [Engine Test Report](ENGINE_TEST_REPORT.md)
- [Third-Party License Audit](THIRD_PARTY.md)
- [Release Notes](RELEASE_NOTES.md)

## 9. Final Verification

The previous Windows regression run completed successfully with:

- 31 engine unit tests passed.
- 5 integration checks passed.
- 77 API assertions passed.

The traceability matrix retains the existing requirement mappings, historical test evidence and additional map and service area improvements.

Final release verification remains pending until the latest regression and browser test results are recorded.

| Role | Name | Status |
|---|---|---|
| QA Lead | RAHMAN Md NAFEZUR (20244141) | Final verification pending |
| Project Lead | NIBIR MD FARDIN ISLAM (20244161) | Release approval pending |

**Document status: Updated for release candidate verification.**
