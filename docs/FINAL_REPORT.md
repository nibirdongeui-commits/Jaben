# Jaben: Software Engineering Project Documentation

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-03 | Nibir | Outline with sources per section |
| 1.0 | 2026-12-05 | Nibir | Full report for release v1.0, with parts from Rakib (engine, backend), Shakib (UI), Nafez (testing) |

**Course:** Software Engineering 502098-002/3, Department of Intelligence Computing
**Project title:** Jaben, a ride hailing system for Dhaka
**Submitted to:** Hamdi
**Date:** 7 December 2026
**Repository:** https://github.com/nibirdongeui-commits/Jaben (release `v1.0`)

## Project team
| Role | Student name | Student ID | Responsibility in Jaben |
|---|---|---|---|
| Product Owner / Lead Architect | NIBIR MD FARDIN ISLAM | 20244161 | Project plan, stakeholder interview, SRS and SDD, architecture, database, change request CR-01, merges, release |
| Developer (backend and engine) | ISLAM MD RAKIBUL | 20244203 | Domain analysis, engine design, C fare calculator and C++ driver matcher with unit tests, all PHP APIs |
| Developer (frontend, UI/UX) | SHAKIB MD SAJJAD | 20244094 | Survey, personas, user stories, use cases, wireframes, passenger and driver pages, user manual |
| QA Lead | RAHMAN Md NAFEZUR | 20244141| Minutes, SRS/SDD assembly, traceability, test plan and cases, admin portal, CI, API tests, test report |

We had no separate ScrumMaster. Nibir did the coordination part of that role (daily check-in, merge order, unblocking); see section 2.3.

---

## 1. Executive Summary & Business Vision (Chapter 1)

### 1.1 System vision
In Dhaka, people book rides several times a week, and our interview and survey showed two main complaints: waiting too long for a driver, and a price that changes after booking. Jaben is a ride hailing web system that shows the full fare before booking, matches the passenger with the nearest well-rated driver within 5 km in about a second, and keeps the final fare equal to the estimate. It serves three users: passengers (book, follow, cancel, rate), drivers (go online, accept and finish trips) and an admin (watch the service, suspend users, change fare rates). The value is a fair, predictable price and a fast match, from software that a small team can run on one laptop.

### 1.2 Product type
Jaben is a **customized product**. It was commissioned for one customer, our course, and its requirements come from that customer's stakeholders (the interview in `docs/requirements/interview-01.md` and the survey of 10 classmates). It is not built to be sold to any customer on the open market, and it runs only on the setup the customer asked for (XAMPP on a demo laptop).

---

## 2. Software Process & Agile Methodology (Chapters 2 & 3)

### 2.1 Process model
We used **incremental development inside a plan-driven frame, with a prototype** (`docs/PROJECT_PLAN.md` section 2).
- **Plan-driven:** the deadline (5 days) was fixed and the requirements were stable, so we planned every day in advance and baselined documents before building: SRS v1.0 (tag `srs-v1.0`) before design, SDD v1.0 (tag `sdd-v1.0`) before most coding.
- **Incremental:** the code came in two increments. Increment 1 (Day 3): login, engine, fare estimate, booking, admin. Increment 2 (Day 4): driver side, full trip, rating, CR-01. Each increment was merged, integrated and tested before the next.
- **Prototype:** code that existed before Day 1 was tagged `v0.1-prototype`. It proved the engine idea and was reworked through the normal process instead of thrown away.

We chose this because a pure waterfall leaves testing to the end (too risky in 5 days), and a fully agile process needs a customer available for each sprint, which we did not have.

### 2.2 Agile practices
- **User stories:** 14 stories (US-01 to US-14) with Given/When/Then acceptance criteria were the basis of the SRS (`docs/requirements/user-stories.md`).
- **Frequent releases:** each phase ended with a tag: `v0.1-prototype`, `srs-v1.0`, `sdd-v1.0`, `srs-v1.1`, `sdd-v1.1` and finally `v1.0`. `develop` received small merges several times a day.
- **Test-first (partly, XP):** the engine tests were derived from the requirements' boundary values (surge 0.99 / 1.0 / 5.0 / 5.01, the 5 km radius edge), and every new engine feature came with its tests in the same pull request (fare breakdown: F11 to F13, including one for a `-0.00` bug found during that work; rating limit: M17). We did not do strict TDD for the PHP code.
- **Peer review instead of pair programming:** we worked from different places, so instead of pair programming every pull request was read and approved by another member.
- **Continuous integration:** GitHub Actions builds the engine, runs the unit tests and checks every PHP file on each pull request.

### 2.3 Team organization
- **Backlog:** GitHub Issues. Eight parent issues (one per area: planning, requirements, design, backend, engine, frontend, admin/testing, docs/release), each with sub-issues that have an assignee and a label. A pull request closes its sub-issue with `Closes #N`, so progress shows on the parent issue.
- **Product Owner (Nibir):** kept the backlog, decided priorities (MoSCoW in the SRS), approved the change request CR-01, merged every pull request in a fixed order.
- **Daily coordination:** a short daily check-in in the group chat (done, next, blockers), agreed at the kickoff (`docs/meetings/2026-12-01-kickoff.md`).
- **Reviews of documents:** the SRS was reviewed in pull request #20 with `docs/requirements/review-checklist.md` (changes requested, fixed, approved) before tag `srs-v1.0`; the design was reviewed asynchronously in pull requests #26, #27, #28 and #30 (`docs/meetings/2026-12-04-design-review.md`) before tag `sdd-v1.0`.
- **Who reviewed whom:** each PR had a named reviewer from another area, for example Nibir reviewed Rakib's engine and driver API, Rakib reviewed Shakib's UI, Shakib reviewed Nafez's admin code, Nafez reviewed Nibir's documents.

---

## 3. Requirements Engineering (Chapter 4)

### 3.1 User requirements
Elicitation: one stakeholder interview (a proxy interview with a regular ride hailing user), a survey with 10 responses, two personas (Tania the student passenger, Karim the part-time driver) and Rakib's domain analysis of ride hailing fares and matching. The user stories (full list and acceptance criteria in SRS section 3.4):

| ID | User story | Priority |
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

### 3.2 System requirements
The SRS (`docs/SRS.md` v1.1, IEEE 830 layout) has 37 functional and 13 non-functional requirements. Key functional requirements:

| ID | Requirement (short) | Priority |
|---|---|---|
| FR-AUTH-01 to 04 | Register as passenger or driver, hashed passwords, log in to the right page, log out | Must |
| FR-PAS-02, 03 | Fare estimate before booking, with base, distance and surge parts | Must / Should |
| FR-PAS-04 | Book a ride; best driver assigned within 60 s, or "no driver found" | Must |
| FR-PAS-06, 07, 08 | Follow status, cancel before pickup, rate 1 to 5 | Must / Should |
| FR-DRI-01, 03, 04 | Driver online/offline, sees ride details, moves the trip forward in order only | Must |
| FR-FARE-01 | Fare = (base + per-km × km + per-min × min) × surge, rounded to 2 decimals | Must |
| FR-FARE-06 | Final fare equals the estimate shown at booking | Should |
| FR-SURGE-01 | Surge between 1.0 and 5.0, other values rejected | Must |
| FR-MATCH-03, 04 | Only drivers within 5 km; score = distance × (1 + (5 − rating) / 10), lowest wins | Must |
| FR-ADM-01, 02 | Dashboard totals; suspend and reactivate users | Must / Should |
| FR-ADM-04, 05 | Admin saves new fare rates, with range checks (CR-01) | Should / Must |

Non-functional requirements, grouped as the course asks:

| Group | Requirements |
|---|---|
| **Efficiency** | NFR-PERF-01: fare estimate API under 1 s on the demo laptop (measured 17 ms average). Matcher with 1,000 drivers under 500 ms (measured under 4 ms through PHP). |
| **Security** | NFR-SEC-01 bcrypt password hashes; NFR-SEC-02 no user input reaches a shell when the engine runs; NFR-SEC-03 prepared SQL statements only; NFR-SEC-04 driver and admin APIs answer 403 to other roles. |
| **Dependability** | NFR-REL-01 same input gives the same fare and match; NFR-REL-02 all engine tests pass before an engine change is merged (enforced by CI). Bad driver data is skipped, not a crash (FR-MATCH-08). |
| **Maintainability** | NFR-MAIN-01 fare and matching logic separate from the command-line wrappers so they can be unit tested; NFR-PORT-01, 02 runs on Windows and Linux, engine builds with one command. |
| **Usability** | NFR-USE-01 book in 4 clicks or fewer (it takes 3); NFR-USE-02 prices in taka with the ৳ sign. |

**Change management:** on Day 4 the stakeholder asked that the admin can change fare rates. We handled it as change request **CR-01** (`docs/change-requests/CR-01-fare-rules.md`, issue #48): impact analysis, approval, SRS and SDD v1.1 with a change log, then code (PR #43) and tests TC-CR01-01 to 05.

---

## 4. System Modeling (Chapter 5)

### 4.1 Context and interaction
**System boundary:** Jaben is the web pages, the PHP API, the database and the engine. Outside it are three actors (passenger, driver, admin) using a browser, and one external system, the map tile server (OpenStreetMap/CARTO), which only draws the map. Payments and real GPS are outside the boundary (SRS 3.5). Use cases: `docs/design/use-cases.md`; booking activity diagram: `docs/design/activity-booking.md`; trip state machine: `docs/design/state-trip.md`.

**Sequence diagram, primary use case "Book a ride"** (`docs/design/sequence-book-ride.md`):

```mermaid
sequenceDiagram
    actor P as Passenger
    participant UI as Booking page
    participant API as PHP API
    participant DB as MySQL
    participant F as fare_calculator (C)
    participant M as driver_matcher (C++)

    P->>UI: Click pickup and drop-off on map
    UI->>API: POST estimate_fare.php (coordinates)
    API->>DB: SELECT newest fare_rules row
    DB-->>API: base, per_km, per_min, surge
    API->>API: distance (Haversine), duration
    API->>F: run with 6 arguments (no shell)
    F-->>API: {"estimated_fare": 167.70, breakdown}
    API-->>UI: 200 fare + breakdown
    UI-->>P: Show ৳ 167.70 and breakdown

    P->>UI: Click Book
    UI->>API: POST book_ride.php
    API->>F: re-calculate fare
    F-->>API: fare
    API->>DB: INSERT ride (REQUESTED)
    API->>DB: SELECT online drivers not on a ride
    DB-->>API: driver rows
    API->>API: write drivers to temp CSV
    API->>M: run with pickup lat, lng, CSV path
    alt driver found
        M-->>API: {"matched_driver_id": 1, "distance_km": 0.73, "eta_min": 3}
        API->>DB: UPDATE ride SET driver_id = 1, status = MATCHED
        API-->>UI: 201 ride + driver details
        UI-->>P: Show driver name, plate, rating, ETA
    else no driver within 5 km
        M-->>API: {"matched_driver_id": null}
        API->>DB: UPDATE ride SET status = CANCELLED
        API-->>UI: 200 "No driver found"
        UI-->>P: Show "No driver found, try again"
    end
```

### 4.2 Structural model
Core classes, attributes and relationships (`docs/design/class-diagram.md`; the stored form is the ERD in `docs/design/erd.md`):

```mermaid
classDiagram
    class User {
        <<abstract>>
        +int userId
        +string fullName
        +string email
        +string phone
        -string passwordHash
        +Role role
        +Status status
        +register()
        +login(email, password) bool
        +logout()
    }
    class Passenger {
        +estimateFare(pickup, dropoff) FareEstimate
        +bookRide(pickup, dropoff) Ride
        +cancelRide(rideId)
        +rateDriver(rideId, score, comment) Rating
    }
    class Driver {
        +int driverId
        +string licenseNo
        +string vehicleModel
        +string plateNumber
        +bool isOnline
        +float currentLat
        +float currentLng
        +float ratingAvg
        +toggleOnline(bool)
        +updateLocation(lat, lng)
        +currentRide() Ride
        +updateRideStatus(rideId, status)
    }
    class Admin {
        +dashboardStats() Stats
        +setUserStatus(userId, status)
    }
    class Ride {
        +int rideId
        +Location pickup
        +Location dropoff
        +float distanceKm
        +int durationMin
        +float estimatedFare
        +float finalFare
        +RideStatus status
        +datetime requestedAt
        +datetime completedAt
        +canCancel() bool
        +advanceTo(RideStatus) bool
    }
    class FareRule {
        +float baseFare
        +float perKmRate
        +float perMinRate
        +float surgeMultiplier
        +current() FareRule
    }
    class Rating {
        +int score
        +string comment
    }
    class FareCalculator {
        <<C program>>
        +calculate(distance, duration, rule) FareEstimate
    }
    class DriverMatcher {
        <<C++ program>>
        +findBest(pickup, drivers) Match
    }
    class RideStatus {
        <<enumeration>>
        REQUESTED
        MATCHED
        DRIVER_ARRIVED
        IN_PROGRESS
        COMPLETED
        CANCELLED
    }

    User <|-- Passenger
    User <|-- Driver
    User <|-- Admin
    Passenger "1" --> "0..*" Ride : books
    Driver "1" --> "0..*" Ride : drives
    Ride "1" --> "0..1" Rating : has
    Ride --> RideStatus
    Ride ..> FareRule : priced with
    Passenger ..> FareCalculator : uses (via API)
    Passenger ..> DriverMatcher : uses (via API)
```

---

## 5. Architectural Design (Chapter 6)

### 5.1 Architectural views (4+1)
Full description and diagrams: `docs/design/architecture.md`.

| View | Jaben |
|---|---|
| **Logical** (key abstractions) | User with three roles (Passenger, Driver, Admin), Ride with its status (REQUESTED → MATCHED → DRIVER_ARRIVED → IN_PROGRESS → COMPLETED, or CANCELLED), FareRule, Rating; and two engine components, FareCalculator and DriverMatcher. |
| **Process** (runtime) | Each browser request runs one PHP script from start to end. For a fare or a match the script starts the engine program as a short child process, passes numbers (and a CSV file of drivers), reads one line of JSON and continues. The engine never touches the database. Passenger and driver pages ask for the trip status every 3 seconds (polling). The PHP session keeps who is logged in. |
| **Development** (modules) | `public/` (pages per role + shared `assets/`), `api/` (one folder per role + `config/` with shared helpers), `engine/` (C/C++ source, tests, build scripts), `database/schema.sql`, `tests/` (Postman, integration), `docs/`. One owner per module (see the components table in architecture.md). |
| **Physical** (hardware) | One demo laptop: browser, Apache + PHP 8, MySQL and the engine binaries, all on `localhost` through XAMPP. Free web hosting was rejected because it cannot run our C/C++ programs. |
| **+1 Scenarios** | "Book a ride" and "Complete a trip" were walked through all four views in the design review. |

### 5.2 Architectural patterns
| Pattern | Where | Why it fits our NFRs |
|---|---|---|
| **Layered (3-tier)** | Pages → PHP API → MySQL | Each layer changes alone; the pages never contain SQL (maintainability, NFR-SEC-03 in one place). |
| **Client-server** | Browser ↔ PHP API | Three kinds of client share one server and one database; a future Android app can use the same API. |
| **Pipe and filter** | PHP → engine → PHP | The engine takes text in and gives JSON out, so it can be unit tested alone (NFR-MAIN-01), replaced, and is fast because it is compiled (NFR-PERF). |
| **Repository** (light) | MySQL as the shared store | All roles read and write the same `rides` table; the trip state is in one place. |

We did not use full MVC on the server, because each endpoint is small; the browser pages play the view role and the API scripts the controller role.

---

## 6. Design, Implementation & Reuse (Chapter 7)

### 6.1 Object-oriented design
PHP is written as plain scripts, so each class maps to a table plus the endpoints that act on it:

| Class | Table | Code |
|---|---|---|
| User | `users` | `api/auth/*.php`, `api/config/auth_guard.php` |
| Passenger | `users` (role = passenger) | `api/passenger/*.php` |
| Driver | `users` + `drivers` | `api/driver/*.php` |
| Admin | `users` (role = admin) | `api/admin/*.php` |
| Ride | `rides` | `book_ride.php`, `ride_status.php`, `cancel_ride.php`, `api/driver/update_status.php` |
| FareRule | `fare_rules` | `api/config/fare.php`, `api/admin/fare_rules.php` |
| Rating | `ratings` | `api/passenger/rate_driver.php` |
| FareCalculator | none | `engine/src/fare.c` (`calculate_fare`, `calculate_fare_parts`) |
| DriverMatcher | none | `engine/src/matcher.cpp` (`Driver` struct, `haversine_km`, `match_score`) |

- **Inheritance** became one `users` table with a `role` column (single-table inheritance).
- **Encapsulation:** only `login.php` reads the password hash.
- **The Ride's state rules** (`canCancel`, `advanceTo`) became one shared file, `api/config/ride_rules.php`, which every endpoint uses, so a status change is checked the same way everywhere.

### 6.2 Reuse and open source
| Component | Use |
|---|---|
| Bootstrap 5.3 | Page layout and forms |
| Leaflet 1.9 | Maps on the passenger and driver pages |
| OpenStreetMap data with CARTO Voyager tiles | Map pictures |
| Chart.js 4 | Admin chart |
| Haversine formula | Distance in the matcher |
| PHP manual examples | PDO connection, `password_hash`, sessions |
| IEEE 830 / 1016 / 829 | Headings of SRS, SDD, test plan |
| XAMPP, GCC/MinGW, Postman/newman, GitHub Actions | Tools (not shipped) |

### 6.3 License management
The full audit is in `docs/THIRD_PARTY.md`. Bootstrap and Chart.js are **MIT** and Leaflet is **BSD-2-Clause**: both only ask that the copyright notice is kept, which it is in the files we load. OpenStreetMap data is **ODbL** and CARTO requires credit: both maps show "© OpenStreetMap contributors © CARTO". PHP manual examples are **CC BY 3.0**: credited in source comments. GCC is GPL, but the runtime exception means programs we compile are not affected. We copied **no GPL code**, so the team can choose any license for its own code. Rule: any borrowed code gets a THIRD_PARTY row in the same pull request.

### 6.4 Configuration management
- **Tool:** Git with GitHub. `main` holds releases only; `develop` is the integration branch; every task gets its own branch from `develop`: `feature/<name>-<task>`, `docs/<name>-<doc>`, `fix/<short>` (`CONTRIBUTING.md`).
- **Commits:** Conventional Commits with the issue number, for example `feat(api): add cancel ride endpoint (#45)`. Each member committed from their own account.
- **Pull requests:** template with What / Why / How tested; one named reviewer; Nibir merged with a merge commit so the history shows each PR.
- **Concurrent changes:** a fixed merge order each day (helpers first, then features that use them, docs last), small PRs, and a code freeze on Friday 9 PM. Two PRs that both needed `ride_rules.php` carried identical copies, so they merged without a conflict.
- **Problems we fixed:** PR #18 was merged into `main` by mistake; we brought it into `develop` with sync PR #19 and made `develop` the default branch. A few direct pushes to `develop` early on skipped review; after that the rule "everything through a PR" was enforced.
- **Baselines:** tags `v0.1-prototype`, `srs-v1.0`, `sdd-v1.0`, `srs-v1.1`, `sdd-v1.1`, `v1.0`.

---

## 7. Software Testing & Validation (Chapter 8)

### 7.1 Development testing
| Level | What | Automated? | Result |
|---|---|---|---|
| Unit | 31 engine tests in `engine/tests/test_engine.cpp`, written from equivalence partitions and boundary values | Yes (`build.bat` / `build.sh`, and CI) | 31 / 31 pass |
| Interface | 9 command-line checks of the engine's JSON contract | Manual | 9 / 9 pass |
| Integration | `tests/integration/engine_timing.php`: PHP calls the engine 20 times; fare 1.3 ms, matcher with 1,000 drivers 3.3 ms; `1; dir` refused | Yes | 5 / 5 pass |
| API / system | Postman collection: 53 requests, 77 assertions, full ride, every error code, CR-01 | Yes (newman) | 77 / 77 pass |
| System (UI) | 18 browser checks with a passenger and a driver window side by side | Manual | see `docs/TEST_REPORT.md` |

We used an **automated test framework for the engine** (our own C++ test program, run by CI) and wrote engine tests together with each engine change (partly test-first). We did not use strict TDD for the PHP API; its Postman tests were written alongside the endpoints. Every requirement is traced to at least one passing test in `docs/TRACEABILITY.md` v1.2. Details: `docs/ENGINE_TEST_REPORT.md` (Rakib), `docs/TEST_REPORT.md` (Nafez), plan and cases in `docs/TEST_PLAN.md` and `docs/TEST_CASES.md`.

### 7.2 Quality management
- **Code review:** peer checks on every pull request rather than formal inspections. The reviewer is from another area and must leave a real comment before approving; most PRs have an approving review on GitHub.
- **Continuous integration:** `.github/workflows/ci.yml` builds the engine, runs all unit tests and runs `php -l` on every PHP file for each pull request and each push to `develop` and `main`. We merged only when CI was green.
- **Integration checks after merges:** `docs/INTEGRATION_CHECKLIST.md` lists what to try in the browser after each day's merges.
- **Bugs found and fixed:** a blank line before `<?php` in `auth_guard.php` (PR #37); `-0.00` in the fare breakdown and an unlimited rating (PR #38); a Windows-only engine failure, "Engine did not return valid JSON", found in the integration run on Day 4 and fixed on Day 5; a missing map key on the driver page (PR #55).

---

## 8. Software Evolution & Maintenance (Chapter 9)

### 8.1 Refactoring strategy
We changed code structure only when tests already covered the behaviour, and ran the tests before and after:
- **Fare breakdown:** `calculate_fare()` was split so that `calculate_fare_parts()` returns base, distance, time and surge parts, and `calculate_fare()` uses it. Tests F1 to F10 (old behaviour) still pass, and F11 to F13 prove the parts add up to the same total.
- **Shared PHP helpers:** when the prototype's API was reworked (PR #37), login checks, JSON answers, the engine runner and fare quoting were put in `api/config/` (`auth_guard.php`, `response.php`, `engine.php`, `fare.php`) instead of being repeated in each endpoint; on Day 4 the trip rules followed (`ride_rules.php`). Endpoints became shorter and every one checks roles and statuses the same way.
- **Engine runner:** `run_engine()` changed from `exec()` with a quoted command line to `proc_open()` with an argument list. Its inputs and outputs are the same (the integration test proves it), but it no longer uses a shell at all, which fixed the Windows bug and makes NFR-SEC-02 stronger.
- **Prototype to product:** the `v0.1-prototype` engine and login were kept and reworked to the SRS IDs and the SDD contract instead of being rewritten.

### 8.2 Future handoff plan
What a new team needs to deploy, maintain and grow Jaben over the next three years:

| File | Why |
|---|---|
| `README.md` | Setup on XAMPP in 5 steps |
| `database/schema.sql` | All tables, keys and demo data |
| `engine/build.bat`, `engine/build.sh`, `engine/README.md` | Build and test the engine with one command |
| `.github/workflows/ci.yml` | The automatic checks every change must pass |
| `docs/SRS.md`, `docs/SDD.md`, `docs/design/` | What the system must do and how it is built |
| `docs/design/api-spec.md` | Every endpoint, request and answer |
| `docs/TEST_PLAN.md`, `docs/TEST_CASES.md`, `tests/postman/` | Re-run the regression tests after a change |
| `docs/TRACEABILITY.md` | Which tests to run when a requirement changes |
| `docs/USER_MANUAL.md` | How each user works with the system |
| `CONTRIBUTING.md`, `docs/change-requests/` | How to branch, review, and handle a change request |
| `docs/THIRD_PARTY.md` | Licenses to keep when libraries are updated |

To scale: move to a server that can run the engine (a small VPS with Apache, PHP and MySQL), add HTTPS and keep the database password outside the code, use road distance from a routing service, replace 3-second polling with push updates (WebSockets), and build the planned Android app on the same REST API.

---

## Appendix: Tools used
| Need | Tool |
|---|---|
| Project management | GitHub Issues with sub-issues and labels |
| Modelling | Mermaid diagrams in Markdown (rendered by GitHub) |
| Version control | Git, GitHub (branches, pull requests, reviews, tags, releases) |
| IDE | Visual Studio Code |
| Testing | Own C++ unit test program, Postman and newman, PHP integration script |
| CI | GitHub Actions |
| Runtime | XAMPP (Apache, PHP 8, MySQL), GCC / MinGW-w64 |
| Survey | Google Forms |
