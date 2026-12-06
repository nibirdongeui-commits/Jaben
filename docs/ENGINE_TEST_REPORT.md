# Test Report: Native Compute Engine

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-01 | Rakib | 26 unit tests, 9 command-line checks (branch `feature/m2-native-engine`) |
| 2.0 | 2026-12-05 | Rakib | Release v1.0: 31 unit tests, PHP-to-engine integration and timing, Windows fix, requirement IDs from SRS v1.1 |

**Module:** `engine/` (fare calculator in C, driver matcher in C++)
**Requirements:** FR-FARE-01 to 05, FR-SURGE-01, FR-MATCH-01 to 08, NFR-PERF-01, NFR-SEC-02, NFR-REL-01, NFR-REL-02, NFR-PORT-02, NFR-MAIN-01
**How to run:** `engine\build.bat` (Windows) or `sh engine/build.sh` (Linux/macOS), then `php tests/integration/engine_timing.php`
**Result:** 31 unit tests passed, 0 failed. 9 command-line checks passed. 5 integration checks passed.
**CI:** GitHub Actions (`.github/workflows/ci.yml`) builds the engine and runs all unit tests on every pull request, so NFR-REL-02 is checked automatically.

---

## 1. Test approach

Test cases were chosen with **equivalence partitioning** and **boundary value analysis** (Ch 8): the inputs are split into groups that should behave the same, and we test one value inside each group plus the values right at the edges, where mistakes usually happen.

| Input | Partitions |
| :--- | :--- |
| Distance / duration | negative (invalid) · zero (boundary) · positive (normal) |
| Surge | below 1.0 (invalid) · 1.0 to 5.0 (valid) · above 5.0 (invalid) |
| Driver distance | inside 5 km · exactly on 5 km (boundary) · outside 5 km |
| Online drivers | none · one · several (rating ties and close calls) · 1,000 (load) |
| Rating | below 1 · 1 to 5 · above 5 (clamped) |
| CSV / arguments | valid · header line · malformed · missing file |

---

## 2. Unit tests — Fare calculator (FR-13)

Rates: base 50.00, per km 22.00, per minute 3.50.

| ID | Partition | Input | Expected | Result |
| :--- | :--- | :--- | :--- | :--- |
| F1 | Normal | 5 km, 15 min, surge 1.0 | 212.50 | Pass |
| F2 | Boundary: zero | 0 km, 0 min | 50.00 (base fare) | Pass |
| F3 | Valid surge | 5 km, 15 min, surge 1.5 | 318.75 | Pass |
| F4 | Boundary: max surge | surge 5.0 | Accepted (1062.50) | Pass |
| F5 | Boundary: below min surge | surge 0.99 | Rejected | Pass |
| F6 | Boundary: above max surge | surge 5.01 | Rejected | Pass |
| F7 | Invalid | distance −1 | Rejected | Pass |
| F8 | Invalid | duration −1 | Rejected | Pass |
| F9 | Invalid | not a number | Rejected | Pass |
| F10 | Rounding | 1.234 × 1.00 | 1.23 | Pass |
| F11 | Breakdown (FR-FARE-05) | 5 km, 15 min, surge 1.5 | 50.00 + 110.00 + 52.50 + surge 106.25 = 318.75 | Pass |
| F12 | Breakdown sum | 25 input combinations | Parts always add up to the total | Pass |
| F13 | Rounding sign | No surge, 0.01 to 20 km | Surge part is 0.00, never -0.00 | Pass |

## 3. Unit tests — Driver matcher (FR-14)

Pickup point: 23.7800, 90.4000 (Dhaka).

| ID | Partition | Situation | Expected | Result |
| :--- | :--- | :--- | :--- | :--- |
| M1 | Distance | Same point | 0 km | Pass |
| M2 | Distance | 1 km north | 1 km (Haversine) | Pass |
| M3 | No drivers | Empty list | No match | Pass |
| M4 | Outside radius | Only driver 6 km away | No match | Pass |
| M5 | Boundary | Driver exactly on the radius | Included | Pass |
| M6 | Boundary | Driver 1 m outside the radius | Excluded | Pass |
| M7 | Several drivers | Same rating, 1 km vs 2 km | Nearest wins | Pass |
| M8 | Close call | 1.0 km ★4.0 vs 1.05 km ★5.0 | Better rating wins | Pass |
| M9 | Distance first | 1 km ★3.0 vs 3 km ★5.0 | Nearer wins | Pass |
| M10 | Exact tie | Same distance and rating | Lower driver id | Pass |
| M11 | Bad data | Driver with impossible coordinates | Skipped | Pass |
| M12 | ETA | 0 km / 1.25 km / 5 km | 1 / 4 / 15 min | Pass |
| M13 | CSV | Header line | Skipped | Pass |
| M14 | CSV | Valid line | Read correctly | Pass |
| M15 | CSV | Text in a number, decimal id, missing column | Rejected | Pass |
| M16 | CSV | File does not exist | Error | Pass |
| M17 | Rating range (FR-MATCH-04) | Rating 0 and rating 6 | Counted as 1 and 5 | Pass |
| M18 | Load (NFR-PERF) | 1,000 online drivers | Matched in under 500 ms (measured 0.035 ms) | Pass |

## 4. Command-line (interface) checks

These check the contract in `docs/design/engine-design.md` and `docs/SDD.md` that PHP depends on.

| ID | Command | Expected output | Result |
| :--- | :--- | :--- | :--- |
| C1 | `fare_calculator 5 15 50 22 3.5 1.0` | `{"estimated_fare": 212.50, "base": 50.00, "distance_part": 110.00, "time_part": 52.50, "surge": 1.00, "surge_part": 0.00}` | Pass |
| C2 | `fare_calculator` with 5 arguments | `{"error": "Usage: ..."}`, exit 1 | Pass |
| C3 | `fare_calculator 5abc ...` | `{"error": "All arguments must be numbers"}`, exit 1 | Pass |
| C4 | `fare_calculator ... surge 0.5` | `{"error": "Surge must be between 1.0 and 5.0"}`, exit 1 | Pass |
| C5 | `driver_matcher 23.7800 90.4000 sample_drivers.csv` | `{"matched_driver_id": 1, "distance_km": 0.73, "eta_min": 3}` | Pass |
| C6 | `driver_matcher 23.7000 90.3000 sample_drivers.csv` (far away) | `{"matched_driver_id": null}`, exit 0 | Pass |
| C7 | Latitude 95 | `{"error": "Pickup coordinates are invalid"}`, exit 1 | Pass |
| C8 | Longitude `90.40x` | `{"error": "Pickup coordinates are invalid"}`, exit 1 | Pass |
| C9 | CSV path that does not exist | `{"error": "Drivers CSV file could not be opened"}`, exit 1 | Pass |

## 5. Integration: PHP calling the engine

`tests/integration/engine_timing.php` calls the engine through the same `run_engine()` function the API uses (`api/config/engine.php`). Each program runs 20 times.

| ID | Check | Expected | Linux (CI machine) | Windows XAMPP (Rakib's PC) | Result |
| :--- | :--- | :--- | :--- | :--- | :--- |
| I1 | Fare for 5 km / 15 min through PHP | 212.50 | 212.50 | 212.50 | Pass |
| I2 | Fare call time, average of 20 | under 100 ms (NFR-PERF-01) | 1.3 ms (max 1.7 ms) | 16.4 ms (max 26.0 ms) | Pass |
| I3 | Matcher with 1,000 drivers finds a driver | a driver id | driver found | driver found | Pass |
| I4 | Matcher call time with 1,000 drivers, average of 20 | under 100 ms | 3.3 ms (max 3.8 ms) | 15.8 ms (max 16.2 ms) | Pass |
| I5 | Argument `1; dir` | error, nothing run (NFR-SEC-02) | refused | refused | Pass |

On Windows each call is slower (about 16 ms) because starting a new process costs more there, but it is still far below the 100 ms limit. The whole fare estimate API call (PHP + database + engine) answered in 17 ms on average in the Postman regression run (`docs/TEST_REPORT.md`), far below the 1 second in NFR-PERF-01.

## 6. Bugs found in the engine and its PHP connection

| Bug | How it was found | Fix | Test that now covers it |
| :--- | :--- | :--- | :--- |
| Surge part printed as `-0.00` for some trips without surge | Found while adding the fare breakdown (Day 3) | Round each part, then turn -0.00 into 0.00 (PR #38) | F13 |
| A rating outside 1 to 5 was used as is, but FR-MATCH-04 limits it to 1 to 5 | Checking the code against the SRS (Day 3) | Clamp rating to 1 to 5 (PR #38) | M17 |
| "Engine did not return valid JSON" on Windows XAMPP (PHP 8.5): `exec()` with an extra pair of quotes broke on cmd.exe | Nibir's integration run on Windows (Dec 4) | `run_engine()` now starts the program with `proc_open()` and an argument array, so no shell is used at all (PR #57, Day 5) | I1 to I5 on Windows |

## 7. Conclusion

All engine requirements in scope for v1.0 are met. The engine is deterministic (same input, same output: NFR-REL-01) and fast: under 4 ms per call even with 1,000 drivers. Logic (`fare.c`, `matcher.cpp`) is separate from the command-line wrappers (NFR-MAIN-01), which is what made unit testing possible.
