# Jaben Test Report: Release v1.0

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Nafez | Regression run on the release candidate (develop after the Day 5 fixes) |

Layout based on IEEE 829 (test summary report). Plan: `docs/TEST_PLAN.md`. Cases: `docs/TEST_CASES.md`.
Engine details: `docs/ENGINE_TEST_REPORT.md`. Requirement links: `docs/TRACEABILITY.md`.

## 1. Summary

| Level | Tool | Tests | Passed | Failed |
|---|---|---|---|---|
| Unit (engine) | `engine/build.sh` / `build.bat` (C/C++ test program) | 31 | 31 | 0 |
| Command line (engine contract) | manual, see ENGINE_TEST_REPORT section 4 | 9 | 9 | 0 |
| Integration (PHP → engine) | `tests/integration/engine_timing.php` | 5 | 5 | 0 |
| API (end to end over HTTP) | Postman / newman, `tests/postman/jaben.postman_collection.json` | 53 requests, 77 assertions | 77 | 0 |
| System (browser, manual) | section 4 of this report | 18 | ____ | ____ |
| CI | GitHub Actions: engine build + tests, `php -l` on every PHP file | every PR | green | 0 |

**Verdict:** ____ (write "Ready for release v1.0" when section 4 has no open Fail)

## 2. What was tested
- **Release candidate:** `develop` after these merges: #55 (driver map key) and the Day 5 engine fix PR (`fix/windows-engine`).
- **Database:** fresh `jaben_db` from `database/schema.sql` before each run (seed users: admin, Arif, Nadia, Karim and the other drivers).
- **Requirements covered:** every Must requirement in SRS v1.1 has at least one passing test (see `docs/TRACEABILITY.md`).
- **Not tested:** things out of scope in SRS section 3.5 (payments, mobile app, real GPS, public server). Load beyond one laptop.

## 3. Automated results

### 3.1 Environments
| Run | Machine | PHP | Database | Who |
|---|---|---|---|---|
| A | Linux test machine (same steps as CI) | 8.3 | MariaDB 10.11 | prepared before the release, 2026-12-05 |
| B | Nafez's Windows PC, XAMPP | ____ | MySQL/MariaDB from XAMPP | Nafez, 2026-12-05 |

### 3.2 Engine
| Check | Run A | Run B |
|---|---|---|
| `build` prints `31 passed, 0 failed` | Pass | ____ |
| `php tests/integration/engine_timing.php` prints `All checks passed` | Pass (fare 1.3 ms, matcher with 1,000 drivers 3.3 ms) | ____ |

### 3.3 API regression (Postman)
| Folder | Test cases | Requests | Run A | Run B |
|---|---|---|---|---|
| Day 3 | TC-AUTH-01 to 05, TC-FARE-01, TC-SEC-01, TC-SEC-02, TC-ADM-01 to 04 | 12 | 12 / 12 pass | ____ |
| Day 4 | TC-DRV-01 to 09, TC-PAS-01 to 11, TC-SEC-03, TC-ADM-05, TC-CR01-01 to 05 (plus login/logout steps) | 41 | 41 / 41 pass | ____ |
| **Total** | | **53** | **77 assertions, 0 failed, average response 17 ms** | ____ |

What the API tests prove, in plain words:
- Wrong password → 401; no login → 401; a passenger calling admin or driver APIs → 403 (NFR-SEC-04).
- Bad coordinates are refused with 400 and never reach the engine (NFR-SEC-02).
- A full ride works: driver online → passenger books → MATCHED → DRIVER_ARRIVED → IN_PROGRESS → COMPLETED; the final fare equals the estimate (FR-FARE-06).
- Illegal moves are refused with 409: skipping to COMPLETED, a second booking, going offline during a ride, rating twice, cancelling twice.
- CR-01: surge 6 is refused, surge 1.5 raises the next estimate, rates are put back.

## 4. System test in the browser (manual)
Two browser windows: a normal one for the passenger, a private one for the driver. Fresh database.

| # | Test case | Steps | Expected | Result (Pass/Fail) | Tester / time |
|---|---|---|---|---|---|
| S1 | TC-05 | Login page, `arif@jaben.com` / `wrong` | Red error message, still logged out | | |
| S2 | TC-01 | `register.html`, new passenger, then log in | Account made, booking page opens | | |
| S3 | TC-04 | `arif@jaben.com` / `password` | Booking page opens | | |
| S4 | TC-09, TC-10 | Click pickup and drop-off on the map | Fare and breakdown appear in ৳ | | |
| S5 | TC-DRV-01 | Driver window, `karim@jaben.com` / `password`, switch Online | Switch on, "Online" | | |
| S6 | TC-DRV-02 | Driver clicks the map near Farmgate | Marker moves, "Location updated" | | |
| S7 | TC-11, TC-12, TC-14 | Passenger picks pickup near Farmgate, Book | Driver card with name, plate, rating, ETA | | |
| S8 | TC-DRV-04 | Look at the driver window | "New ride!" with Arif's name within 3 s | | |
| S9 | TC-DRV-07 to 09 | Driver: Arrived, Start trip, Complete trip | Passenger panel follows each step | | |
| S10 | FR-FARE-06 | Compare final fare with the estimate | Same amount | | |
| S11 | TC-PAS-07 | Passenger gives 4 stars, Submit | "Thank you! Driver rating is now ..." | | |
| S12 | TC-PAS-10 | Book again, Cancel ride | Status Cancelled, driver goes back to waiting | | |
| S13 | TC-DRV-05 | Driver switches Offline during a ride | Red message, stays online | | |
| S14 | TC-ADM-02 | `admin@jaben.com` / `password` | Cards and 7-day chart show | | |
| S15 | TC-ADM-03 | Suspend Nadia, then log in as Nadia | Login refused; reactivate her after | | |
| S16 | TC-CR01-03, 04 | Admin: surge 1.5, Save; passenger estimate again | New estimate is higher | | |
| S17 | TC-CR01-02, 05 | Surge 6, Save; then 50 / 22 / 3.5 / 1.0, Save | Red message; normal rates back | | |
| S18 | Map | Both maps show streets (not grey tiles or "API key") | Map tiles visible on passenger and driver pages | | |

## 5. Bugs found during testing (Day 3 to Day 5)

| # | Bug | Found by / when | Fixed in | Retest |
|---|---|---|---|---|
| B1 | `auth_guard.php` had a blank line before `<?php`, so JSON answers started with a newline | Code check, Dec 3 | PR #37 | Pass (Postman Day 3 folder) |
| B2 | Fare breakdown printed `-0.00` as surge part | Engine tests, Dec 3 | PR #38 | Pass (unit test F13) |
| B3 | Driver rating outside 1 to 5 was not limited (FR-MATCH-04) | Code check against SRS, Dec 3 | PR #38 | Pass (unit test M17) |
| B4 | "Engine did not return valid JSON" on Windows XAMPP (PHP 8.5) | Nibir's integration run, Dec 4 | Day 5 fix PR `fix/windows-engine` (bug issue #____) | ____ (S4, S7 on Windows) |
| B5 | Driver page map showed "API key" instead of streets (CARTO key missing in `driver.js`) | Integration run, Dec 4 | PR #55 | ____ (S18) |
| B6 | Engine unit test M5 (driver exactly on the 5 km radius) failed on a Windows MinGW build: floating-point rounding | Shakib, while reviewing #62, Dec 5 | PR #63 (1 mm tolerance on the radius check) | ____ (`build.bat` 31/31) |

Not a bug: "No driver found" when the pickup is far from every driver. Matching only looks 5 km around the pickup (FR-MATCH-03); the demo drivers are near Farmgate and Banani.

## 6. Known limits in v1.0
- Trip status uses polling every 3 seconds, so a change can take up to 3 seconds to show.
- Distance is straight-line (Haversine), not road distance, so fares are a little lower than a road route.
- The engine must be built on each Windows PC (`engine/build.bat`) before the first run.
- One machine only (XAMPP on localhost); no HTTPS.

## 7. Sign-off
| Role | Name | Date |
|---|---|---|
| QA Lead (test run) | Nafez | |
| Project lead | Nibir | |
