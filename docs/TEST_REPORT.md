# Jaben Test Report: Release v1.0

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Initial regression testing |
| 1.1 | 2026-12-06 | Nafez | Windows regression results and integrated bug fixes |
| 1.2 | 2026-12-06 | Nafez | Final browser testing and latest automated regression results |

**Project:** Jaben — Ride-Hailing Web Platform

**QA Lead:** RAHMAN Md NAFEZUR

**Student ID:** 20244141

**Repository:** https://github.com/nibirdongeui-commits/Jaben

**Test Date:** December 6, 2026

Layout based on IEEE 829 (test summary report).

Related documents:

- `docs/TEST_PLAN.md`
- `docs/TEST_CASES.md`
- `docs/ENGINE_TEST_REPORT.md`
- `docs/TRACEABILITY.md`

---

## 1. Executive Summary

The Jaben ride-hailing application underwent automated regression testing and manual browser verification.

The latest Linux automated regression results were provided by the project team. Windows engine tests and manual browser verification were performed by Nafez using XAMPP.

| Test Category | Total | Passed | Failed |
|---|---|---|---|
| Engine unit tests | 31 | 31 | 0 |
| Engine command-line checks (historical team results) | 9 | 9 | 0 |
| PHP engine integration | 5 | 5 | 0 |
| Postman API assertions | 77 | 77 | 0 |
| Original browser checks | 18 | 18 | 0 |
| GitHub Actions CI | Latest checked run | Passed | 0 |

All original browser tests were reported successful by the QA tester.

**Verdict:** The original acceptance test suite has passed. Ready for release v1.0 with the supplementary regression verification limitations documented in Section 5, subject to project lead approval.

---

## 2. Scope of Testing

### 2.1 Tested Components

- User authentication.
- Passenger registration.
- Password validation.
- Passenger booking interface.
- Fare estimation.
- Fare breakdown.
- Driver matching.
- Driver availability.
- Driver location updates.
- Ride lifecycle.
- Ride cancellation.
- Driver rating.
- Administrator dashboard.
- User suspension and reactivation.
- Fare rule management.
- Surge pricing.
- API authorization.
- Database operations.
- C/C++ engine execution.
- PHP engine integration.
- Passenger and driver map display.

### 2.2 Release Candidate

Testing covers the integrated development version containing:

- PR #43: Administrator fare management and CR-01.
- PR #55: Driver map configuration correction.
- PR #57: Windows engine execution correction.
- PR #63: Driver matching radius tolerance correction.
- PR #64: Service area validation and repeated map prevention.
- PR #67: Active trip map locking.

The latest team-reported Linux regression was performed on develop commit `0b7c522`.

### 2.3 Out of Scope

- Online payment processing.
- Real-time GPS tracking.
- Dedicated mobile application.
- Public production hosting.
- Real road routing.
- Large-scale production load testing.

---

## 3. Test Environments

| Environment | Platform | Tester / Source | Date |
|---|---|---|---|
| Run A | Linux | Team-reported regression | 2026-12-05 |
| Run B | Windows XAMPP | Nafez | 2026-12-05 |
| Run C | Linux, latest develop | Team-reported regression | 2026-12-06 |
| Run D | Windows XAMPP, updated application | Nafez | 2026-12-06 |

### Windows Configuration

| Component | Configuration |
|---|---|
| Operating system | Microsoft Windows |
| Web server | Apache |
| Server environment | XAMPP |
| PHP version | 8.2.12, previously recorded |
| Database | MySQL / MariaDB |
| Database name | jaben_db |
| Engine | C and C++ |
| Compiler | GCC / MinGW |
| Browser | Microsoft Edge |
| API testing | Postman |
| Application URL | http://localhost/Jaben/public/ |

Separate normal and InPrivate browser sessions were used for passenger and driver testing to avoid shared PHP session conflicts.

---

## 4. Automated Regression Testing

### 4.1 Engine Unit Tests

Windows build command:

    engine\build.bat

Linux build command:

    engine/build.sh

Latest Windows result on December 6:

    31 passed, 0 failed
    Build OK

| Metric | Result |
|---|---|
| Total tests | 31 |
| Passed | 31 |
| Failed | 0 |
| Success rate | 100% |

**Result: PASS**

The M5 matching-radius boundary test passed after PR #63.

The Windows unit test reported matching 1,000 drivers in 0.022 ms.

This is an internal engine unit-test measurement and is separate from PHP-to-engine integration timing.

### 4.2 Engine Sample Execution

The Windows build also produced successful sample outputs.

Fare calculation sample:

- Estimated fare: BDT 212.50.
- Base fare: BDT 50.00.
- Distance charge: BDT 110.00.
- Time charge: BDT 52.50.
- Surge multiplier: 1.00.
- Surge charge: BDT 0.00.

Driver matching sample:

- Matched driver ID: 1.
- Distance: 0.73 km.
- ETA: 3 minutes.

### 4.3 PHP Engine Integration

Command:

    php tests/integration/engine_timing.php

The previous Windows run passed all five integration checks.

The project team reported that all integration checks also passed on the latest Linux development version on December 6.

| Environment | Passed | Failed |
|---|---|---|
| Previous Windows run | 5/5 | 0 |
| Latest Linux run | All checks | 0 |

**Result: PASS — latest team-reported integration run.**

### 4.4 Performance Results

| Metric | Linux Dec 5 | Windows Dec 5 | Linux Dec 6 |
|---|---|---|---|
| Fare calculator average | 1.3 ms | 17.6 ms | 0.9 ms |
| Fare calculator maximum | Not recorded | 33.9 ms | Not recorded |
| Driver matcher average | 3.3 ms | 19.8 ms | 2.1 ms |
| Driver matcher maximum | Not recorded | 28.3 ms | Not recorded |
| API average response | 17 ms | 65 ms | 12 ms |
| Postman execution duration | Not recorded | 8.95 seconds | Not recorded |

Linux measurements are team-reported results.

The December 5 Windows measurements were recorded by Nafez.

The recorded engine timings satisfy the stated engine performance targets.

### 4.5 Postman API Regression

Collection:

    tests/postman/jaben.postman_collection.json

| Folder | Requests | Coverage |
|---|---|---|
| Day 3 | 12 | Authentication, fare, security and administrator APIs |
| Day 4 | 41 | Passenger, driver, ride lifecycle and CR-01 APIs |
| Total | 53 | Complete API regression collection |

| Metric | Previous Windows Run | Latest Linux Run |
|---|---|---|
| Requests | 53 | 53 |
| Assertions | 77 | 77 |
| Passed | 77 | 77 |
| Failed | 0 | 0 |
| Average response | 65 ms | 12 ms |

**Result: PASS — 77/77 assertions.**

Latest Linux results were supplied by the project team on December 6.

### 4.6 API Coverage

The regression suite covers:

- Authentication and registration.
- Incorrect password rejection.
- Unauthorized access.
- Role-based authorization.
- Fare estimation.
- Driver matching.
- Driver availability.
- Driver location updates.
- Ride status transitions.
- Ride cancellation.
- Driver rating.
- Administrator dashboard.
- User suspension and reactivation.
- Fare rule updates.
- Surge validation.
- CR-01 requirements.

Expected API behavior includes:

- Incorrect password: HTTP 401.
- Missing authentication: HTTP 401.
- Unauthorized role: HTTP 403.
- Invalid coordinates: HTTP 400.
- Invalid ride transition: HTTP 409.
- Duplicate active booking: HTTP 409.
- Going offline during an active ride: HTTP 409.
- Invalid surge multiplier: rejected.

---

## 5. Manual Browser Testing

**Tester:** Nafez

**Date:** December 6, 2026

**Platform:** Windows XAMPP and Microsoft Edge.

Results are based on the QA tester's manual verification and confirmation. Selected tests were also documented through screenshots.

### 5.1 Demo Accounts

| Role | Email | Password |
|---|---|---|
| Passenger | arif@jaben.com | password |
| Driver | karim@jaben.com | password |
| Administrator | admin@jaben.com | password |

### 5.2 Original System Test Results

| ID | Related Test | Test Description | Expected Result | Result |
|---|---|---|---|---|
| S1 | TC-05 | Login with incorrect password | Login rejected and error displayed | PASS |
| S2 | TC-01 | Register a passenger and log in | Account created successfully | PASS |
| S3 | TC-04 | Login as Arif | Booking page opens | PASS |
| S4 | TC-09, TC-10 | Select pickup and destination | Fare breakdown appears | PASS |
| S5 | TC-DRV-01 | Driver switches online | Driver becomes available | PASS |
| S6 | TC-DRV-02 | Driver updates map location | Location updates successfully | PASS |
| S7 | TC-11, TC-12, TC-14 | Passenger books ride | Matching driver assigned | PASS |
| S8 | TC-DRV-04 | Driver receives assigned ride | Passenger details appear | PASS |
| S9 | TC-DRV-07 to 09 | Complete ride lifecycle | Correct ride status progression | PASS |
| S10 | FR-FARE-06 | Compare estimate and final fare | Fare amounts match | PASS |
| S11 | TC-PAS-07 | Submit driver rating | Rating saved | PASS |
| S12 | TC-PAS-10 | Cancel another ride | Ride cancelled | PASS |
| S13 | TC-DRV-05 | Attempt offline during active ride | Operation rejected | PASS |
| S14 | TC-ADM-02 | Open admin dashboard | Statistics and chart displayed | PASS |
| S15 | TC-ADM-03 | Suspend and reactivate user | User status changes correctly | PASS |
| S16 | TC-CR01-03, 04 | Change surge to 1.5 | New fare increases | PASS |
| S17 | TC-CR01-02, 05 | Enter surge value of 6 | Invalid value rejected | PASS |
| S18 | Map inspection | Open passenger and driver maps | Map tiles display correctly | PASS |

### 5.3 Original Browser Test Summary

| Metric | Result |
|---|---|
| Total tests | 18 |
| Passed | 18 |
| Failed | 0 |
| Success rate | 100% |
| Tester | Nafez |
| Date | 2026-12-06 |

**Result: PASS — 18/18, based on tester confirmation.**

### 5.4 Screenshot-Supported Evidence

The following observations were captured during testing.

#### Fare Estimation

- Distance: 5.35 km.
- Estimated time: 17 minutes.
- Base fare: BDT 50.00.
- Distance charge: BDT 117.70.
- Time charge: BDT 59.50.
- Surge charge: BDT 0.00.
- Estimated total: BDT 227.20.

The displayed fare components add up to the estimated total.

#### Successful Ride Booking

Trip #1:

- Passenger: Arif Rahman.
- Driver: Karim Uddin.
- Vehicle: Toyota Axio.
- Estimated fare: BDT 109.94.
- Final fare: BDT 109.94.
- Final status: COMPLETED.

The final fare matched the booking estimate.

#### Second Completed Ride

Trip #2:

- Passenger: Arif Rahman.
- Driver: Karim Uddin.
- Final fare: BDT 178.68.
- Rating form displayed successfully.

The tester subsequently confirmed successful rating submission.

#### Active Ride Protection

Trip #5:

- Estimated fare: BDT 135.86.
- Both passenger and driver dashboards displayed matching trip information.
- The driver attempted to switch offline.
- The system displayed: "You cannot go offline during an active ride".
- The driver remained online.

#### Authentication Protection

An incorrect password was entered for the passenger account.

The system displayed:

    Invalid email or password

Login was rejected successfully.

### 5.5 Supplementary Regression Checks

The following additional checks track PR #64 and PR #67 separately from the original acceptance suite.

| ID | Test | Status |
|---|---|---|
| S19 | Prevent repeated world maps | Implementation reviewed |
| S20 | Prevent unsupported map selection | Implementation reviewed |
| S21 | Reject international fare request | Server-side implementation reviewed |
| S22 | Reject international booking | Server-side implementation reviewed |
| S23 | Supported local fare calculation | PASS |
| S24 | Reject invalid geographical coordinates | Implementation reviewed |
| S25 | Prevent repeated booking clicks | Implementation reviewed |
| S26 | Ignore outdated fare responses | Implementation reviewed |
| S27 | Lock map selection during active trip | Implementation reviewed |

The supplementary checks other than S23 have not been individually confirmed through separate execution evidence in this report.

Source inspection confirms the corresponding protections are implemented.

The original acceptance suite contains S1 through S18.

---

## 6. Defect Report

| ID | Defect | Resolution | Verification Status |
|---|---|---|---|
| B1 | Blank line before PHP opening tag affected JSON responses | PR #37 | Previous regression passed |
| B2 | Negative zero displayed in surge breakdown | PR #38 | Engine regression passed |
| B3 | Invalid driver rating range | PR #38 | Engine regression passed |
| B4 | Windows engine returned invalid JSON | PR #57 | Windows booking and fare tests passed |
| B5 | Missing CARTO driver map configuration | PR #55 | Both maps displayed successfully |
| B6 | Floating-point error at 5 km matching boundary | PR #63 | Latest Windows M5 test passed |
| B7 | Repeated world maps | PR #64 | Implementation reviewed |
| B8 | Invalid or wrapped geographical coordinates | PR #64 | Implementation reviewed |
| B9 | International rides could be booked | PR #64 | Server-side correction reviewed |
| B10 | Unrealistic international fare estimates | PR #64 | Server-side correction reviewed |
| B11 | Passenger map could change during active trip | PR #67 | Implementation reviewed |

### 6.1 Service Area Defect

During earlier testing, an unsupported international ride from Dhaka to India was successfully booked with an estimated fare of BDT 52,912.34.

The defect was identified by Nafez.

PR #64 corrected the implementation in:

- `api/config/geo.php`
- `api/passenger/estimate_fare.php`
- `api/passenger/book_ride.php`
- `public/assets/js/booking.js`

Configured operating boundary:

| Boundary | Coordinate |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

Both pickup and destination coordinates must fall inside the supported region.

The region is a configured rectangular operating area, not an official administrative boundary.

### 6.2 Local Setup Issue

After downloading the updated repository, Windows initially reported that the fare calculator executable could not be found.

The issue was resolved by running:

    engine\build.bat

The build completed successfully with 31 passed and 0 failed.

Fare estimation and ride booking worked afterward.

This was a local setup issue rather than a confirmed application source defect.

### 6.3 Browser Session Issue

A permission error occurred when passenger and driver accounts shared the same browser session.

Separate normal and InPrivate browser sessions resolved the issue.

The passenger and driver dashboards subsequently operated successfully.

### 6.4 Active Trip Protection

PR #67 introduced active trip map locking.

Source review confirmed that the booking map click handler checks whether a trip is active before accepting new pickup or destination selections.

---

## 7. Requirements Verification

| Requirement Area | Verification Status |
|---|---|
| Authentication | Verified through API and browser tests |
| Passenger registration | Tester-confirmed browser pass |
| Passenger booking | Verified through API and browser tests |
| Fare calculation | Verified through engine, API and browser tests |
| Driver matching | Verified through engine, API and browser tests |
| Driver operations | Verified through API and browser tests |
| Ride lifecycle | Verified through API and browser tests |
| Driver rating | Tester-confirmed browser pass |
| Cancellation | Tester-confirmed browser pass |
| Administrator operations | Tester-confirmed browser pass and API regression |
| CR-01 fare rules | Tester-confirmed browser pass and API regression |
| Service area restrictions | Implementation reviewed |
| Map rendering | Verified through browser testing |
| Active trip offline protection | Verified through browser testing |
| Active trip map locking | Implementation reviewed |

Detailed requirement mappings are documented in:

    docs/TRACEABILITY.md

---

## 8. Continuous Integration

GitHub Actions provides:

- C/C++ engine compilation.
- Engine unit testing.
- PHP syntax validation.

The project team reported successful CI on develop commit `0b7c522`.

CI also passed on the conflict-resolved documentation PR #68 at commit `b06c8b9`.

| Check | Result |
|---|---|
| Latest checked develop CI | PASS |
| Documentation PR #68 CI | PASS |
| Merge conflicts in PR #68 | Resolved |

CI success does not replace individual browser verification.

---

## 9. Known Limitations

- Fare calculation uses straight-line distance rather than road distance.
- Trip status uses polling every 3 seconds.
- Address-name search is not implemented.
- Online payment processing is not implemented.
- Real-time GPS tracking is not implemented.
- The application is intended for localhost demonstration.
- Production HTTPS deployment is not configured.
- External map tiles require internet connectivity.
- Service area validation uses a rectangular boundary.
- Engine binaries must be compiled on the target platform.
- Supplementary map regression checks are documented separately from the original acceptance suite.

---

## 10. Final Conclusion

The latest recorded testing results are:

- Windows engine unit tests: 31/31 passed.
- Latest Linux engine unit tests: 31/31 passed, team-reported.
- PHP engine integration: all checks passed, team-reported.
- Postman API assertions: 77/77 passed, team-reported.
- Original browser tests: 18/18 passed, tester-confirmed.
- GitHub Actions CI: passed.

Successful end-to-end ride booking, driver matching, trip completion, final fare consistency, rating and cancellation were demonstrated during Windows browser testing.

The original acceptance test suite has passed.

Supplementary regression coverage and its verification limitations are documented in Section 5.5.

## 11. Sign-off

| Role | Name | Status |
|---|---|---|
| QA Lead | RAHMAN Md NAFEZUR (20244141) | Original acceptance tests completed |
| Project Lead | NIBIR MD FARDIN ISLAM (20244161) | Release approval required |

**Final Verdict: Ready for release v1.0 based on the original acceptance test suite, subject to project lead acceptance of the documented supplementary verification limitations.**
