
# Software Design Document (SDD): Jaben

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-01 | Team | Early prototype design (tag v0.1-prototype) |
| 1.0 | 2026-12-04 | Nafez | Design baseline assembled from docs/design/ |
| 1.1 | 2026-12-04 | Nibir | CR-01 fare_rules endpoint; Day 4 API changes (ride_status without ride_id, current_ride returns driver + ride, update_status returns final_fare) |

Layout based on IEEE 1016. This document is the entry point to the design; each section
summarises one design file and links to it. Requirements: docs/SRS.md v1.1.
Traceability: docs/TRACEABILITY.md. Design review: docs/meetings/2026-12-04-design-review.md.

## Contents

1. Introduction
2. Architecture and the four views
3. Data design (ERD)
4. Interface design (API)
5. Object design (class diagram)
6. Dynamic behaviour (sequence, state and activity diagrams)
7. Engine design
8. User interface design
9. Test design
10. Design decisions and changes from the prototype

## 1. Introduction

**Purpose:** describe how Jaben v1.0 is built so the team can implement and test it on Days 3 and 4.

**Scope:** web front-end, PHP REST API, MySQL database, C/C++ engine.

**Contributors:** Nibir (architecture, data, API, class, sequence), Rakib (engine),
Shakib (use cases, activity, UI), Nafez (state diagram, test design, assembly).

## 2. Architecture and the four views

Three-tier client-server system (browser → PHP 8 API → MySQL 8) with a C fare calculator and
a C++ driver matcher run by the API as command-line programs.

- Logical view: classes User, Passenger, Driver, Admin, Ride, FareRule, Rating.
- Process view: one PHP script per request; the engine runs as a short process; pages poll every 3 s.
- Development view: `public/`, `api/`, `engine/`, `database/`, `docs/`; one branch per task.
- Physical view: everything on one laptop with XAMPP for the demo.
- Patterns: layered, client-server, REST + JSON, pipe and filter (engine).

Details: [design/architecture.md](design/architecture.md)

## 3. Data design

Five tables: `users`, `drivers`, `rides`, `ratings`, `fare_rules`, in 3rd normal form. Ride status
is an ENUM of the six trip states. Implemented in `database/schema.sql` with seed data.

Details: [design/erd.md](design/erd.md)

## 4. Interface design

14 REST endpoints under `api/` (auth, passenger, driver, admin), JSON envelope
`{success, message, data}`, session login, role check on every protected endpoint, HTTP codes
400/401/403/404/409/500.

Details: [design/api-spec.md](design/api-spec.md)

## 5. Object design

User is the parent of Passenger, Driver and Admin (stored as one table with a role column).
Ride holds the status rules (`canCancel`, `advanceTo`). A class-to-code table maps every class to
its table and PHP files.

Details: [design/class-diagram.md](design/class-diagram.md)

## 6. Dynamic behaviour

| Diagram | Shows | File |
|---|---|---|
| Sequence: book a ride | Fare estimate, booking, matching, "no driver" path | [design/sequence-book-ride.md](design/sequence-book-ride.md) |
| Sequence: driver advances trip | Arrived → Start → Complete, polling | [design/sequence-book-ride.md](design/sequence-book-ride.md) |
| State: trip | Six states and the only allowed changes | [design/state-trip.md](design/state-trip.md) |
| Activity: booking | Passenger's booking flow with decisions | [design/activity-booking.md](design/activity-booking.md) |
| Use cases | Actors, 13 use cases, Book ride and Complete trip descriptions | [design/use-cases.md](design/use-cases.md) |

## 7. Engine design

Fare = (base + per_km × km + per_min × min) × surge, with a breakdown in the output. Matcher uses
Haversine distance, a 5 km radius, score = distance × (1 + (5 − rating) / 10), deterministic ties,
ETA at 20 km/h. Exact command-line contract, pseudocode and test design included.

Details: [design/engine-design.md](design/engine-design.md)

## 8. User interface design

Wireframes for login, register, booking, trip status, driver dashboard and admin dashboard;
one style guide (Bootstrap 5, Leaflet, colours, buttons, ৳ format). Booking takes 3 clicks.

Details: [design/wireframes.md](design/wireframes.md), [design/admin-wireframe.md](design/admin-wireframe.md),
[design/ui-style-guide.md](design/ui-style-guide.md)

## 9. Test design

V-model: unit tests (engine), CI on every PR (GitHub Actions), API tests (Postman), end-to-end and
acceptance tests. 48 test cases, each linked to a requirement.

Details: [TEST_PLAN.md](TEST_PLAN.md), [TEST_CASES.md](TEST_CASES.md)

## 10. Design decisions and changes from the prototype

| # | Decision | Reason | Affects |
|---|---|---|---|
| D1 | Keep a 3-tier design with a separate C/C++ engine | Speed, unit-testable logic, course requirement | All |
| D2 | One `users` table with a role column | Same login for all roles | erd, auth API |
| D3 | Pages poll every 3 s instead of push | Simple on XAMPP | Process view |
| D4 | Fare output adds a breakdown | FR-FARE-05 (prototype printed only the total) | Engine, estimate_fare |
| D5 | Rating clamp 1..5 instead of 0..5 | FR-MATCH-04 | matcher.cpp |
| D6 | Server re-calculates the fare when booking | Never trust a fare sent by the browser | book_ride |
| D7 | "No driver" stores the ride as CANCELLED | Keeps a record (FR-ADM-03) and frees the passenger | State diagram |
| D8 | Map tiles from CARTO Voyager (OpenStreetMap data) | Cleaner map look; attribution required, THIRD_PARTY.md update to be confirmed | booking page |
| D9 | GitHub Actions CI builds the engine and checks PHP on every PR | Catch mistakes before merge (course CI/CD requirement) | .github/workflows/ci.yml |

The old prototype SDD (v0.1) is kept in git history at tag `v0.1-prototype`.
