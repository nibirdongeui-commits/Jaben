# Jaben v1.0 release notes

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Notes for release v1.0 |

**Release:** v1.0 (tag `v1.0` on `main`), Saturday 5 December 2026
**Earlier milestones:** `v0.1-prototype` (Dec 1), `srs-v1.0` (Dec 3), `sdd-v1.0` (Dec 4), `srs-v1.1` and `sdd-v1.1` (CR-01)

Jaben is a ride hailing web system for Dhaka: passengers book a ride and see the fare first, drivers accept and finish trips, and an admin watches the service and sets fare rates. A C fare calculator and a C++ driver matcher do the calculations.

## Features
**Passenger**
- Register and log in (passwords stored as bcrypt hashes)
- Pick pickup and drop-off on the map; fare estimate with base, distance, time and surge parts in ৳
- Book a ride: the nearest well-rated online driver within 5 km is matched in about a second
- See the driver's name, plate, rating and ETA; follow the trip (Matched → Arrived → In progress → Completed)
- Cancel before pickup; rate the driver 1 to 5 after the trip

**Driver**
- Go online or offline (not allowed during a ride)
- Set location on the map; see the assigned ride with pickup, drop-off and fare
- Arrived, Start trip, Complete trip buttons, in the right order only

**Admin**
- Dashboard: users, online drivers, active rides, revenue, 7-day chart
- Suspend and reactivate users
- CR-01: change base fare, per-km, per-minute and surge rates, with history

## Quality
- 31 engine unit tests, 53 Postman API requests (77 checks), 18 browser checks: see `docs/TEST_REPORT.md`
- GitHub Actions CI builds the engine, runs the tests and checks every PHP file on each pull request
- Every change reached `develop` through a reviewed pull request

## Fixed in this release
- Engine call failed on Windows XAMPP ("Engine did not return valid JSON"): the engine now starts without a shell (Day 5 fix PR)
- Driver page map showed "API key" instead of streets (#55)

## Known issues and limits
- Trip status refreshes every 3 seconds (polling), not instantly
- Fares use straight-line distance, not road distance
- Build the engine once on each Windows PC with `engine\build.bat` (needs MinGW-w64)
- Runs on one computer with XAMPP; no HTTPS, no online payment, no mobile app

## How to run
See `README.md` (Local setup) and `docs/USER_MANUAL.md`.

## Contributors
| Member | Main work |
|---|---|
| Nibir | Project plan, interview, SRS and SDD (v1.0, v1.1), architecture, database, CR-01, integration, final report, release |
| Rakib | Domain analysis, engine design, C/C++ engine and tests, all PHP backend APIs, engine test report |
| Shakib | Survey, personas, user stories, use cases, wireframes, style guide, passenger and driver pages, user manual |
| Nafez | Minutes, SRS and SDD assembly, traceability, test plan and cases, admin portal, CR-01 code, CI, Postman tests, test report |
