# Requirements Traceability Matrix

**Project:** Jaben — Ride-Hailing Web Platform  
**Document:** Requirements Traceability Matrix  
**Version:** 1.4  
**Author:** Nafez  
**Student ID:** 20244141  
**Date:** 2026-12-06  

**Change in 1.4:** Updated verification statuses using the latest team-reported automated regression results and the QA tester's confirmed browser acceptance results.

## 1. Purpose

This document maps functional and non-functional requirements to corresponding user stories, design references and verification activities.

Verification evidence is maintained in:

- `docs/TEST_REPORT.md`
- `docs/ENGINE_TEST_REPORT.md`
- `docs/TEST_PLAN.md`
- `docs/TEST_CASES.md`

Test identifiers:

- F and M: Engine unit tests.
- C: Engine command-line checks.
- TC: Functional and API tests.
- S1-S18: Original browser acceptance tests.
- S19-S27: Supplementary regression checks.

## 2. Traceability Matrix

### 2.1 Authentication Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-AUTH-01 | Register as a passenger or driver using name, email, phone number and password. | US-01 | Must | Functional test | Verified: S2 passenger registration; API regression |
| FR-AUTH-02 | Store passwords as secure hashes rather than plain text. | US-01 | Must | Security test | Verified: code inspection, password_hash and bcrypt |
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
| FR-FARE-01 | Calculate estimated fare using the specified fare formula and round to two decimal places. | US-02 | Must | Unit test | Verified: F1 to F3, F10, S4 |
| FR-FARE-02 | Read fare parameters from the fare_rules table using the specified default values. | US-02 | Must | Integration test | Verified: TC-FARE-01, TC-CR01-04 |
| FR-FARE-03 | Reject negative distance, duration or rates. | — | Must | Boundary / unit test | Verified: F7, F8 |
| FR-FARE-04 | Reject non-numeric input, including NaN and infinity. | — | Must | Boundary / unit test | Verified: F9, historical command-line C3 |
| FR-FARE-05 | Return base, distance, time and surge components for display. | US-03 | Should | Unit / API test | Verified: F11 to F13, TC-FARE-01, S4 |
| FR-FARE-06 | Keep the completed ride fare equal to the booking estimate. | US-02 | Should | Integration test | Verified: TC-DRV-09, TC-PAS-05, S10 |
| FR-SURGE-01 | Restrict the surge multiplier to values between 1.0 and 5.0 inclusive. | US-02 | Must | Boundary / unit test | Verified: F4 to F6, TC-CR01-02, S17 |
| FR-SURGE-02 | Let the admin change fare rules, including surge (CR-01). | — | Should | API test TC-CR01-01, TC-CR01-02 | Verified: TC-CR01-01 to 05, S16 |
| FR-SURGE-03 | Display the surge multiplier before booking confirmation when it is above 1.0. | US-03 | Should | UI / functional test | Verified through tester-confirmed S16 |

### 2.5 Driver Matching Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-MATCH-01 | Consider only online drivers who are not currently on another ride. | US-04, US-09 | Must | Integration test | Verified: TC-PAS-01, booking code inspection |
| FR-MATCH-02 | Calculate driver-to-pickup distance using Haversine distance. | US-04 | Must | Unit test | Verified: M1, M2 |
| FR-MATCH-03 | Ignore drivers more than 5.0 km from the pickup location. | US-04 | Must | Boundary / unit test | Verified: M4 to M6, latest Windows M5 passed |
| FR-MATCH-04 | Calculate eligible driver scores using distance and rating, with the specified rating defaults. | US-04 | Must | Unit test | Verified: M8, M9, M17 |
| FR-MATCH-05 | Break score ties by distance, then by lower driver ID. | US-04 | Must | Unit test | Verified: M7, M10 |
| FR-MATCH-06 | Report no driver found within 60 seconds when no eligible driver is available. | US-04 | Must | Integration test | Verified for no-match behavior: historical C6 and engine regression |
| FR-MATCH-07 | Return ETA in whole minutes using an average city speed of 20 km/h and a minimum of one minute. | US-04 | Should | Unit test | Verified: M12 |
| FR-MATCH-08 | Skip invalid-coordinate or malformed driver records without crashing. | US-04 | Must | Robustness test | Verified: M11, M15 |

### 2.6 Administration Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| FR-ADM-01 | Display total users, online drivers, active rides and revenue on the admin dashboard. | US-12 | Must | Functional test | Verified: TC-ADM-02, TC-ADM-05, S14 |
| FR-ADM-02 | Allow the admin to suspend or reactivate a user. | US-13 | Should | Functional / authorization test | Verified: TC-ADM-03, S15 |
| FR-ADM-03 | Store each ride's times, pickup, drop-off and fare. | US-12 | Must | Database / integration test | Verified: TC-PAS-05 |
| FR-ADM-04 | Save new fare rates as a new fare_rules row; the newest row is used (CR-01). | — | Should | API test TC-CR01-02, TC-CR01-03 | Verified: TC-CR01-03, TC-CR01-04 |
| FR-ADM-05 | Reject fare rates outside the allowed ranges (CR-01). | — | Must | API test TC-CR01-04, boundary test | Verified: TC-CR01-02, S17 |

### 2.7 Non-Functional Requirements

| Requirement ID | Requirement Description | User Story ID | Priority | Verification Method | Status |
|---|---|---|---|---|---|
| NFR-PERF-01 | Fare estimate API responds in under 1 second on the demonstration laptop. | US-02 | Must | Performance test | Supported by regression timings and successful browser fare estimation; API averages 12 ms Linux and 65 ms previous Windows |
| NFR-PERF-02 | Driver matcher responds in under 500 milliseconds for 1,000 online drivers. | US-04 | Should | Performance test | Verified: M18, engine_timing I4; latest Linux matcher 2.1 ms |
| NFR-SEC-01 | Store passwords using PHP password_hash with bcrypt. | US-01 | Must | Security inspection / test | Verified: register.php and login.php inspection |
| NFR-SEC-02 | Handle values passed to engine programs using escapeshellarg(). | — | Must | Security inspection | Verified security objective: TC-SEC-01, I5; PR #57 avoids shell execution using proc_open arguments |
| NFR-SEC-03 | Use prepared statements for SQL queries. | — | Must | Code inspection / security test | Verified: PDO prepared statement inspection |
| NFR-SEC-04 | Reject driver and admin API requests without the required role using HTTP 403. | US-09, US-12 | Must | Authorization test | Verified: TC-SEC-02, TC-SEC-03 |
| NFR-REL-01 | Identical fare and matching inputs produce identical outputs. | — | Must | Repeatability test | Verified: M10 and integration checks |
| NFR-REL-02 | All engine unit tests shall pass before an engine change is merged. | — | Must | Automated test suite | Verified: engine regression and GitHub Actions CI |
| NFR-USE-01 | A new passenger can book a ride within four clicks or fewer after login. | US-04 | Should | Usability test | Verified: S7, pickup, drop-off and booking |
| NFR-USE-02 | Display fares in BDT with two decimal places and the ৳ symbol. | US-02 | Should | UI inspection / test | Verified: S4, S10 |
| NFR-PORT-01 | Run on Windows 10/11 and Linux with XAMPP, PHP 8 and MySQL 8. | — | Must | Environment compatibility test | Verified on tested Windows XAMPP and team-reported Linux environments |
| NFR-PORT-02 | Build engine programs using build.bat or build.sh with GCC/G++. | — | Must | Build verification | Verified: Windows build and Linux team regression |
| NFR-MAIN-01 | Keep fare and matching logic separate from command-line wrappers for unit testing. | — | Should | Architecture / code inspection | Verified: fare.c and matcher.cpp structure |

## 3. Additional Defect Fix Traceability

The following tracking IDs supplement the approved SRS requirements.

| Tracking ID | Improvement | Related Requirement | PR | Test | Status |
|---|---|---|---|---|---|
| FIX-01 | Prevent repeated world maps | FR-PAS-01 | #64 | S19 | Implementation reviewed |
| FIX-02 | Restrict selection to supported region | FR-PAS-01 | #64 | S20 | Implementation reviewed |
| FIX-03 | Reject unsupported fare estimates | FR-PAS-02 | #64 | S21 | Server-side implementation reviewed |
| FIX-04 | Reject unsupported ride bookings | FR-PAS-04 | #64 | S22 | Server-side implementation reviewed |
| FIX-05 | Preserve supported local fare calculations | FR-FARE-01 | #64 | S23 | Verified through browser fare estimation |
| FIX-06 | Reject invalid geographical coordinates | NFR-SEC-02 | #64 | S24 | Implementation reviewed |
| FIX-07 | Prevent repeated booking submissions | FR-PAS-04 | #64 | S25 | Implementation reviewed |
| FIX-08 | Ignore outdated fare responses | FR-PAS-02 | #64 | S26 | Implementation reviewed |
| FIX-09 | Lock passenger map during active trips | FR-PAS-06 | #67 | S27 | Implementation reviewed |

Supplementary implementation review is not equivalent to individual runtime test execution.

### 3.1 Service Area Configuration

| Boundary | Value |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

The configured rectangle represents the application's supported operating area.

### 3.2 Related Source Files

| File | Responsibility |
|---|---|
| api/config/geo.php | Coordinates and service area validation |
| api/passenger/estimate_fare.php | Fare request validation |
| api/passenger/book_ride.php | Booking request validation |
| public/assets/js/booking.js | Map and booking protections |
| public/assets/js/trip.js | Active trip interaction |

## 4. Verification Status Definitions

| Status | Meaning |
|---|---|
| Specified | Requirement documented in the SRS |
| Designed | Requirement represented in the system design |
| Implemented | Requirement implemented in source code |
| Verified | Supported by recorded test evidence |
| Tester-confirmed | Manual test result reported by the QA tester |
| Team-reported | Test result supplied by another team member |
| Implementation reviewed | Source code inspected; individual execution not established |

## 5. Final Regression Summary

| Test Category | Total | Passed | Failed |
|---|---|---|---|
| Engine unit tests | 31 | 31 | 0 |
| Historical engine command-line checks | 9 | 9 | 0 |
| PHP engine integration | 5 | 5 | 0 |
| Postman assertions | 77 | 77 | 0 |
| Original browser checks | 18 | 18 | 0 |
| GitHub Actions CI | Latest checked runs | Passed | 0 |

Latest Linux regression results are team-reported.

The December 6 Windows engine build was performed by Nafez and returned 31 passed, 0 failed.

Original browser tests were confirmed by the QA tester.

Supplementary checks are tracked separately in Section 3.

### 5.1 Performance Measurements

| Metric | Linux Dec 5 | Windows Dec 5 | Linux Dec 6 |
|---|---|---|---|
| Fare calculator average | 1.3 ms | 17.6 ms | 0.9 ms |
| Driver matcher average | 3.3 ms | 19.8 ms | 2.1 ms |
| API average response | 17 ms | 65 ms | 12 ms |

The latest Windows internal unit test measured matching 1,000 drivers in 0.022 ms.

## 6. Notes

- Requirement IDs, descriptions and priorities are retained from the existing SRS v1.1 traceability matrix.
- User Story IDs follow the SRS and user-stories.md.
- A dash means the requirement has no direct user story.
- FR-DRI-02 is intentionally excluded because its behavior duplicates FR-MATCH-01.
- FR-DRI-05 is not present in the current SRS.
- FR-SURGE-02 moved from Won't to Should through CR-01.
- PR #43 implemented administrator fare rules.
- PR #57 corrected Windows engine execution.
- PR #63 corrected matching-radius floating-point tolerance.
- PR #64 introduced service area validation and map restrictions.
- PR #67 introduced active trip map locking.
- Supplementary FIX identifiers are not newly approved SRS requirements.
- Original browser tests S1-S18 were reported successful on December 6.
- Supplementary tests retain their separately documented verification status.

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

Design baseline: [Software Design Description](SDD.md).

Design review: [Design Review Minutes](meetings/2026-12-04-design-review.md).

## 8. Related Documentation

- [Software Requirements Specification](SRS.md)
- [Software Design Description](SDD.md)
- [Test Plan](TEST_PLAN.md)
- [Test Cases](TEST_CASES.md)
- [Test Report](TEST_REPORT.md)
- [Engine Test Report](ENGINE_TEST_REPORT.md)
- [Third-Party License Audit](THIRD_PARTY.md)
- [Release Notes](RELEASE_NOTES.md)

## 9. Final Verification

The automated regression and original browser acceptance suite have passed according to the recorded test evidence and tester confirmation.

- Engine unit tests: 31/31.
- Integration checks: 5/5.
- API assertions: 77/77.
- Original browser checks: 18/18.
- GitHub Actions CI: Passed.

Supplementary implementation review and execution limitations are documented in Section 3.

| Role | Name | Status |
|---|---|---|
| QA Lead | RAHMAN Md NAFEZUR (20244141) | Original acceptance testing completed |
| Project Lead | NIBIR MD FARDIN ISLAM (20244161) | Release approval required |

**Document status: Original acceptance verification completed.**
