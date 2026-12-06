# Jaben Test Report: Release v1.0

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Initial regression testing |
| 1.1 | 2026-12-06 | Nafez | Windows regression results, service area fixes and release verification status |

**Project:** Jaben Ride-Hailing System

**QA Lead:** RAHMAN Md NAFEZUR

**Student ID:** 20244141

**Repository:** https://github.com/nibirdongeui-commits/Jaben

Layout based on IEEE 829 (test summary report).

- Test plan: `docs/TEST_PLAN.md`
- Test cases: `docs/TEST_CASES.md`
- Engine report: `docs/ENGINE_TEST_REPORT.md`
- Traceability: `docs/TRACEABILITY.md`

---

## 1. Summary

| Level | Tool | Tests | Passed | Failed |
|---|---|---|---|---|
| Unit (engine) | C/C++ test program | 31 | 31 | 0 |
| Command line (engine contract) | Manual engine checks, team report | 9 | 9 | 0 |
| Integration (PHP to engine) | engine_timing.php | 5 | 5 | 0 |
| API regression | Postman / Newman | 77 assertions | 77 | 0 |
| System (browser) | Manual | 18 | Pending | Pending |
| CI | GitHub Actions | Engine and PHP checks | Verify latest run | Pending |

**Verdict:** Previous automated regression tests passed successfully. Final release approval is pending verification of the latest integrated changes and manual browser tests.

---

## 2. Scope of Testing

### 2.1 Tested Components

- User registration and authentication.
- Passenger fare estimation.
- Passenger ride booking.
- Driver matching engine.
- Driver availability and location updates.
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

Additional changes integrated afterward include:

- PR #63: Engine radius floating-point tolerance.
- PR #64: Service area validation and repeated map prevention.
- PR #67: Passenger map locking during an active trip.

These changes require final regression verification before release sign-off.

### 2.3 Out of Scope

- Online payment processing.
- Real-time GPS tracking.
- Mobile application.
- Public production hosting.
- Real road routing.
- Large-scale production load testing.

---

## 3. Automated Test Results

### 3.1 Test Environment

| Item | Configuration |
|---|---|
| Operating system | Microsoft Windows |
| Server | XAMPP |
| Web server | Apache |
| PHP version | 8.2.12 |
| Database | MySQL/MariaDB |
| Database name | jaben_db |
| Engine | C and C++ |
| API testing tool | Postman |
| Application URL | http://localhost/Jaben/public/ |
| Tester | Nafez |
| Previous test date | 2026-12-05 |

### 3.2 Engine Unit Tests

Command:

    engine\build.bat

Previous observed result:

    31 passed, 0 failed

| Metric | Result |
|---|---|
| Total unit tests | 31 |
| Passed | 31 |
| Failed | 0 |
| Success rate | 100% |

**Previous result: PASS**

Final verification after PR #63: Pending.

### 3.3 PHP and Engine Integration

Command:

    php tests/integration/engine_timing.php

| Check | Previous result |
|---|---|
| Fare calculator execution | PASS |
| Driver matcher execution | PASS |
| Engine response validation | PASS |
| Performance checks | PASS |
| Input safety checks | PASS |
| Total | 5/5 PASS |

### 3.4 Performance Results

| Metric | Windows regression result |
|---|---|
| Fare calculator average | 17.6 ms |
| Fare calculator maximum | 33.9 ms |
| Driver matcher average | 19.8 ms |
| Driver matcher maximum | 28.3 ms |
| API average response time | 65 ms |
| Postman execution duration | 8.95 seconds |

The measured engine response times were within the project's performance targets.

### 3.5 API Regression Testing

Collection:

    tests/postman/jaben.postman_collection.json

| Metric | Previous result |
|---|---|
| Total requests in collection | 53 |
| Total assertions | 77 |
| Passed assertions | 77 |
| Failed assertions | 0 |
| Errors | 0 |
| Skipped assertions | 0 |
| Success rate | 100% |

**Previous result: PASS**

Final regression after the latest integrated fixes: Pending.

### 3.6 API Coverage

The API regression suite covers:

- Authentication and registration.
- Incorrect password rejection.
- Unauthorized access rejection.
- Role-based access control.
- Fare estimation.
- Passenger booking.
- Driver availability.
- Driver location updates.
- Ride status transitions.
- Ride cancellation.
- Driver rating.
- Admin dashboard.
- User suspension and reactivation.
- Fare rules updates.
- Surge multiplier validation.
- CR-01 requirements.

---

## 4. Manual Browser Testing

Testing should be performed using separate browser sessions for passengers, drivers and administrators.

### Demo Accounts

| Role | Email | Password |
|---|---|---|
| Passenger | arif@jaben.com | password |
| Driver | karim@jaben.com | password |
| Administrator | admin@jaben.com | password |

### 4.1 System Test Cases

| ID | Test | Expected Result | Result |
|---|---|---|---|
| S1 | Login with incorrect password | Error message displayed | Pending |
| S2 | Register a passenger | New account created successfully | Pending |
| S3 | Login as passenger | Booking page opens | Pending |
| S4 | Select pickup and destination | Fare breakdown appears | Pending |
| S5 | Driver switches online | Driver becomes available | Pending |
| S6 | Driver changes map location | Location updates successfully | Pending |
| S7 | Passenger books a ride | Matching driver is assigned | Pending |
| S8 | Driver receives ride | Passenger information appears | Pending |
| S9 | Complete ride lifecycle | Status updates in correct order | Pending |
| S10 | Compare estimated and final fare | Fare amounts match | Pending |
| S11 | Submit driver rating | Rating saved successfully | Pending |
| S12 | Cancel a ride | Ride status becomes CANCELLED | Pending |
| S13 | Driver goes offline during ride | Invalid operation rejected | Pending |
| S14 | Open admin dashboard | Statistics and chart displayed | Pending |
| S15 | Suspend and reactivate user | Account status changes correctly | Pending |
| S16 | Change surge to 1.5 | New fare estimate increases | Pending |
| S17 | Enter surge value of 6 | Invalid value rejected | Pending |
| S18 | Open passenger and driver maps | Map tiles display correctly | Pending |

### 4.2 Additional Regression Tests

The following tests verify fixes introduced by PR #64 and PR #67.

| ID | Test | Expected Result | Result |
|---|---|---|---|
| S19 | Zoom out repeatedly | Repeated world maps are prevented | Pending |
| S20 | Select an unsupported destination | Selection is rejected | Pending |
| S21 | Estimate fare from Dhaka to Busan through the API | HTTP 400 returned | Pending |
| S22 | Book a ride outside the service area through the API | HTTP 400 returned | Pending |
| S23 | Select a supported local route | Fare calculated normally | Pending |
| S24 | Submit invalid geographical coordinates | HTTP 400 returned | Pending |
| S25 | Click booking button repeatedly while processing | Duplicate submissions prevented by UI | Pending |
| S26 | Change selected points before fare response arrives | Outdated fare response ignored | Pending |
| S27 | Change map points during an active trip | Passenger booking map remains locked | Pending |

### 4.3 Manual Testing Summary

| Category | Total | Status |
|---|---|---|
| Original system tests | 18 | Pending |
| Additional regression tests | 9 | Pending |
| Total manual and additional checks | 27 | Pending |

Results must be updated after executing each test.

---

## 5. Defect Report

| ID | Defect | Resolution | Status |
|---|---|---|---|
| B1 | Blank line before PHP opening tag affected JSON responses | PR #37 | Fixed |
| B2 | Negative zero displayed in surge breakdown | PR #38 | Fixed |
| B3 | Driver rating was not limited correctly | PR #38 | Fixed |
| B4 | Engine returned invalid JSON on Windows XAMPP | PR #57 | Fixed; previous regression passed |
| B5 | Missing CARTO map key on driver page | PR #55 | Fixed; browser retest pending |
| B6 | Floating-point error at 5 km matching boundary | PR #63 | Fixed in code; final retest pending |
| B7 | World map repeated when zooming out | PR #64 | Fixed in code; retest pending |
| B8 | Invalid or wrapped map coordinates | PR #64 | Fixed in code; retest pending |
| B9 | International rides could be booked | PR #64 | Fixed in code; retest pending |
| B10 | Unrealistic international fare estimates | PR #64 | Fixed in code; retest pending |
| B11 | Booking map could be changed during an active trip | PR #67 | Fixed in code; retest pending |

### 5.1 Service Area Validation

During browser testing, an unsupported international ride was successfully booked from Dhaka to India, producing an unrealistic fare of approximately BDT 52,912.34.

The defect was identified by Nafez.

PR #64 introduced service area validation in:

- `api/config/geo.php`
- `api/passenger/estimate_fare.php`
- `api/passenger/book_ride.php`
- `public/assets/js/booking.js`

The implementation uses the following service area:

| Boundary | Coordinate |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

Both pickup and destination coordinates must be within this configured rectangular service area.

This is a configured operating region, not an official administrative boundary.

### 5.2 Map Improvements

PR #64 introduced:

- Minimum and maximum zoom limits.
- Restricted map movement.
- Disabled world map wrapping.
- Coordinate normalization.
- Frontend service area validation.
- Server-side service area validation.
- Protection against stale fare responses.
- Protection against repeated booking clicks while processing.

PR #64 was merged into develop on December 5, 2026 UTC.

PR #67 subsequently added passenger map locking during active trips.

---

## 6. Requirements Verification

| Requirement Area | Verification Status |
|---|---|
| Authentication | Previous API tests passed |
| Passenger booking | Previous API tests passed |
| Fare calculation | Previous engine and API tests passed |
| Driver matching | Previous engine and API tests passed |
| Driver operations | Previous API tests passed |
| Ride lifecycle | Previous API tests passed |
| Admin operations | Previous API tests passed |
| CR-01 fare rules | Previous API tests passed |
| Service area restriction | Implementation merged; retest pending |
| Map restrictions | Implementation merged; retest pending |
| Active trip map locking | Implementation merged; retest pending |

Detailed requirement-to-test mappings are maintained in:

    docs/TRACEABILITY.md

---

## 7. Quality Assurance and CI

GitHub Actions is used for automated quality checks.

The CI workflow includes:

- Building the C/C++ engine.
- Running engine unit tests.
- PHP syntax validation.

The QA process includes:

- Peer code reviews.
- Pull request verification.
- Automated regression testing.
- Manual browser testing.
- Defect reporting.
- Requirements traceability.
- Release documentation.

The latest CI results must be confirmed before release approval.

---

## 8. Known Limitations

- Straight-line distance is used instead of road distance.
- Trip status updates use periodic polling.
- The system is designed for localhost demonstration.
- Online payments are not implemented.
- Real GPS tracking is not implemented.
- HTTPS production deployment is not configured.
- Service area validation uses a rectangular coordinate boundary.
- The application requires compiled engine binaries.
- Location selection is performed through the map rather than address search.

---

## 9. Conclusion

The previous Windows regression run of Jaben successfully completed:

- 31 out of 31 engine unit tests.
- 5 out of 5 integration checks.
- 77 out of 77 API assertions.

No failures were observed in those automated runs.

Additional defects involving map behavior, unsupported international rides and active trip map interaction were addressed in subsequent pull requests.

The final release candidate requires regression verification and manual browser testing before the project can receive final QA approval.

---

## 10. Sign-off

| Role | Name | Status |
|---|---|---|
| QA Lead | RAHMAN Md NAFEZUR (20244141) | Final verification pending |
| Project Lead | NIBIR MD FARDIN ISLAM (20244161) | Release approval pending |

**Final Release Status: Pending final verification.**

