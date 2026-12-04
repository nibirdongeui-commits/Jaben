# Change Request CR-01: Admin can change fare rates

| Field | Value |
|---|---|
| ID | CR-01 |
| Date raised | 2026-12-04 |
| Raised by | Nibir (project lead), from stakeholder interview point DA-02 |
| Status | Approved 2026-12-04, implemented Day 4 |
| Affects | SRS v1.0 → v1.1, SDD v1.0 → v1.1, API spec, test cases |
| GitHub issue | #48 |

## 1. Request
In v1.0 the fare rates (base fare, per-km rate, per-minute rate, surge) can only be changed
by editing the database. The domain expert (DA-02) asked that the admin can change them from
the admin page, for example to raise surge during rain or Eid traffic.

## 2. Reason
- Fares must react to demand without a developer.
- FR-FARE-02 already keeps rates in the `fare_rules` table, so the change is small.

## 3. Impact analysis
| Area | Change | Owner |
|---|---|---|
| Requirements | FR-SURGE-02 changes from Won't to Should; new FR-ADM-04 and FR-ADM-05 | Nibir |
| Design | New endpoint `GET/POST /admin/fare_rules.php`; no table change (a new `fare_rules` row per save) | Nibir |
| Code | `api/admin/fare_rules.php`, `public/admin/fare_rules.js`, a card on `public/admin/index.html` | Nafez |
| Tests | TC-CR01-01 to TC-CR01-05 in the Postman collection | Nafez |
| Risk | Bad rates could produce wrong fares. Controlled by range checks and admin-only access. | |
| Effort | About 3 hours | |

## 4. Rules
- Only an admin can read or change rates (403 for other roles).
- Base fare 0 to 1000, per-km 0 to 500, per-minute 0 to 100, surge 1.0 to 5.0 (FR-SURGE-01).
- Each save adds a new row; the newest row is used for every new estimate. Old rows are kept as history.
- Rides already booked keep their estimated fare (FR-FARE-06).

## 5. Decision
Approved by the team on 2026-12-04 (Day 4) because the impact is small, there is no schema change,
and the course asks for an example of change management (Sommerville ch. 9). Version numbers
of the SRS and SDD go up to 1.1.
