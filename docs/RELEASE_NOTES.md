# Jaben v1.0 Release Notes

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Initial release notes |
| 1.1 | 2026-12-06 | Nafez | Added integrated bug fixes and updated release verification status |

**Project:** Jaben — Ride-Hailing Web Platform

**Target Release:** v1.0

**Target Branch:** main

**Development Branch:** develop

**Release Status:** Pending final regression testing and project lead approval.

**Repository:** https://github.com/nibirdongeui-commits/Jaben

## 1. Project Overview

Jaben is a ride-hailing web application designed for Dhaka and surrounding supported areas.

The application connects passengers with available nearby drivers and provides transparent fare estimation before booking.

The system includes:

- Passenger booking interface.
- Driver dashboard.
- Administrator dashboard.
- C-based fare calculation engine.
- C++ driver matching engine.
- PHP REST APIs.
- MySQL database.
- Interactive Leaflet maps.
- Automated testing and continuous integration.

## 2. Development Milestones

| Milestone | Description |
|---|---|
| v0.1-prototype | Initial application prototype |
| srs-v1.0 | Software Requirements Specification baseline |
| sdd-v1.0 | Software Design Description baseline |
| srs-v1.1 | Updated requirements for CR-01 |
| sdd-v1.1 | Updated design for CR-01 |
| v1.0 | Planned final application release |

## 3. Features

### 3.1 Passenger Features

- Passenger registration and login.
- Secure password hashing using bcrypt.
- Interactive pickup and drop-off selection.
- Fare estimation before booking.
- Detailed fare breakdown.
- Automatic nearby driver matching.
- Driver name, vehicle, plate number, rating and ETA.
- Passenger trip status monitoring.
- Ride cancellation before pickup.
- Driver rating from 1 to 5.
- Service area validation.
- Restricted map zoom and movement.
- Prevention of repeated world maps.
- Prevention of unsupported international bookings.
- Protection against outdated fare estimation responses.
- Protection against repeated booking clicks while processing.
- Passenger map locking during an active trip.

### 3.2 Driver Features

- Driver registration and login.
- Online and offline availability.
- Driver location updates through the map.
- Display assigned passenger rides.
- View pickup and drop-off locations.
- View estimated fare.
- Update ride status in the correct order.
- Prevent invalid ride status transitions.
- Prevent going offline during an active ride.

### 3.3 Administrator Features

- Administrator login.
- Dashboard statistics.
- Total registered users.
- Online driver monitoring.
- Active ride monitoring.
- Revenue statistics.
- Seven-day revenue chart.
- User suspension and reactivation.
- Fare rate management.
- Base fare configuration.
- Per-kilometer rate configuration.
- Per-minute rate configuration.
- Surge multiplier configuration.
- Fare rule history.

### 3.4 Fare Calculation Engine

- Implemented using C.
- Configurable base fare.
- Distance-based charges.
- Time-based charges.
- Surge multiplier.
- Detailed fare breakdown.
- Invalid input validation.
- Two-decimal fare calculation.

### 3.5 Driver Matching Engine

- Implemented using C++.
- Haversine distance calculation.
- Maximum 5 km pickup matching radius.
- Distance and rating-based driver scoring.
- Driver rating validation.
- Deterministic tie-breaking.
- Estimated arrival time calculation.
- Invalid driver record handling.

## 4. Change Request CR-01

CR-01 introduced administrator control over fare rules.

The administrator can update:

- Base fare.
- Per-kilometer rate.
- Per-minute rate.
- Surge multiplier.

The newest saved fare rule is used for subsequent fare calculations.

The change was implemented through PR #43 with related requirements, design updates and API regression tests.

## 5. Bug Fixes and Improvements

| Pull Request | Improvement |
|---|---|
| #37 | Corrected PHP response formatting and introduced shared API helpers |
| #38 | Fixed negative-zero fare breakdown and driver rating validation |
| #43 | Added administrator fare management and CR-01 tests |
| #55 | Corrected missing CARTO configuration on the driver map |
| #57 | Corrected Windows XAMPP engine execution using proc_open without shell execution |
| #63 | Corrected floating-point tolerance at the 5 km driver matching boundary |
| #64 | Added service area validation and prevented repeated world maps |
| #67 | Locked passenger map interaction during an active trip |

### 5.1 Service Area Improvements — PR #64

The previous booking implementation could accept unsupported international destinations and calculate unrealistic fares.

The correction introduced:

- Server-side pickup validation.
- Server-side destination validation.
- Frontend service area validation.
- Valid geographical coordinate checks.
- Restricted map movement.
- Minimum and maximum zoom limits.
- Disabled world map wrapping.
- Protection against stale fare responses.
- Protection against repeated booking clicks while processing.

The configured operating region is:

| Boundary | Value |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

Both pickup and drop-off coordinates must be inside the supported region.

The service area is a configured rectangular boundary rather than an official administrative boundary.

Implementation was merged into develop through PR #64.

Final regression verification is pending.

### 5.2 Active Trip Map Protection — PR #67

Passenger map interaction is restricted during an active trip to prevent unintended changes to the selected pickup and destination.

Implementation was merged into develop through PR #67.

Final browser verification is pending.

## 6. Quality Assurance

### 6.1 Previous Automated Regression Results

| Test Category | Passed | Failed |
|---|---|---|
| Engine unit tests | 31/31 | 0 |
| PHP engine integration | 5/5 | 0 |
| Postman API assertions | 77/77 | 0 |

The Postman collection contains 53 API requests and 77 assertions.

These results were recorded during the previous Windows regression run.

### 6.2 Previous Windows Performance Results

| Metric | Result |
|---|---|
| PHP version | 8.2.12 |
| Fare calculator average | 17.6 ms |
| Fare calculator maximum | 33.9 ms |
| Driver matcher average | 19.8 ms |
| Driver matcher maximum | 28.3 ms |
| API average response time | 65 ms |
| Postman execution duration | 8.95 seconds |

### 6.3 Final Release Verification

| Verification Activity | Status |
|---|---|
| Previous engine regression | Passed |
| Previous PHP integration tests | Passed |
| Previous Postman regression | Passed |
| Latest engine regression | Pending |
| Latest API regression | Pending |
| Original browser tests S1-S18 | Pending |
| Additional regression tests S19-S27 | Pending |
| Latest CI verification | Pending |
| Final QA approval | Pending |

The previous automated results do not establish that all subsequent changes have passed regression testing.

Detailed results are maintained in:

- `docs/TEST_REPORT.md`
- `docs/ENGINE_TEST_REPORT.md`
- `docs/TRACEABILITY.md`
- `docs/TEST_PLAN.md`
- `docs/TEST_CASES.md`

### 6.4 Continuous Integration

GitHub Actions provides automated checks for:

- Building the C/C++ engine.
- Running engine unit tests.
- PHP syntax validation.

The team uses pull requests, peer review and regression testing to manage software quality.

## 7. Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| UI Framework | Bootstrap |
| Backend | PHP |
| Database | MySQL / MariaDB |
| Fare Engine | C |
| Matching Engine | C++ |
| Maps | Leaflet, OpenStreetMap data, CARTO |
| Dashboard Charts | Chart.js |
| Local Server | XAMPP |
| API Testing | Postman |
| Continuous Integration | GitHub Actions |
| Version Control | Git and GitHub |

Third-party components and licensing information are documented in:

`docs/THIRD_PARTY.md`

## 8. Installation and Setup

### Requirements

- Windows or compatible Linux environment.
- XAMPP or equivalent Apache, PHP and MySQL setup.
- PHP 8.
- GCC and G++ compatible compiler.
- Modern web browser.
- Internet connection for external map tiles and CDN libraries.

### Local Installation

1. Clone or download the application repository.
2. Place the project inside `C:\xampp\htdocs\Jaben` on Windows.
3. Start Apache and MySQL.
4. Import `database/schema.sql` using phpMyAdmin.
5. Build the C/C++ engine using `engine\build.bat` on Windows or `engine/build.sh` on Linux.
6. Confirm the engine tests pass.
7. Open the application in a web browser.

Application URL:

http://localhost/Jaben/public/

Additional setup instructions are available in `README.md`.

## 9. Demo Accounts

| Role | Email | Password |
|---|---|---|
| Passenger | arif@jaben.com | password |
| Driver | karim@jaben.com | password |
| Administrator | admin@jaben.com | password |

These accounts are intended for local demonstration and testing only.

## 10. Known Limitations

- Fare calculations use straight-line distance rather than actual road distance.
- Trip status uses periodic polling rather than real-time WebSocket communication.
- Location selection is performed through the map.
- Address-name search is not implemented.
- Service area validation uses a rectangular coordinate boundary.
- The application is designed for local demonstration.
- Online payment processing is not implemented.
- Real-time GPS tracking is not implemented.
- A dedicated mobile application is not implemented.
- Production HTTPS deployment is not configured.
- External map tiles require internet access.
- Engine binaries must be built for the target platform.

## 11. Future Improvements

- Address and location-name search.
- Real road routing and road-distance calculation.
- Improved service area boundaries.
- Real-time GPS tracking.
- Online payment integration.
- WebSocket-based trip status updates.
- Mobile application development.
- Production server deployment.
- HTTPS configuration.
- Additional performance and load testing.

## 12. Project Contributors

| Member | Student ID | Main Contributions |
|---|---|---|
| NIBIR MD FARDIN ISLAM | 20244161 | Project planning, requirements, architecture, database, change management, integration, final report and release coordination |
| ISLAM MD RAKIBUL | 20244203 | Domain analysis, C/C++ engine, backend APIs, engine testing and engine test report |
| SHAKIB MD SAJJAD | 20244094 | Survey, personas, user stories, use cases, wireframes, passenger and driver frontend, user manual |
| RAHMAN Md NAFEZUR | 20244141 | Meeting minutes, SRS and SDD assembly, traceability, test plan, test cases, admin dashboard, fare management, CI, Postman testing, service area validation, repeated map prevention, final test report, release notes and presentation |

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
- [Final Project Report](FINAL_REPORT.md)
- [Final Presentation](presentation/Jaben-final-presentation.pptx)

## 14. Release Approval

| Role | Name | Status |
|---|---|---|
| QA Lead | RAHMAN Md NAFEZUR | Final verification pending |
| Project Lead | NIBIR MD FARDIN ISLAM | Release approval pending |

The v1.0 release should be published after final regression testing, documentation review and project lead approval.

The final release tag and publication date must be confirmed when the release is created.

**Release status: Pending final verification and approval.**
