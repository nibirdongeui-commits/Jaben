# Jaben v1.0 Release Notes

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Initial release notes |
| 1.1 | 2026-12-06 | Nafez | Integrated bug fixes and verification status |
| 1.2 | 2026-12-06 | Nafez | Final acceptance results and release readiness |

**Project:** Jaben — Ride-Hailing Web Platform

**Target Release:** v1.0

**Target Branch:** main

**Development Branch:** develop

**Release Status:** Ready for release v1.0 based on the original acceptance suite, subject to project lead approval and acceptance of documented supplementary verification limitations.

**Repository:** https://github.com/nibirdongeui-commits/Jaben

## 1. Project Overview

Jaben is a ride-hailing web application designed for Dhaka and surrounding supported areas.

The application connects passengers with nearby available drivers and provides transparent fare estimation before booking.

The system includes:

- Passenger booking interface.
- Driver dashboard.
- Administrator dashboard.
- C fare calculation engine.
- C++ driver matching engine.
- PHP REST APIs.
- MySQL database.
- Interactive Leaflet maps.
- Automated regression testing.
- Continuous integration.

## 2. Development Milestones

| Milestone | Description |
|---|---|
| v0.1-prototype | Initial application prototype |
| srs-v1.0 | Requirements specification baseline |
| sdd-v1.0 | Design specification baseline |
| srs-v1.1 | Updated requirements for CR-01 |
| sdd-v1.1 | Updated design for CR-01 |
| v1.0 | Target final application release |

## 3. Features

### 3.1 Passenger

- Passenger registration and login.
- Secure password hashing using bcrypt.
- Interactive pickup and destination selection.
- Fare estimation before booking.
- Detailed fare breakdown in BDT.
- Nearby driver matching within 5 km of pickup.
- Driver information, vehicle, plate number, rating and ETA.
- Ride status monitoring.
- Ride cancellation before pickup.
- Driver rating after trip completion.
- Service area validation.
- Restricted map movement and zoom.
- Prevention of repeated world maps.
- Protection against unsupported international rides.
- Protection against stale fare responses.
- Protection against repeated booking clicks.
- Map interaction locking during active trips.

### 3.2 Driver

- Driver registration and login.
- Online and offline availability.
- Driver location updates.
- Assigned ride details.
- Pickup and drop-off information.
- Estimated fare display.
- Ordered ride status transitions.
- Prevention of invalid ride transitions.
- Prevention of going offline during an active ride.

### 3.3 Administrator

- Administrator authentication.
- Dashboard statistics.
- Total registered users.
- Online driver monitoring.
- Active ride monitoring.
- Revenue statistics.
- Seven-day dashboard chart.
- User suspension and reactivation.
- Base fare management.
- Per-kilometer fare management.
- Per-minute fare management.
- Surge multiplier management.
- Fare rule history.

### 3.4 Fare Calculation Engine

- Implemented in C.
- Configurable fare parameters.
- Distance and time calculations.
- Surge multiplier support.
- Detailed fare breakdown.
- Invalid input validation.
- Two-decimal fare calculation.

### 3.5 Driver Matching Engine

- Implemented in C++.
- Haversine distance calculation.
- Maximum 5 km pickup matching radius.
- Distance and rating-based scoring.
- Driver rating validation.
- Deterministic tie-breaking.
- Estimated arrival time calculation.
- Invalid driver record handling.

## 4. Change Request CR-01

CR-01 introduced administrator control over fare rules.

Administrators can update:

- Base fare.
- Per-kilometer rate.
- Per-minute rate.
- Surge multiplier.

The latest saved fare rule is used for subsequent fare calculations.

PR #43 implemented the change and related API regression tests.

## 5. Bug Fixes and Improvements

| Pull Request | Improvement |
|---|---|
| #37 | Corrected PHP response formatting and introduced shared API helpers |
| #38 | Corrected negative-zero fare breakdown and driver rating validation |
| #43 | Added administrator fare management and CR-01 tests |
| #55 | Corrected missing CARTO configuration on the driver map |
| #57 | Corrected Windows engine execution using proc_open |
| #63 | Corrected floating-point tolerance at the 5 km matching boundary |
| #64 | Added service area validation and prevented repeated world maps |
| #67 | Locked passenger map interaction during active trips |

### 5.1 Service Area Improvements

Earlier testing identified unsupported international ride bookings and unrealistic fares.

PR #64 introduced:

- Server-side pickup and destination validation.
- Frontend geographical validation.
- Map movement restrictions.
- Zoom restrictions.
- Disabled world map wrapping.
- Protection against stale fare responses.
- Protection against repeated booking clicks.

Configured service area:

| Boundary | Value |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

Both pickup and destination must be inside the configured region.

This represents a rectangular operating boundary, not an official administrative boundary.

The implementation is merged into develop. Supported local fare calculation passed browser testing. Supplementary negative-case execution coverage is described in the test report.

### 5.2 Active Trip Protection

PR #67 restricts passenger map interaction during an active trip.

The implementation is merged into develop and has been reviewed in the source code.

The driver-side protection against going offline during an active ride was successfully demonstrated during browser testing.

## 6. Final Quality Assurance Results

### 6.1 Automated and Browser Testing

| Test Category | Passed | Failed |
|---|---|---|
| Engine unit tests | 31/31 | 0 |
| PHP engine integration | 5/5 | 0 |
| Postman API assertions | 77/77 | 0 |
| Original browser acceptance tests | 18/18 | 0 |
| GitHub Actions CI | Passed | 0 |

The latest Linux automated regression results were reported by the project team on December 6, 2026.

The latest Windows engine build was performed by Nafez and returned 31 passed, 0 failed.

All 18 original browser acceptance tests were reported successful by the QA tester.

### 6.2 Performance Results

| Metric | Previous Windows Run | Latest Linux Run |
|---|---|---|
| Fare calculator average | 17.6 ms | 0.9 ms |
| Driver matcher average | 19.8 ms | 2.1 ms |
| API average response | 65 ms | 12 ms |
| API assertions passed | 77/77 | 77/77 |

The latest Windows engine unit test also measured matching 1,000 drivers in 0.022 ms.

Internal engine measurements and PHP integration timings represent different test levels.

### 6.3 End-to-End Demonstration

The Windows browser tests demonstrated:

- Incorrect password rejection.
- Successful passenger login.
- Successful fare calculation.
- Driver availability.
- Successful ride booking.
- Driver matching.
- Passenger and driver dashboard interaction.
- Trip completion.
- Final fare consistency.
- Driver rating.
- Passenger cancellation.
- Prevention of offline switching during an active ride.
- Passenger and driver map display.

Administrator and remaining original acceptance checks were confirmed successful by the QA tester.

Trip #1 completed with an estimated and final fare of BDT 109.94.

### 6.4 Verification Scope

The original browser acceptance suite S1-S18 passed.

Supplementary checks S19-S27 track additional map and service area improvements.

Their individual execution evidence and implementation-review status are documented in `docs/TEST_REPORT.md` and `docs/TRACEABILITY.md`.

The supplementary verification limitations should be accepted by the project lead before publishing the release.

### 6.5 Continuous Integration

GitHub Actions provides:

- C/C++ engine compilation.
- Engine unit testing.
- PHP syntax validation.

The project team reported successful CI on develop commit `0b7c522`.

CI also passed on the conflict-resolved documentation PR #68 at commit `b06c8b9`.

## 7. Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| UI framework | Bootstrap |
| Backend | PHP |
| Database | MySQL / MariaDB |
| Fare engine | C |
| Driver matching engine | C++ |
| Maps | Leaflet, OpenStreetMap data, CARTO |
| Dashboard charts | Chart.js |
| Local server | XAMPP |
| API testing | Postman |
| Continuous integration | GitHub Actions |
| Version control | Git and GitHub |

Third-party components are documented in `docs/THIRD_PARTY.md`.

## 8. Installation and Setup

### Requirements

- Windows or compatible Linux environment.
- Apache, PHP and MySQL.
- XAMPP or equivalent server environment.
- PHP 8.
- Compatible GCC and G++ compiler.
- Modern web browser.
- Internet access for map tiles and CDN dependencies.

### Local Installation

1. Clone or download the application repository.
2. Place the project inside `C:\xampp\htdocs\Jaben` on Windows.
3. Start Apache and MySQL.
4. Import `database/schema.sql` using phpMyAdmin.
5. Run `engine\build.bat` on Windows or `engine/build.sh` on Linux.
6. Confirm the engine build succeeds.
7. Open http://localhost/Jaben/public/ in a browser.

Use separate browser sessions when testing different user roles.

See `README.md` and `docs/USER_MANUAL.md` for further setup instructions.

## 9. Demo Accounts

| Role | Email | Password |
|---|---|---|
| Passenger | arif@jaben.com | password |
| Driver | karim@jaben.com | password |
| Administrator | admin@jaben.com | password |

These accounts are intended for local demonstration and testing only.

## 10. Known Limitations

- Fare calculations use straight-line distance rather than actual road distance.
- Trip status uses periodic polling.
- Address-name search is not implemented.
- Location selection uses the map.
- The service area is configured as a rectangular boundary.
- Online payments are not implemented.
- Real-time GPS tracking is not implemented.
- A dedicated mobile application is not implemented.
- Production HTTPS deployment is not configured.
- External map tiles require internet connectivity.
- Engine binaries must be compiled on the target platform.
- Supplementary regression verification coverage is documented separately.

## 11. Future Improvements

- Address-name search.
- Actual road routing.
- Improved geographical service boundaries.
- Real-time GPS tracking.
- Online payment processing.
- WebSocket-based trip updates.
- Mobile application development.
- Production deployment.
- HTTPS configuration.
- Additional load and performance testing.

## 12. Project Contributors

| Member | Main Contributions |
|---|---|
| Nibir | Project planning, stakeholder interview, requirements, SRS and SDD, architecture, database, CR-01 coordination, integration, final report and release |
| Rakib | Domain analysis, engine design, C/C++ engine, backend APIs, engine testing and engine report |
| Shakib | Survey, personas, user stories, use cases, wireframes, UI style guide, passenger and driver frontend, user manual |
| Nafez | Meeting minutes, SRS and SDD assembly, traceability, test plan and cases, administrator dashboard, fare management, CI, Postman tests, Windows regression, browser verification, service area validation, repeated map prevention, final test report, release notes and presentation |

## 13. Related Documentation

- [Software Requirements Specification](SRS.md)
- [Software Design Description](SDD.md)
- [Test Plan](TEST_PLAN.md)
- [Test Cases](TEST_CASES.md)
- [Test Report](TEST_REPORT.md)
- [Engine Test Report](ENGINE_TEST_REPORT.md)
- [Requirements Traceability Matrix](TRACEABILITY.md)
- [Third-Party License Audit](THIRD_PARTY.md)
- [User Manual](USER_MANUAL.md)
- [Final Presentation](presentation/Jaben-final-presentation.pptx)

## 14. Release Readiness

| Verification Activity | Status |
|---|---|
| Engine unit testing | PASS |
| PHP engine integration | PASS |
| Postman API regression | PASS |
| Original browser acceptance testing | PASS |
| GitHub Actions CI | PASS |
| Final documentation | Prepared for review |
| Supplementary regression coverage | Documented in test report |
| Project lead approval | Required |

The original acceptance suite has passed according to recorded evidence and tester confirmation.

The final release tag and publication date must be confirmed when the project lead publishes v1.0.

**Release Verdict: Ready for release v1.0 based on the original acceptance suite, subject to project lead approval and acceptance of the documented supplementary verification limitations.**
