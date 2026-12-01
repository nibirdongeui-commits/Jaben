# Test Report — Native Compute Engine (FR-13, FR-14)

**Module:** `engine/` (fare calculator in C, driver matcher in C++)
**Branch:** `feature/m2-native-engine`
**How to run:** `engine\build.bat` (Windows) or `sh engine/build.sh` (Linux/macOS)
**Result:** 26 unit tests passed, 0 failed. 9 command-line checks passed.

---

## 1. Test approach

Test cases were chosen with **equivalence partitioning** and **boundary value analysis** (Ch 8): the inputs are split into groups that should behave the same, and we test one value inside each group plus the values right at the edges, where mistakes usually happen.

| Input | Partitions |
| :--- | :--- |
| Distance / duration | negative (invalid) · zero (boundary) · positive (normal) |
| Surge | below 1.0 (invalid) · 1.0 to 5.0 (valid) · above 5.0 (invalid) |
| Driver distance | inside 5 km · exactly on 5 km (boundary) · outside 5 km |
| Online drivers | none · one · several (rating ties and close calls) |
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

## 4. Command-line (interface) checks

These check the contract in `docs/SDD.md` section 4 that PHP depends on.

| ID | Command | Expected output | Result |
| :--- | :--- | :--- | :--- |
| C1 | `fare_calculator 5 15 50 22 3.5 1.0` | `{"estimated_fare": 212.50}` | Pass |
| C2 | `fare_calculator` with 5 arguments | `{"error": "Usage: ..."}`, exit 1 | Pass |
| C3 | `fare_calculator 5abc ...` | `{"error": "All arguments must be numbers"}`, exit 1 | Pass |
| C4 | `fare_calculator ... surge 0.5` | `{"error": "Surge must be between 1.0 and 5.0"}`, exit 1 | Pass |
| C5 | `driver_matcher 23.7800 90.4000 sample_drivers.csv` | `{"matched_driver_id": 1, "distance_km": 0.73, "eta_min": 3}` | Pass |
| C6 | `driver_matcher 23.7000 90.3000 sample_drivers.csv` (far away) | `{"matched_driver_id": null}`, exit 0 | Pass |
| C7 | Latitude 95 | `{"error": "Pickup coordinates are invalid"}`, exit 1 | Pass |
| C8 | Longitude `90.40x` | `{"error": "Pickup coordinates are invalid"}`, exit 1 | Pass |
| C9 | CSV path that does not exist | `{"error": "Drivers CSV file could not be opened"}`, exit 1 | Pass |

## 5. Not yet tested

- **NFR-03 (under 100 ms):** to be measured on the Windows XAMPP machine once PHP calls the `.exe` files.
- **Integration with PHP:** to be tested when `estimate_fare.php` and `book_ride.php` are ready.
