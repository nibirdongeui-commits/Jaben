# Jaben Test Report: Release v1.0

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Initial regression testing |
| 1.1 | 2026-12-06 | Nafez | Windows regression results, integrated bug fixes and release verification status |

**Project:** Jaben Ride-Hailing System

**QA Lead:** RAHMAN Md NAFEZUR

**Student ID:** 20244141

**Repository:** https://github.com/nibirdongeui-commits/Jaben

Layout based on IEEE 829 (test summary report).

- Test plan: `docs/TEST_PLAN.md`
- Test cases: `docs/TEST_CASES.md`
- Engine report: `docs/ENGINE_TEST_REPORT.md`
- Traceability: `docs/TRACEABILITY.md`

## 1. Summary

| Level | Tool | Tests | Passed | Failed |
|---|---|---|---|---|
| Unit | C/C++ engine test program | 31 | 31 | 0 |
| Command line | Manual engine contract checks | 9 | 9 | 0 |
| Integration | engine_timing.php | 5 | 5 | 0 |
| API regression | Postman / Newman | 77 assertions | 77 | 0 |
| System browser tests | Manual | 18 | Pending | Pending |
| Additional regression | Manual and API | 9 | Pending | Pending |
| CI | GitHub Actions | Engine and PHP checks | Pending latest verification | Pending |

The command-line results are team-reported historical results.

**Verdict:** Previous automated regression tests passed. Final release approval remains pending until the latest integrated changes and manual browser checks are verified.

## 2. Scope of Testing

### 2.1 Tested Components

- User registration and authentication.
- Passenger fare estimation.
- Passenger ride booking.
- Driver matching.
- Driver availability.
- Driver location updates.
- Ride lifecycle management.
- Ride cancellation.
- Driver rating.
- Admin dashboard.
- User suspension and reactivation.
- Fare rules management.
- Surge pricing validation.
- API role-based access control.
- PHP and C/C++ engine integration.
- Database operations.

### 2.2 Release Candidate

The previous Windows regression run was performed after the Windows engine correction in PR #57.

Additional integrated changes include:

- PR #63: Engine radius floating-point tolerance.
- PR #64: Service area validation and repeated map prevention.
- PR #67: Passenger map locking during an active trip.

These changes require final regression testing before release approval.

### 2.3 Out of Scope

- Online payment processing.
- Real-time GPS tracking.
- Mobile application.
- Public production hosting.
- Real road routing.
- Large-scale production load testing.

## 3. Automated Test Results

### 3.1 Test Environments

| Run | Machine | PHP | Database | Tester / Source |
|---|---|---|---|---|
| A | Linux test machine | 8.3 | MariaDB 10.11 | Team-reported run, December 5 |
| B | Windows PC, XAMPP | 8.2.12 | MySQL/MariaDB | Nafez, December 5 |

Application URL:

http://localhost/Jaben/public/

Database:

`jaben_db`

A fresh test database should be imported from `database/schema.sql` before final regression testing.

### 3.2 Engine Unit Tests

Commands:

    engine\build.bat

    engine/build.sh

Previous Windows result:

    31 passed, 0 failed

| Metric | Result |
|---|---|
| Total unit tests | 31 |
| Passed | 31 |
| Failed | 0 |
| Success rate | 100% |

Both the team-reported Linux run and previous Windows run recorded passing engine tests.

Final engine verification after PR #63: Pending.

### 3.3 PHP and Engine Integration

Command:

    php tests/integration/engine_timing.php

| Check | Previous Windows Result |
|---|---|
| Fare calculator execution | PASS |
| Driver matcher execution | PASS |
| Engine response validation | PASS |
| Performance checks | PASS |
| Input safety checks | PASS |
| Total | 5/5 PASS |

### 3.4 Performance Results

| Metric | Run A: Team-reported Linux | Run B: Windows |
|---|---|---|
| Fare calculator average | 1.3 ms | 17.6 ms |
| Fare calculator maximum | Not recorded here | 33.9 ms |
| Driver matcher average | 3.3 ms | 19.8 ms |
| Driver matcher maximum | Not recorded here | 28.3 ms |
| API average response time | 17 ms | 65 ms |
| Postman execution duration | Not recorded here | 8.95 seconds |

Previous engine response times were within the project's stated performance targets.

Linux measurements are retained from the team's original report and were not independently reproduced during the Windows run.

### 3.5 API Regression Testing

Collection:

    tests/postman/jaben.postman_collection.json

| Folder | Test Cases | Requests |
|---|---|---|
| Day 3 | TC-AUTH-01 to 05, TC-FARE-01, TC-SEC-01, TC-SEC-02, TC-ADM-01 to 04 | 12 |
| Day 4 | TC-DRV-01 to 09, TC-PAS-01 to 11, TC-SEC-03, TC-ADM-05, TC-CR01-01 to 05, login/logout steps | 41 |
| Total | Complete regression collection | 53 |

| Metric | Previous Windows Result |
|---|---|
| Requests in collection | 53 |
| Total assertions | 77 |
| Passed assertions | 77 |
| Failed assertions | 0 |
| Errors | 0 |
| Skipped assertions | 0 |
| Success rate | 100% |

**Previous result: PASS**

Final API regression after subsequent integrated fixes: Pending.

### 3.6 API Coverage

The previous regression suite covered:

- Authentication and registration.
- Incorrect password rejection.
- Unauthorized access rejection.
- Role-based access control.
- Fare estimation.
- Passenger booking.
- Driver availability and location updates.
- Ride status transitions.
- Ride cancellation.
- Driver rating.
- Administrator dashboard.
- User suspension and reactivation.
- Fare rules updates.
- Surge multiplier validation.
- CR-01 requirements.

Expected API behavior includes:

- Incorrect password: HTTP 401.
- Missing authentication: HTTP 401.
- Unauthorized role: HTTP 403.
- Invalid coordinates: HTTP 400.
- Invalid ride state transition: HTTP 409.
- Duplicate active booking: HTTP 409.
- Going offline during a ride: HTTP 409.
- Invalid surge value: rejected.
- Completed ride fare equals the booking estimate.

## 4. Manual Browser Testing

Use separate browser sessions for the passenger, driver and administrator.

A fresh test database should be used.

### Demo Accounts

| Role | Email | Password |
|---|---|---|
| Passenger | arif@jaben.com | password |
| Driver | karim@jaben.com | password |
| Administrator | admin@jaben.com | password |

### 4.1 Original System Tests

| ID | Related Test | Steps | Expected Result | Result |
|---|---|---|---|---|
| S1 | TC-05 | Log in using an incorrect password | Error message displayed | Pending |
| S2 | TC-01 | Register a passenger and log in | Account created and booking page opens | Pending |
| S3 | TC-04 | Log in as Arif | Booking page opens | Pending |
| S4 | TC-09, TC-10 | Select pickup and drop-off | Fare breakdown appears in BDT | Pending |
| S5 | TC-DRV-01 | Log in as Karim and switch online | Driver becomes available | Pending |
| S6 | TC-DRV-02 | Update driver location near Farmgate | Marker and location update | Pending |
| S7 | TC-11, TC-12, TC-14 | Select pickup near Farmgate and book | Driver name, plate, rating and ETA appear | Pending |
| S8 | TC-DRV-04 | Open assigned driver's window | New ride details appear | Pending |
| S9 | TC-DRV-07 to 09 | Arrived, Start trip, Complete trip | Passenger status follows each transition | Pending |
| S10 | FR-FARE-06 | Compare final fare and estimate | Same fare amount | Pending |
| S11 | TC-PAS-07 | Submit four-star rating | Rating saved | Pending |
| S12 | TC-PAS-10 | Book another ride and cancel | Ride cancelled and driver released | Pending |
| S13 | TC-DRV-05 | Attempt to go offline during an active ride | Operation rejected | Pending |
| S14 | TC-ADM-02 | Open admin dashboard | Statistics and chart displayed | Pending |
| S15 | TC-ADM-03 | Suspend Nadia, test login, reactivate | Suspended login rejected | Pending |
| S16 | TC-CR01-03, 04 | Change surge to 1.5 and estimate again | New fare increases | Pending |
| S17 | TC-CR01-02, 05 | Enter surge 6, then restore normal rates | Invalid surge rejected | Pending |
| S18 | Map inspection | Open passenger and driver maps | Map tiles display correctly | Pending |

After surge testing, restore the default fare rates:

- Base fare: 50 BDT.
- Per-kilometer rate: 22 BDT.
- Per-minute rate: 3.5 BDT.
- Surge multiplier: 1.0.

### 4.2 Additional Regression Tests

These tests verify fixes introduced by PR #64 and PR #67.

| ID | Test | Expected Result | Result |
|---|---|---|---|
| S19 | Zoom out repeatedly | World map does not repeat | Pending |
| S20 | Attempt to select an unsupported destination | Selection is prevented or rejected | Pending |
| S21 | Estimate a Dhaka-to-Busan fare through the API | HTTP 400 returned | Pending |
| S22 | Submit an out-of-area booking through the API | HTTP 400 returned | Pending |
| S23 | Select a supported local route | Fare calculated normally | Pending |
| S24 | Submit invalid geographical coordinates | HTTP 400 returned | Pending |
| S25 | Click booking repeatedly while processing | Duplicate UI submissions prevented | Pending |
| S26 | Change points before fare response arrives | Outdated response ignored | Pending |
| S27 | Attempt to change map points during an active trip | Booking map remains locked | Pending |

### 4.3 Manual Test Summary

| Category | Total | Passed | Failed | Status |
|---|---|---|---|---|
| Original system checks | 18 | Pending | Pending | Not fully verified |
| Additional regression checks | 9 | Pending | Pending | Not fully verified |
| Total | 27 | Pending | Pending | Final verification required |

Record actual results, tester and execution time after each test.

## 5. Defect Report

| ID | Defect | Resolution | Retest Status |
|---|---|---|---|
| B1 | Blank line before PHP opening tag affected JSON responses | PR #37 | Previous pass |
| B2 | Negative zero displayed in surge breakdown | PR #38 | Previous pass: F13 |
| B3 | Driver rating was not limited correctly | PR #38 | Previous pass: M17 |
| B4 | Engine returned invalid JSON on Windows XAMPP | PR #57 | Previous regression passed |
| B5 | Missing CARTO map key on driver page | PR #55 | Browser retest pending |
| B6 | Floating-point error at the 5 km matching boundary | PR #63 | Final retest pending |
| B7 | Repeated world maps when zooming out | PR #64 | Retest pending |
| B8 | Invalid or wrapped geographical coordinates | PR #64 | Retest pending |
| B9 | International rides could be booked | PR #64 | Retest pending |
| B10 | Unrealistic international fare estimates | PR #64 | Retest pending |
| B11 | Booking map could be changed during an active trip | PR #67 | Retest pending |

### 5.1 Service Area Validation

During browser testing, an unsupported international ride was successfully booked from Dhaka to India with an estimated fare of approximately BDT 52,912.34.

The defect was identified by Nafez.

PR #64 introduced service area validation in:

- `api/config/geo.php`
- `api/passenger/estimate_fare.php`
- `api/passenger/book_ride.php`
- `public/assets/js/booking.js`

Configured service area:

| Boundary | Coordinate |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

Both pickup and destination must fall within this region.

The region represents a rectangular operating area rather than an official administrative boundary.

### 5.2 Map Improvements

PR #64 introduced:

- Minimum and maximum zoom limits.
- Restricted map movement.
- Disabled world map wrapping.
- Coordinate normalization.
- Frontend service area validation.
- Server-side service area validation.
- Protection against outdated fare responses.
- Protection against repeated booking clicks.

PR #64 was merged into develop on December 5, 2026 UTC.

PR #67 subsequently introduced active trip map locking.

### 5.3 Expected Driver Matching Behavior

No driver found is not necessarily a defect.

The matcher searches within 5 km of the pickup location. Demo drivers are located near Farmgate and Banani.

Testing should distinguish unavailable drivers from genuine matching failures.

## 6. Requirements Verification

| Requirement Area | Status |
|---|---|
| Authentication | Previous API tests passed |
| Passenger booking | Previous API tests passed |
| Fare calculation | Previous engine and API tests passed |
| Driver matching | Previous engine tests passed |
| Driver operations | Previous API tests passed |
| Ride lifecycle | Previous API tests passed |
| Administrator operations | Previous API tests passed |
| CR-01 fare rules | Previous API tests passed |
| Service area restrictions | Merged; retest pending |
| Map restrictions | Merged; retest pending |
| Active trip map locking | Merged; retest pending |

Detailed requirement mappings are maintained in `docs/TRACEABILITY.md`.

## 7. Quality Assurance and CI

GitHub Actions provides:

- C/C++ engine compilation.
- Engine unit testing.
- PHP syntax validation.

The quality assurance process includes:

- Peer reviews.
- Pull request verification.
- Automated regression testing.
- Manual browser testing.
- Defect reporting.
- Requirements traceability.
- Release documentation.

Latest CI results must be confirmed before release approval.

## 8. Known Limitations

- Straight-line distance is used instead of road distance.
- Trip status uses polling every 3 seconds.
- The system is intended for localhost demonstration.
- Online payments are not implemented.
- Real-time GPS tracking is not implemented.
- Production HTTPS deployment is not configured.
- The service area uses a rectangular boundary.
- The engine requires compiled binaries.
- Location selection uses the map rather than address-name search.

## 9. Conclusion

The previous Windows regression run completed:

- 31 of 31 engine unit tests.
- 5 of 5 integration checks.
- 77 of 77 API assertions.

No failures were observed in those automated runs.

The team's earlier Linux measurements are preserved as historical evidence.

Additional defects involving repeated maps, unsupported destinations and active trip map interaction were addressed through subsequent pull requests.

The latest integrated release candidate requires final regression and browser verification before QA approval.

## 10. Sign-off

| Role | Name | Status |
|---|---|---|
| QA Lead | RAHMAN Md NAFEZUR (20244141) | Final verification pending |
| Project Lead | NIBIR MD FARDIN ISLAM (20244161) | Release approval pending |

**Final Release Status: Pending final verification.**
