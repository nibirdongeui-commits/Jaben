# Jaben v1.0 Release Notes

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Initial release notes |
| 1.1 | 2026-12-06 | Nafez | Integrated bug fixes and updated release verification status |

**Project:** Jaben — Ride-Hailing Web Platform

**Target release:** v1.0

**Target branch:** main

**Development branch:** develop

**Release status:** Pending final regression testing and project lead approval.

**Repository:** https://github.com/nibirdongeui-commits/Jaben

## 1. Project Overview

Jaben is a ride-hailing web application designed for Dhaka and surrounding supported areas.

The system connects passengers with available nearby drivers and provides transparent fare estimation before booking.

The application includes a passenger interface, driver dashboard, administrator dashboard, C fare calculation engine, C++ driver matching engine, PHP APIs and MySQL database.

## 2. Development Milestones

| Milestone | Description |
|---|---|
| v0.1-prototype | Initial application prototype |
| srs-v1.0 | Software Requirements Specification baseline |
| sdd-v1.0 | Software Design Description baseline |
| srs-v1.1 | Updated requirements for CR-01 |
| sdd-v1.1 | Updated design for CR-01 |
| v1.0 | Target final application release |

## 3. Features

### 3.1 Passenger

- Passenger registration and login.
- Password hashing using bcrypt.
- Interactive pickup and drop-off selection.
- Fare estimation before booking.
- Base, distance, time and surge fare breakdown in BDT.
- Nearby driver matching within 5 km.
- Driver name, vehicle, plate number, rating and ETA.
- Trip status monitoring.
- Ride cancellation before pickup.
- Driver rating from 1 to 5.
- Service area validation.
- Restricted map movement and zoom.
- Prevention of repeated world maps.
- Prevention of unsupported international bookings.
- Protection against stale fare responses.
- Protection against repeated booking clicks while processing.
- Passenger map locking during an active trip.

### 3.2 Driver

- Driver registration and login.
- Online and offline availability.
- Location updates using the map.
- Assigned ride details.
- Pickup and drop-off information.
- Estimated fare information.
- Ordered ride status transitions.
- Prevention of invalid status transitions.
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
- Per-kilometer rate management.
- Per-minute rate management.
- Surge multiplier management.
- Fare rule history.

### 3.4 Fare Calculation Engine

- Implemented in C.
- Configurable fare parameters.
- Distance and time charges.
- Surge multiplier.
- Detailed fare breakdown.
- Invalid input validation.
- Two-decimal fare calculation.

### 3.5 Driver Matching Engine

- Implemented in C++.
- Haversine distance calculation.
- Maximum 5 km pickup matching radius.
- Distance and rating-based driver scoring.
- Rating validation.
- Deterministic tie-breaking.
- Estimated arrival time calculation.
- Invalid driver record handling.

## 4. Change Request CR-01

CR-01 introduced administrator control over fare rules.

The administrator can change:

- Base fare.
- Per-kilometer rate.
- Per-minute rate.
- Surge multiplier.

The newest saved fare rule is used for subsequent fare calculations.

Implementation and related API tests were added through PR #43.

## 5. Bug Fixes and Improvements

| Pull Request | Improvement |
|---|---|
| #37 | Corrected PHP response formatting and introduced shared API helpers |
| #38 | Corrected negative-zero fare breakdown and driver rating validation |
| #43 | Added administrator fare management and CR-01 tests |
| #55 | Corrected missing CARTO configuration on the driver map |
| #57 | Corrected Windows engine execution using proc_open without a shell |
| #63 | Corrected floating-point tolerance at the 5 km matching boundary |
| #64 | Added service area validation and prevented repeated world maps |
| #67 | Locked passenger map interaction during an active trip |

### 5.1 Service Area Improvements

The previous application could accept unsupported international destinations and calculate unrealistic fares.

PR #64 introduced:

- Server-side pickup and destination validation.
- Frontend service area validation.
- Geographical coordinate validation.
- Map movement restrictions.
- Zoom restrictions.
- Disabled world map wrapping.
- Protection against outdated fare responses.
- Protection against repeated booking clicks.

Configured service area:

| Boundary | Value |
|---|---|
| Minimum latitude | 23.60 |
| Maximum latitude | 24.10 |
| Minimum longitude | 90.20 |
| Maximum longitude | 90.65 |

Both pickup and destination must be within the configured region.

The region is a rectangular operating boundary, not an official administrative boundary.

PR #64 has been merged into develop. Final regression verification remains pending.

### 5.2 Active Trip Map Protection

PR #67 restricts passenger map interaction during an active trip to prevent unintended changes to pickup and drop-off selections.

The implementation has been merged into develop. Final browser verification remains pending.

## 6. Quality Assurance

### 6.1 Previous Automated Results

| Test Category | Passed | Failed |
|---|---|---|
| Engine unit tests | 31/31 | 0 |
| PHP engine integration | 5/5 | 0 |
| Postman API assertions | 77/77 | 0 |

The Postman collection contains 53 requests and 77 assertions.

These results refer to the previous Windows regression run.

### 6.2 Previous Windows Performance Results

| Metric | Result |
|---|---|
| PHP version | 8.2.12 |
| Fare calculator average | 17.6 ms |
| Fare calculator maximum | 33.9 ms |
| Driver matcher average | 19.8 ms |
| Driver matcher maximum | 28.3 ms |
| API average response | 65 ms |
| Postman execution duration | 8.95 seconds |

### 6.3 Final Verification

| Verification Activity | Status |
|---|---|
| Previous engine tests | Passed |
| Previous integration tests | Passed |
| Previous Postman tests | Passed |
| Latest engine regression | Pending |
| Latest API regression | Pending |
| Original browser tests S1-S18 | Pending |
| Additional regression tests S19-S27 | Pending |
| Latest CI verification | Pending |
| Final QA approval | Pending |

Earlier successful results do not establish that subsequent changes have passed regression testing.

See `docs/TEST_REPORT.md` for detailed evidence.

### 6.4 Continuous Integration

GitHub Actions provides automated engine builds, engine unit tests and PHP syntax validation.

The team uses pull requests, peer reviews and regression testing for quality management.

## 7. Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| UI framework | Bootstrap |
| Backend | PHP |
| Database | MySQL / MariaDB |
| Fare engine | C |
| Matching engine | C++ |
| Maps | Leaflet, OpenStreetMap data, CARTO |
| Charts | Chart.js |
| Local server | XAMPP |
| API testing | Postman |
| Continuous integration | GitHub Actions |
| Version control | Git and GitHub |

Third-party components are documented in `docs/THIRD_PARTY.md`.

## 8. Installation

1. Clone or download the application repository.
2. Place it inside `C:\xampp\htdocs\Jaben` on Windows.
3. Start Apache and MySQL.
4. Import `database/schema.sql` using phpMyAdmin.
5. Build the engine with `engine\build.bat` on Windows or `engine/build.sh` on Linux.
6. Confirm the engine tests pass.
7. Open http://localhost/Jaben/public/ in a browser.

The engine requires a compatible GCC/G++ compiler.

External map tiles and CDN libraries require internet access.

See `README.md` and `docs/USER_MANUAL.md` for further instructions.

## 9. Demo Accounts

| Role | Email | Password |
|---|---|---|
| Passenger | arif@jaben.com | password |
| Driver | karim@jaben.com | password |
| Administrator | admin@jaben.com | password |

These accounts are intended for local demonstration only.

## 10. Known Limitations

- Fare calculations use straight-line distance rather than road distance.
- Trip status uses polling every 3 seconds.
- Location selection is performed using the map.
- Address-name search is not implemented.
- Service area validation uses a rectangular boundary.
- The application is intended for local demonstration.
- Online payment processing is not implemented.
- Real-time GPS tracking is not implemented.
- A dedicated mobile application is not implemented.
- Production HTTPS deployment is not configured.
- Engine binaries must be built for the target platform.

## 11. Future Improvements

- Address-name search.
- Actual road routing.
- Improved geographical service boundaries.
- Real-time GPS tracking.
- Online payments.
- WebSocket-based trip updates.
- Mobile application development.
- Production deployment and HTTPS.
- Additional performance and load testing.

## 12. Contributors

| Member | Student ID | Main Contributions |
|---|---|---|
| NIBIR MD FARDIN ISLAM | 20244161 | Project plan, stakeholder interview, requirements, SRS and SDD, architecture, database, CR-01 coordination, integration, final report and release |
| ISLAM MD RAKIBUL | 20244203 | Domain analysis, engine design, C/C++ engine, backend APIs, engine testing and engine report |
| SHAKIB MD SAJJAD | 20244094 | Survey, personas, user stories, use cases, wireframes, UI style guide, passenger and driver frontend, user manual |
| RAHMAN Md NAFEZUR | 20244141 | Meeting minutes, SRS and SDD assembly, traceability, test plan, test cases, admin dashboard, fare management, CI, Postman testing, service area validation, repeated map prevention, final test report, release notes and presentation |

## 13. Related Documentation

- [Software Requirements Specification](SRS.md)
- [Software Design Description](SDD.md)
- [Test Plan](TEST_PLAN.md)
- [Test Cases](TEST_CASES.md)
- [Test Report](TEST_REPORT.md)
- [Engine Test Report](ENGINE_TEST_REPORT.md)
- [Traceability Matrix](TRACEABILITY.md)
- [Third-Party License Audit](THIRD_PARTY.md)
- [User Manual](USER_MANUAL.md)
- [Final Report](FINAL_REPORT.md)
- [Final Presentation](presentation/Jaben-final-presentation.pptx)

## 14. Release Approval

| Role | Name | Status |
|---|---|---|
| QA Lead | RAHMAN Md NAFEZUR | Final verification pending |
| Project Lead | NIBIR MD FARDIN ISLAM | Release approval pending |

The final release tag and publication date must be confirmed when the release is created.

**Release status: Pending final verification and approval.**
