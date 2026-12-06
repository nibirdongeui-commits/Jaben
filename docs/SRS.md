
# Software Requirements Specification (SRS)
# Jaben — Ride-Hailing Web Platform

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-03 | Nafez | Baseline after requirements review |
| 1.1 | 2026-12-04 | Nibir | CR-01: admin can change fare rates (FR-SURGE-02 now Should, new FR-ADM-04, FR-ADM-05). See docs/change-requests/CR-01-fare-rules.md |

## 1. Introduction

### 1.1 Purpose

This document specifies the requirements of Jaben, a ride-hailing web application. It is intended for the development team, course instructor, and testers. It describes what the system must do and the quality requirements it must satisfy.

### 1.2 Scope

Jaben allows passengers to register, log in, select pickup and drop-off locations, view an estimated fare, and book rides. The system matches passengers with nearby available drivers and supports trip status updates until completion.

Drivers can manage their availability, view assigned rides, and update trip status. Administrators can monitor users, rides, and revenue.

The v1.0 project includes:
- User registration and login
- Passenger fare estimation and ride booking
- Driver matching
- Driver availability and trip status management
- Passenger trip status viewing and driver rating
- Administrative monitoring and user management

The following are out of scope for v1.0:
- Online payment processing and payment gateways
- A native Android or iOS application
- Real GPS tracking
- Public-server deployment

### 1.3 Definitions, Acronyms, and Abbreviations

| Term | Meaning |
|---|---|
| Passenger | Registered user who books rides |
| Driver | Registered user who accepts and completes rides |
| Admin | Staff user who monitors and manages the system |
| Fare engine | C program that calculates ride fares |
| Matcher | C++ program that selects an available driver |
| FR | Functional Requirement |
| NFR | Non-Functional Requirement |
| API | Application Programming Interface |
| SRS | Software Requirements Specification |
| SDD | Software Design Description |
| MoSCoW | Must, Should, Could, and Won't prioritization |

### 1.4 References

- IEEE 830-1998, Recommended Practice for Software Requirements Specifications
- `README.md`
- `docs/PROJECT_PLAN.md`
- `docs/API_DOCS.md`
- `docs/requirements/srs-core.md`
- `docs/requirements/interview-01.md`
- `docs/requirements/survey-results.md`
- `docs/requirements/domain-analysis.md`
- `docs/requirements/user-stories.md`
- `docs/requirements/personas.md`
- `docs/requirements/stakeholders.md`
- `docs/requirements/srs-engine-nfr.md`
- `docs/requirements/glossary.md`

### 1.5 Overview

Section 2 describes the product, its users, environment, constraints, and assumptions. Section 3 specifies the system interfaces, functional requirements, non-functional requirements, and user stories. Appendix A identifies the requirement sources.

## 2. Overall Description

### 2.1 Product Perspective

Jaben is a three-tier web application.

Its architecture consists of:

1. **Frontend:** HTML, CSS, and JavaScript running in a web browser.
2. **Backend:** PHP 8 REST API running through XAMPP.
3. **Database:** MySQL 8 for storing users, rides, fare rules, and related information.

The PHP API communicates with:
- A C command-line program for fare calculation.
- A C++ command-line program for driver matching.

The system uses a browser-based interface and a shared backend API.

### 2.2 Product Functions

The main functions are:

- Register and authenticate passengers and drivers.
- Manage user sessions and role-based access.
- Select pickup and drop-off locations.
- Calculate and display estimated ride fares.
- Find an available driver near the pickup location.
- Display assigned driver information.
- Allow drivers to switch between online and offline.
- Update and display ride status.
- Allow passengers to cancel before pickup.
- Save passenger ratings after completed rides.
- Allow administrators to monitor system statistics and manage user status.

### 2.3 User Classes and Characteristics

| User Class | Description | Main Needs |
|---|---|---|
| Passenger | Students and commuters who book rides | Clear fares, quick matching, driver information, trip status |
| Driver | Vehicle owners who provide rides | Availability controls, nearby requests, trip information |
| Admin | Team operator responsible for monitoring | User management, ride monitoring, system totals |
| Course Instructor | Evaluates the project | Clear documentation and working demonstration |
| Development Team | Builds and tests the system | Feasible requirements and clear technical specifications |

### 2.4 Operating Environment

The system is intended to run in the following environment:

- Windows 10/11 or Linux.
- XAMPP with Apache, PHP 8, and MySQL 8.
- GCC and G++ for building the C and C++ engine programs.
- Current versions of Chrome, Edge, or Firefox.
- OpenStreetMap map tiles with attribution.

### 2.5 Design and Implementation Constraints

- The application must run locally using XAMPP for the demonstration.
- No paid services are required.
- The backend must use PHP 8 and MySQL 8.
- Fare calculation must be handled by the C fare engine.
- Driver matching must be handled by the C++ matcher.
- The project follows a five-day development schedule.
- The first release must stay within the agreed v1.0 scope.

### 2.6 Assumptions and Dependencies

- Users have access to a supported web browser.
- Passengers and drivers provide valid registration information.
- Driver location is entered or simulated for v1.0; real GPS tracking is not included.
- The fare is recorded as an amount, and payment is handled in cash outside the application.
- The application depends on Apache, PHP, and MySQL being available.
- Map tiles are provided by OpenStreetMap with proper attribution.

## 3. Specific Requirements

Each requirement has a unique ID, a source, and a MoSCoW priority.

### 3.1 External Interface Requirements

#### 3.1.1 User Interfaces

The application provides separate interfaces for:

**Passenger**
- Registration and login pages.
- Pickup and drop-off selection.
- Fare estimate and fare breakdown.
- Ride booking.
- Assigned driver information.
- Trip status display.
- Ride cancellation and driver rating.

**Driver**
- Login page.
- Online/offline availability control.
- Assigned ride information.
- Pickup and drop-off details.
- Trip status update controls.

**Admin**
- Login page.
- Dashboard showing system totals.
- User management interface.
- Ride monitoring information.

#### 3.1.2 Software Interfaces

The application uses the following software components:

| Component | Technology | Purpose |
|---|---|---|
| Frontend | HTML, CSS, JavaScript | User interfaces |
| Backend | PHP 8 REST API | Application logic and requests |
| Database | MySQL 8 | Persistent data storage |
| Fare engine | C | Fare calculation |
| Driver matcher | C++ | Driver selection |
| Web server | Apache / XAMPP | Local application hosting |
| Map service | OpenStreetMap | Map display |

The REST API uses JSON request and response data.

The documented API base URL is:

`http://localhost/Jaben/api`

The standard response envelope is:

`success`, `message`, and `data`.

The endpoint details are documented separately in `docs/API_DOCS.md`.

### 3.2 Functional Requirements

#### 3.2.1 Authentication

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-AUTH-01 | The system shall allow users to register as passengers or drivers using their name, email, phone number, and password. | Domain | Must |
| FR-AUTH-02 | The system shall store passwords as secure hashes rather than plain text. | Domain | Must |
| FR-AUTH-03 | The system shall authenticate users and direct passengers to the booking page, drivers to the driver dashboard, and admins to the admin dashboard. | Domain | Must |
| FR-AUTH-04 | The system shall allow users to log out and end their active session. | Domain | Must |

#### 3.2.2 Passenger Functions

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-PAS-01 | The passenger shall be able to select pickup and drop-off locations on a map. | INT-05 | Must |
| FR-PAS-02 | The passenger shall see an estimated fare before booking a ride. | INT-01 | Must |
| FR-PAS-03 | The fare estimate should show the base fare, distance charge, and surge component. | INT-02 | Should |
| FR-PAS-04 | The passenger shall be able to book a ride. The system shall assign the best available driver within 60 seconds or report that no driver was found. | INT-03 | Must |
| FR-PAS-05 | After matching, the passenger shall see the driver's name, vehicle number, and rating. | INT-04 | Must |
| FR-PAS-06 | The passenger shall be able to view ride status: requested, matched, arrived, in progress, completed, or cancelled. | INT-05 | Must |
| FR-PAS-07 | The passenger shall be able to cancel a ride before pickup. | INT-06 | Must |
| FR-PAS-08 | After ride completion, the passenger should be able to rate the driver from 1 to 5. | INT-07 | Should |

#### 3.2.3 Driver Functions

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-DRI-01 | The driver shall be able to switch availability between online and offline. | US-09 | Must |
| FR-DRI-03 | The driver shall be able to view the pickup location, drop-off location, and fare for an assigned ride. | US-10 | Must |
| FR-DRI-04 | The driver shall be able to update the ride status to arrived, in progress, and completed in the correct order. | US-11 | Must |

Note: FR-DRI-02 is omitted because its behavior duplicates FR-MATCH-01 in the Driver Matching section.

#### 3.2.4 Fare Estimation and Surge

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-FARE-01 | The system shall calculate the estimated fare using (base fare + per-kilometre rate × distance + per-minute rate × duration) × surge, rounded to two decimal places. | DA-01, INT-01 | Must |
| FR-FARE-02 | Base fare, per-kilometre rate, per-minute rate, and surge shall be read from the `fare_rules` table rather than hard-coded. Default values shall be 50.00, 22.00, 3.50, and 1.00 respectively. | PROTO | Must |
| FR-FARE-03 | The fare engine shall reject negative distance, duration, or rates and return an error. | PROTO | Must |
| FR-FARE-04 | The fare engine shall reject non-numeric input, including NaN and infinity. | PROTO | Must |
| FR-FARE-05 | The fare estimate should return the base, distance, time, and surge components for display. | INT-02 | Should |
| FR-FARE-06 | The final fare of a completed ride should equal the estimate shown at booking. | INT-09 | Should |
| FR-SURGE-01 | The surge multiplier shall be between 1.0 and 5.0 inclusive. Other values shall be rejected. | DA-02, PROTO | Must |
| FR-SURGE-02 | The admin should be able to change the fare rules, including surge (added by CR-01 in v1.1). | DA-02, CR-01 | Should |
| FR-SURGE-03 | When surge is above 1.0, the passenger should see the multiplier before confirming the booking. | DA-02 | Should |

#### 3.2.5 Driver Matching

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-MATCH-01 | The matcher shall consider only online drivers who are not currently on a ride. | DA-03 | Must |
| FR-MATCH-02 | The matcher shall calculate driver-to-pickup distance using great-circle (Haversine) distance. | PROTO | Must |
| FR-MATCH-03 | Drivers more than 5.0 km from the pickup location shall be ignored. | DA-03, INT-03 | Must |
| FR-MATCH-04 | The matcher shall calculate each eligible driver's score as distance × (1 + (5 − rating) / 10). The lowest score wins. Ratings shall be limited to 1–5; a driver without ratings shall count as 5.0. | DA-03, DA-04 | Must |
| FR-MATCH-05 | If scores are equal, the closer driver shall win. If distance is also equal, the lower driver ID shall win. | PROTO | Must |
| FR-MATCH-06 | If no driver is within the matching radius, the system shall report that no driver was found within 60 seconds of booking. | INT-03 | Must |
| FR-MATCH-07 | The matcher should return an ETA in whole minutes based on an average city speed of 20 km/h, with a minimum of one minute. | DA-06 | Should |
| FR-MATCH-08 | Driver records with invalid coordinates or malformed data shall be skipped rather than causing the matcher to crash. | PROTO | Must |

#### 3.2.6 Administration

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-ADM-01 | The admin dashboard shall display total users, online drivers, active rides, and revenue. | Domain | Must |
| FR-ADM-02 | The admin should be able to suspend or reactivate a user. | Domain | Should |
| FR-ADM-03 | The system shall store every ride with its times, pickup, drop-off, and fare. | INT-08 | Must |
| FR-ADM-04 | The admin should be able to save new base, per-km, per-minute and surge rates. Each save adds a new `fare_rules` row and the newest row is used for new estimates (CR-01). | CR-01 | Should |
| FR-ADM-05 | The system shall reject fare rates outside these ranges: base 0 to 1000, per-km 0 to 500, per-minute 0 to 100, surge 1.0 to 5.0 (CR-01). | CR-01 | Must |

### 3.3 Non-Functional Requirements

#### 3.3.1 Performance and Efficiency

| ID | Requirement | Source | Priority |
|---|---|---|---|
| NFR-PERF-01 | The fare estimate API shall respond in under 1 second on the demonstration laptop using XAMPP and localhost. | INT-01 | Must |
| NFR-PERF-02 | All engine unit tests shall pass before an engine change is merged. | INT-03 | Should |

#### 3.3.2 Security

| ID | Requirement | Source | Priority |
|---|---|---|---|
| NFR-SEC-01 | Passwords shall be stored using PHP `password_hash` with bcrypt and shall never be stored in plain text. | Domain | Must |
| NFR-SEC-02 | Values passed to engine programs shall be handled using `escapeshellarg()` so unescaped user input does not reach the shell. | PROTO | Must |
| NFR-SEC-03 | SQL queries shall use prepared statements. | Domain | Must |
| NFR-SEC-04 | Driver and admin API endpoints shall reject requests from users without the required role using HTTP 403. | Domain | Must |

#### 3.3.3 Reliability

| ID | Requirement | Source | Priority |
|---|---|---|---|
| NFR-REL-01 | Identical fare and matching inputs shall produce identical outputs. | PROTO | Must |
| NFR-REL-02 | All engine unit tests shall pass before an engine change is merged. | PROTO | Must |

#### 3.3.4 Usability

| ID | Requirement | Source | Priority |
|---|---|---|---|
| NFR-USE-01 | A new passenger should be able to book a ride in four clicks or fewer after logging in. | INT-02 | Should |
| NFR-USE-02 | Fares should be displayed in Bangladeshi taka (BDT), with two decimal places and the ৳ symbol. | DA-01 | Should |

#### 3.3.5 Portability

| ID | Requirement | Source | Priority |
|---|---|---|---|
| NFR-PORT-01 | The system shall run on Windows 10/11 and Linux with XAMPP, PHP 8, and MySQL 8. | Constraint | Must |
| NFR-PORT-02 | The engine programs shall build using one command through `build.bat` or `build.sh`, using GCC/G++ without requiring extra DLLs. | PROTO | Must |

#### 3.3.6 Maintainability

| ID | Requirement | Source | Priority |
|---|---|---|---|
| NFR-MAIN-01 | Fare and matching logic shall remain separate from command-line wrappers so that the logic can be unit tested. | PROTO | Should |

### 3.4 User Stories and Acceptance Criteria

The following user stories summarize the main user goals and expected outcomes.

| ID | User Story | Priority |
|---|---|---|
| US-01 | As a user, I want to register and log in so that I can access the system. | Must |
| US-02 | As a passenger, I want to see the fare before booking so that I can decide whether to book. | Must |
| US-03 | As a passenger, I want to see a fare breakdown so that I understand the price. | Should |
| US-04 | As a passenger, I want to book a ride and get a nearby driver quickly. | Must |
| US-05 | As a passenger, I want to see driver details so that I know who is coming. | Must |
| US-06 | As a passenger, I want to follow trip status so that I know what is happening. | Must |
| US-07 | As a passenger, I want to cancel before pickup if necessary. | Must |
| US-08 | As a passenger, I want to rate the driver after the ride. | Should |
| US-09 | As a driver, I want to switch online or offline so that I control when I receive requests. | Must |
| US-10 | As a driver, I want to see the details of my assigned ride. | Must |
| US-11 | As a driver, I want to update trip status so that the passenger stays informed. | Must |
| US-12 | As an admin, I want to see system totals so that I can monitor the service. | Must |
| US-13 | As an admin, I want to suspend a user when necessary. | Should |
| US-14 | As a passenger, I want to share my trip with a friend. | Won't (v1.0) |

#### Acceptance Criteria

**US-01: Register and Log In**
- Given a user is on the registration page, when valid registration information is submitted, then the account is created.
- Given a registered user enters correct credentials, when login is submitted, then the user is directed to the correct role page.
- Given incorrect credentials are entered, then the system displays an error and keeps the user logged out.

**US-02: See Fare Before Booking**
- Given pickup and drop-off locations have been selected, when the passenger requests an estimate, then the estimated fare is displayed before booking.

**US-03: See Fare Breakdown**
- Given a fare estimate is available, when the passenger opens its details, then the base fare, distance charge, and surge component are displayed and add up to the total.

**US-04: Book a Ride**
- Given at least one eligible driver is available nearby, when the passenger books a ride, then the system assigns a driver within 60 seconds.
- Given no eligible driver is available, then the passenger is informed that no driver was found.

**US-05: See Driver Details**
- Given a ride has been matched, then the passenger can see the driver's name, vehicle number, and rating.

**US-06: Follow Trip Status**
- Given a ride is active, when the driver updates its status, then the passenger's interface displays the new status.

**US-07: Cancel Before Pickup**
- Given a ride is matched but has not started, when the passenger selects Cancel, then the ride is marked cancelled and the driver is made available again.
- Given a trip is already in progress, then the Cancel button is not shown.

**US-08: Rate the Driver**
- Given a ride is completed, when the passenger submits a rating from 1 to 5, then the rating is saved and the driver's average is updated.

**US-09: Driver Availability**
- Given a driver is logged in, when the driver switches Online, then the driver becomes eligible for matching.
- When the driver switches Offline, then the driver receives no new ride assignments.

**US-10: Driver Sees Assigned Ride**
- Given a ride is assigned to a driver, then the driver can see the pickup, drop-off, and fare.

**US-11: Update Trip Status**
- Given a ride is assigned, when the driver updates the status to Arrived, Start Trip, and Complete in order, then the ride status is updated accordingly.

**US-12: Admin Dashboard**
- Given an admin logs in, when the dashboard loads, then it displays total users, online drivers, active rides, and revenue.

**US-13: Suspend a User**
- Given an admin is viewing the user list, when the admin suspends a user, then that user can no longer log in until reactivated.

### 3.5 Out-of-Scope Requirements for v1.0

The following features are not included in the first release:

- Online card or mobile wallet payment processing.
- Native Android or iOS applications.
- Real GPS tracking.
- Public-server deployment.
- Sharing trips with friends.
- ~~Dynamic fare-rule changes through the admin interface.~~ Moved into scope in v1.1 by CR-01.

These features may be considered for future versions through the change request process.

## Appendix A. Requirement Sources

The requirements in this document are based on the following project materials:

| Source | Description |
|---|---|
| Domain | Domain and competitor analysis |
| INT-01 to INT-09 | Stakeholder interview requirements |
| SRV-01 to SRV-05 | User survey findings |
| DA-01 to DA-06 | Domain analysis findings |
| PROTO | Existing v0.1 prototype engine |
| US-01 to US-14 | User stories and acceptance criteria |
| Constraint | Project plan and technical constraints |

Supporting documents:
- `docs/requirements/domain-analysis.md`
- `docs/requirements/interview-01.md`
- `docs/requirements/survey-results.md`
- `docs/requirements/srs-engine-nfr.md`
- `docs/requirements/user-stories.md`
- `docs/requirements/personas.md`
- `docs/requirements/stakeholders.md`

## Appendix B. Traceability

Every functional and non-functional requirement should be connected to its source, design component, implementation, and test case in the project's traceability matrix.

The traceability matrix is maintained separately from this document and should be updated when requirements change.
