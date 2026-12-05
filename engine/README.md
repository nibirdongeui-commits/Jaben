# Jaben? Native Compute Engine

Two small command-line programs that PHP calls for the compute-heavy work:

| Program | Language | Requirement | What it does |
| :--- | :--- | :--- | :--- |
| `bin/fare_calculator.exe` | C | FR-FARE-01 to 05 | Calculates the estimated fare |
| `bin/driver_matcher.exe` | C++ | FR-MATCH-01 to 08 | Picks the best online driver within 5 km |

Both print **one line of JSON** to stdout, as specified in `docs/SDD.md` section 4.

---

## Folder layout

```text
engine/
├── src/
│   ├── fare.h / fare.c          # fare formula (testable, no main)
│   ├── fare_calculator.c        # command-line wrapper for PHP
│   ├── matcher.hpp / matcher.cpp# Haversine distance + matching rule (testable)
│   └── driver_matcher.cpp       # command-line wrapper for PHP
├── tests/
│   ├── test_engine.cpp          # 31 unit tests (see docs/ENGINE_TEST_REPORT.md)
│   └── sample_drivers.csv       # sample input for driver_matcher
├── bin/                         # compiled .exe files used by PHP
├── build.bat                    # Windows: build + run tests
└── build.sh                     # Linux/macOS: build + run tests
```

---

## Build and test

**Windows (XAMPP machine):** install MinGW-w64 (for example from <https://winlibs.com>) and add its `bin` folder to PATH, then double-click `engine\build.bat`.
It compiles both programs into `engine\bin\`, runs all unit tests, and shows two sample runs. `-static` is used so the `.exe` files run without extra DLLs.

**Linux / macOS:** `sh engine/build.sh`

Expected test result: `31 passed, 0 failed`.

---

## 1. Fare calculator (C)

```text
fare_calculator <distance_km> <duration_min> <base_fare> <per_km> <per_min> <surge>
```

**Formula:** `fare = (base_fare + per_km × distance_km + per_min × duration_min) × surge`, rounded to 2 decimals.

| Input | Valid range |
| :--- | :--- |
| distance, duration, base fare, per-km, per-min | numbers ≥ 0 |
| surge | 1.0 to 5.0 |

```text
> fare_calculator 5 15 50 22 3.5 1.0
{"estimated_fare": 212.50}

> fare_calculator -1 15 50 22 3.5 1.0
{"error": "Distance, duration and rates cannot be negative"}      (exit code 1)
```

The rates come from the `fare_rules` table (defaults: 50.00 base, 22.00 per km, 3.50 per minute, surge 1.00).

---

## 2. Driver matcher (C++)

```text
driver_matcher <pickup_lat> <pickup_lng> <drivers_csv_path>
```

CSV: one **online** driver per line, `driver_id,current_lat,current_lng,rating_avg` (a header line is allowed).

**Matching rule:**
1. Measure each driver's distance to the pickup with the Haversine formula.
2. Ignore drivers farther than **5 km**.
3. Score = `distance_km × (1 + (5 − rating) / 10)`. Lowest score wins.
   A 5.0-rated driver counts at their real distance; a 4.0-rated driver counts as 10% farther. Distance matters most, rating breaks close calls.
4. On an exact tie, the closer driver, then the lower `driver_id`, wins, so the answer is always the same.
5. ETA assumes 20 km/h city traffic, at least 1 minute.

```text
> driver_matcher 23.7800 90.4000 tests/sample_drivers.csv
{"matched_driver_id": 1, "distance_km": 0.73, "eta_min": 3}

> driver_matcher 23.7000 90.3000 tests/sample_drivers.csv
{"matched_driver_id": null}
```

---

## Calling from PHP

Every argument goes through `escapeshellarg()` (NFR-02). If the program prints `{"error": ...}`, treat it as a failed request.

```php
$bin  = __DIR__ . '/../../engine/bin/fare_calculator.exe';
$args = [$distanceKm, $durationMin, $rule['base_fare'], $rule['per_km_rate'],
         $rule['per_min_rate'], $rule['surge_multiplier']];
$cmd  = escapeshellarg($bin) . ' ' . implode(' ', array_map('escapeshellarg', $args));
$result = json_decode(shell_exec($cmd), true);   // ['estimated_fare' => 212.5]
```

For the matcher, write the online drivers (`SELECT driver_id, current_lat, current_lng, rating_avg FROM drivers WHERE is_online = 1`) to a temporary CSV file, pass its path, then delete the file.
