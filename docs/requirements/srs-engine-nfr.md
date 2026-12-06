# SRS: Fare, Matching and Non-functional Requirements (draft for SRS v1.0)

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-01 | Rakib | Engine FRs and NFRs |
| 0.2 | 2026-12-01 | Rakib | Changes from Nibir's review |

Sources: INT-xx = docs/requirements/interview-01.md, DA-xx = docs/requirements/domain-analysis.md,
PROTO = v0.1 prototype engine (tag v0.1-prototype).

## 3.2 Functional requirements: fare estimation

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-FARE-01 | The system calculates the estimated fare as (base fare + per-km rate × distance km + per-minute rate × duration min) × surge, rounded to 2 decimals. | DA-01, INT-01 | Must |
| FR-FARE-02 | Base fare, per-km rate, per-minute rate and surge are read from the `fare_rules` table, not hard-coded. Defaults: 50.00, 22.00, 3.50, 1.00. | PROTO | Must |
| FR-FARE-03 | The fare engine rejects negative distance, duration or rates and returns an error message instead of a fare. | PROTO | Must |
| FR-FARE-04 | The fare engine rejects input that is not a number (including NaN and infinity). | PROTO | Must |
| FR-FARE-05 | The estimate returns the base, distance, time and surge parts so the UI can show a breakdown. | INT-02 | Should |
| FR-FARE-06 | The final fare of a completed ride equals the estimate shown at booking, unless the drop-off changes. | INT-09 | Should |

## 3.3 Functional requirements: surge limits

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-SURGE-01 | The surge multiplier must be between 1.0 and 5.0 inclusive; any other value is rejected with an error. | DA-02, PROTO | Must |
| FR-SURGE-02 | Out of scope for v1.0: changing fare rules, including surge, is handled by change request CR-01 (Day 4). | DA-02 | Won't (v1.0) |
| FR-SURGE-03 | When surge is above 1.0, the passenger sees the multiplier before confirming the booking. | DA-02 | Should |

## 3.4 Functional requirements: driver matching

| ID | Requirement | Source | Priority |
|---|---|---|---|
| FR-MATCH-01 | The matcher considers only drivers who are online and not on a ride. | DA-03 | Must |
| FR-MATCH-02 | Distance from driver to pickup is the great-circle (Haversine) distance in km. | PROTO | Must |
| FR-MATCH-03 | Drivers more than 5.0 km from the pickup are ignored. | DA-03, INT-03 | Must |
| FR-MATCH-04 | Each remaining driver gets score = distance km × (1 + (5 − rating) / 10); the lowest score wins. Rating is clamped to 1–5. A new driver with no ratings counts as 5.0. | DA-03, DA-04 | Must |
| FR-MATCH-05 | On an equal score, the closer driver wins; if still equal, the lower driver ID wins, so the same input always gives the same driver. | PROTO | Must |
| FR-MATCH-06 | If no driver is within the radius, the matcher returns "no driver" and the passenger is told within 60 seconds of booking. | INT-03 | Must |
| FR-MATCH-07 | The matcher returns ETA in whole minutes at 20 km/h average city speed, minimum 1 minute. | DA-06 | Should |
| FR-MATCH-08 | Driver rows with invalid coordinates (latitude outside −90..90, longitude outside −180..180) or malformed data are skipped, not crashed on. | PROTO | Must |

## 3.5 Non-functional requirements

Categories follow the course report template (section 3: dependability, security, efficiency, maintainability) plus usability and portability.

| ID | Category | Requirement (measurable) | Source | Priority |
|---|---|---|---|---|
| NFR-PERF-01 | Efficiency (performance) | Fare estimate API responds in under 1 second on the demo laptop (XAMPP, localhost). | INT-01 | Must |
| NFR-PERF-02 | Efficiency (performance) | Driver matcher returns a result in under 500 ms for 1,000 online drivers. | INT-03 | Should |
| NFR-SEC-01 | Security | Passwords are stored with PHP `password_hash` (bcrypt); no plain text in the database. | Domain | Must |
| NFR-SEC-02 | Security | Every value passed to the engine programs goes through `escapeshellarg()`; no user input reaches the shell unescaped. | PROTO | Must |
| NFR-SEC-03 | Security | All SQL uses prepared statements. | Domain | Must |
| NFR-SEC-04 | Security | Driver and admin API endpoints reject requests from users without that role (HTTP 403). | Domain | Must |
| NFR-REL-01 | Dependability (reliability) | The same fare and matching inputs always give the same output (deterministic). | PROTO | Must |
| NFR-REL-02 | Dependability (reliability) | All engine unit tests pass (currently 26) before any engine change is merged. | PROTO | Must |
| NFR-USE-01 | Usability | A new passenger can book a ride in 4 clicks or fewer after login. | INT-02 | Should |
| NFR-USE-02 | Usability | Fares are shown in BDT with 2 decimals and the ৳ sign. | DA-01 | Should |
| NFR-PORT-01 | Portability | The system runs on Windows 10/11 and Linux with XAMPP (PHP 8, MySQL 8). | Constraint | Must |
| NFR-PORT-02 | Portability | Engine programs build with one command (`build.bat` or `build.sh`) using GCC/G++ and need no extra DLLs. | PROTO | Must |
| NFR-MAIN-01 | Maintainability | Fare and matching logic stay in separate files from the command-line wrappers so they can be unit tested. | PROTO | Should |
