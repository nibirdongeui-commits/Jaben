# Engine Design: Fare Calculator and Driver Matcher

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Rakib | First draft for the design review |

Requirements covered: FR-FARE-01 to FR-FARE-05, FR-SURGE-01, FR-MATCH-01 to FR-MATCH-08,
NFR-PERF-01, NFR-PERF-02, NFR-SEC-02, NFR-REL-01, NFR-REL-02, NFR-PORT-02, NFR-MAIN-01
(see docs/requirements/srs-engine-nfr.md).

## 1. Purpose
The engine is two small command-line programs that the PHP API runs when it needs a calculation:

| Program | Language | Job | Called by |
|---|---|---|---|
| `fare_calculator` | C | Works out the estimated fare and its parts | `api/passenger/estimate_fare.php`, `api/passenger/book_ride.php` |
| `driver_matcher` | C++ | Picks the best online driver near the pickup | `api/passenger/book_ride.php` |

**Why separate C/C++ programs:**
- Speed: the matcher must handle 1,000 drivers in under 500 ms (NFR-PERF-02).
- Testability: the rules live in `fare.c` and `matcher.cpp`, apart from the command-line wrappers,
  so they can be unit tested without PHP (NFR-MAIN-01).
- Simple interface: PHP only needs to run a command and read one line of JSON.

**Design pattern:** *pipe and filter* / *external service*. PHP passes text in (arguments, a CSV file)
and gets text out (JSON). Neither side knows the other's internals; only the contract in section 4 is shared.

## 2. Fare calculator

### 2.1 Formula (FR-FARE-01)
```
base_part     = base_fare
distance_part = per_km_rate  × distance_km
time_part     = per_min_rate × duration_min
subtotal      = base_part + distance_part + time_part
fare          = round(subtotal × surge, 2)
surge_part    = fare − subtotal        (0.00 when surge = 1.0)
```

### 2.2 Where the rates come from (FR-FARE-02)
PHP reads the newest row of the `fare_rules` table and passes the four values as arguments.
Nothing is hard-coded in the engine. Defaults in the seed data: base 50.00, per km 22.00,
per minute 3.50, surge 1.00.

### 2.3 Worked example
5 km, 15 min, default rates, surge 1.0:
`50.00 + 22.00 × 5 + 3.50 × 15 = 50.00 + 110.00 + 52.50 = 212.50` → fare **৳ 212.50**.
Same trip with surge 1.5: `212.50 × 1.5 = 318.75`, surge part 106.25.

### 2.4 Input checks (FR-FARE-03, FR-FARE-04, FR-SURGE-01)
Checked in this order; the first failure is returned:

| Check | Error code | Message |
|---|---|---|
| Wrong number of arguments | (wrapper) | `Usage: fare_calculator <distance_km> <duration_min> <base_fare> <per_km> <per_min> <surge>` |
| Any value is not a finite number (text, NaN, infinity) | `FARE_ERR_NOT_A_NUMBER` | `All arguments must be numbers` |
| Any distance, duration or rate is below 0 | `FARE_ERR_NEGATIVE` | `Distance, duration and rates cannot be negative` |
| Surge below 1.0 or above 5.0 | `FARE_ERR_SURGE_RANGE` | `Surge must be between 1.0 and 5.0` |

## 3. Driver matcher

### 3.1 Which drivers are considered (FR-MATCH-01)
PHP selects only drivers with `is_online = 1` who have no ride in status MATCHED, DRIVER_ARRIVED
or IN_PROGRESS, and writes them to a temporary CSV file. The matcher trusts this list.

### 3.2 Distance (FR-MATCH-02)
Great-circle distance with the Haversine formula, Earth radius R = 6371 km:
```
a = sin²(Δlat/2) + cos(lat1) × cos(lat2) × sin²(Δlng/2)
distance_km = 2 × R × atan2(√a, √(1−a))
```
(angles in radians). Source: the standard Haversine formula, cited in a comment in `matcher.cpp`.

### 3.3 Radius (FR-MATCH-03)
Drivers with distance **greater than 5.0 km** are ignored. A driver exactly on 5.0 km is included.

### 3.4 Score (FR-MATCH-04)
```
rating  = clamp(rating, 1.0, 5.0)        (new driver with no ratings = 5.0)
score   = distance_km × (1 + (5 − rating) / 10)
```
Lowest score wins. A 5-star driver counts at their real distance; a 4-star driver counts as
10% further away. So distance matters most, and the rating decides close calls.

| Driver | Distance | Rating | Score |
|---|---|---|---|
| A | 1.00 km | 4.0 | 1.00 × 1.1 = **1.100** |
| B | 1.05 km | 5.0 | 1.05 × 1.0 = **1.050** ← wins |

**Change from the prototype:** the v0.1 code clamps rating to 0..5. The SRS says 1..5, so
`match_score()` changes `std::max(0.0, ...)` to `std::max(1.0, ...)` on Day 3.

### 3.5 Ties (FR-MATCH-05, NFR-REL-01)
Equal score → the closer driver wins. Still equal → the lower `driver_id` wins.
So the same input always gives the same driver.

### 3.6 No driver (FR-MATCH-06)
If no driver is within 5 km, the matcher prints `{"matched_driver_id": null}` with exit code 0
(this is a normal answer, not an error). PHP then sets the ride to CANCELLED and tells the
passenger "No driver found" straight away, well inside the 60 seconds.

### 3.7 ETA (FR-MATCH-07)
`eta_min = max(1, ceil(distance_km / 20 × 60))` (20 km/h average city speed).
Examples: 0 km → 1 min, 1.25 km → 4 min, 5 km → 15 min.

### 3.8 Bad data (FR-MATCH-08)
CSV rows with latitude outside −90..90, longitude outside −180..180, text where a number should
be, or missing columns are skipped. The header line is skipped. The program never crashes on them.

## 4. Command-line contract (what PHP depends on)

Rules for both programs:
- Output is **exactly one line of JSON** on stdout.
- Exit code **0** = success (including "no driver"), **1** = error.
- On error the line is `{"error": "<message>"}`.

### 4.1 fare_calculator
```
fare_calculator <distance_km> <duration_min> <base_fare> <per_km> <per_min> <surge>
```

| Argument | Type | Valid range |
|---|---|---|
| distance_km | decimal | ≥ 0 |
| duration_min | decimal | ≥ 0 |
| base_fare, per_km, per_min | decimal | ≥ 0 |
| surge | decimal | 1.0 to 5.0 |

Success (new in v1.0, adds the breakdown for FR-FARE-05):
```
> fare_calculator 5 15 50 22 3.5 1.5
{"estimated_fare": 318.75, "base": 50.00, "distance_part": 110.00, "time_part": 52.50, "surge": 1.50, "surge_part": 106.25}
```
Error:
```
> fare_calculator 5 15 50 22 3.5 0.5
{"error": "Surge must be between 1.0 and 5.0"}        (exit code 1)
```

### 4.2 driver_matcher
```
driver_matcher <pickup_lat> <pickup_lng> <drivers_csv_path>
```
CSV file (written by PHP, one driver per line, header optional):
```
driver_id,current_lat,current_lng,rating_avg
1,23.7808875,90.4071420,4.90
2,23.7925000,90.4078000,4.75
```
Success:
```
> driver_matcher 23.7800 90.4000 drivers.csv
{"matched_driver_id": 1, "distance_km": 0.73, "eta_min": 3}
```
No driver within 5 km:
```
{"matched_driver_id": null}                             (exit code 0)
```
Errors (exit code 1): `Pickup coordinates are invalid`, `Drivers CSV file could not be opened`,
and the usage message when the argument count is wrong.

## 5. Pseudocode

### 5.1 fare_calculator
```
main(args):
    if count(args) != 6: print error "Usage: ..."; exit 1
    for each arg: if not a finite number: print error "All arguments must be numbers"; exit 1
    status = calculate_fare(distance, duration, base, per_km, per_min, surge, out parts)
    if status != OK: print error message(status); exit 1
    print JSON with estimated_fare and the parts (2 decimals); exit 0

calculate_fare(...):
    if any of distance, duration, base, per_km, per_min < 0: return ERR_NEGATIVE
    if surge < 1.0 or surge > 5.0: return ERR_SURGE_RANGE
    subtotal = base + per_km × distance + per_min × duration
    fare = round2(subtotal × surge)
    parts = {base, per_km × distance, per_min × duration, surge, fare − subtotal}
    return OK
```

### 5.2 driver_matcher
```
main(args):
    if count(args) != 3: print error "Usage: ..."; exit 1
    if pickup lat/lng not numbers or out of range: print error "Pickup coordinates are invalid"; exit 1
    drivers = load_drivers_csv(path)        // skips header and bad rows
    if file could not be opened: print error "Drivers CSV file could not be opened"; exit 1
    best = none
    for each driver d:
        dist = haversine(pickup, d)
        if dist > 5.0: skip
        s = dist × (1 + (5 − clamp(d.rating, 1, 5)) / 10)
        if best is none
           or s < best.score
           or (s == best.score and dist < best.dist)
           or (s == best.score and dist == best.dist and d.id < best.id):
            best = d with s, dist
    if best is none: print {"matched_driver_id": null}; exit 0
    print {"matched_driver_id": best.id, "distance_km": round2(best.dist), "eta_min": eta(best.dist)}; exit 0
```

## 6. How PHP calls the engine (NFR-SEC-02)
One helper, `api/config/engine.php` (built on Day 3 in `feature/rakib-core-api`):
```php
function run_engine(string $program, array $args): array
{
    $exe = __DIR__ . '/../../engine/bin/' . $program . (PHP_OS_FAMILY === 'Windows' ? '.exe' : '');
    $cmd = escapeshellarg($exe);
    foreach ($args as $a) {
        $cmd .= ' ' . escapeshellarg((string)$a);   // every value escaped
    }
    $line = shell_exec($cmd);
    $result = json_decode((string)$line, true);
    if (!is_array($result)) {
        return ['error' => 'Engine did not return valid JSON'];
    }
    return $result;
}
```
- `book_ride.php` writes the online drivers to a temporary CSV with `tempnam()`, calls
  `driver_matcher`, then deletes the file.
- If the result has an `error` key, the API answers HTTP 500 with that message.

## 7. Test design (NFR-REL-02, course template section 7)
Test cases are chosen with **equivalence
