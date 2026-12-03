# Trip State Diagram

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-03 | Nafez | First draft for the design review |

The life of one ride. The states are the `rides.status` values in database/schema.sql.
Supports FR-PAS-04, FR-PAS-06, FR-PAS-07, FR-MATCH-06, US-11.

```mermaid
stateDiagram-v2
    [*] --> REQUESTED : Passenger clicks Book
    REQUESTED --> MATCHED : Matcher finds a driver
    REQUESTED --> CANCELLED : No driver within 5 km / passenger cancels
    MATCHED --> DRIVER_ARRIVED : Driver clicks Arrived
    MATCHED --> CANCELLED : Passenger cancels
    DRIVER_ARRIVED --> IN_PROGRESS : Driver clicks Start trip
    IN_PROGRESS --> COMPLETED : Driver clicks Complete
    COMPLETED --> [*]
    CANCELLED --> [*]

Click **Add file → Create new file**, enter the path, paste, and commit.

## Step 3 — Create file 2

<badge color="info">B3</badge> `docs/design/admin-wireframe.md`

Commit message:

`docs(design): add admin dashboard wireframe (#24)`

```markdown
# Admin Dashboard Wireframe

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-03 | Nafez | First draft |

File: `public/admin/index.html`. Covers FR-ADM-01, FR-ADM-02, US-12, US-13.
Uses Bootstrap 5 and Chart.js 4; style follows docs/design/ui-style-guide.md.

```text
+----------------------------------------------------------------------+
|  JABEN ADMIN                               System Admin   [Log out]   |
+----------------------------------------------------------------------+
|  +-------------+  +----------------+  +--------------+  +-----------+ |
|  | Total users |  | Online drivers |  | Active rides |  | Revenue   | |
|  |      6      |  |       2        |  |      1       |  | ৳ 1250.75 | |
|  +-------------+  +----------------+  +--------------+  +-----------+ |
|                                                                       |
|  Rides per day (last 7 days)                                          |
|  +-----------------------------------------------------------------+  |
|  |   ▇                                                             |  |
|  |   ▇    ▇         ▇                                              |  |
|  |   ▇    ▇    ▇    ▇    ▇                     (Chart.js bar chart)|  |
|  +-----------------------------------------------------------------+  |
|                                                                       |
|  Users                                         [search ________]      |
|  +----+--------------+-----------------+-----------+-----------+--------------+
|  | ID | Name         | Email           | Role      | Status    | Action       |
|  +----+--------------+-----------------+-----------+-----------+--------------+
|  | 2  | Arif Rahman  | arif@jaben.com  | passenger | active    | [Suspend]    |
|  | 3  | Nadia Islam  | nadia@jaben.com | passenger | suspended | [Reactivate] |
|  | 4  | Karim Uddin  | karim@jaben.com | driver    | active    | [Suspend]    |
|  +----+--------------+-----------------+-----------+-----------+--------------+
+----------------------------------------------------------------------+

Commit the file.

## Step 4 — Create file 3

<badge color="info">B4</badge> `docs/TEST_PLAN.md`

Commit message:

`docs(test): add test plan (#24)`

Copy the complete content:

````markdown
# Test Plan

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-03 | Nafez | First draft for the design review |

Layout based on IEEE 829. Covers course template section 7 (development testing, test-first,
code review, CI).

## 1. Purpose
Show that Jaben v1.0 meets the SRS (docs/SRS.md v1.0) before the demo on Sat Dec 5.

## 2. Scope
**In scope:** auth, passenger booking and trip, driver dashboard, admin dashboard, fare engine,
driver matcher, security and performance NFRs.

**Out of scope:** payment, mobile app, real GPS, load testing beyond 1,000 drivers, browsers other
than Chrome/Edge/Firefox.

## 3. Test levels and approach (V-model)

| Level | What | How | Tool | Who | When |
|---|---|---|---|---|---|
| Unit | Fare calculator, driver matcher | Equivalence partitioning + boundary values; tests written with the code (test-first for new engine changes) | C++ test file, `build.bat` / `build.sh` | Rakib | Thu |
| Continuous integration | Engine unit tests on every PR | GitHub Actions workflow `.github/workflows/ci.yml` builds the engine and runs the tests | GitHub Actions | Nafez | From Thu |
| Integration / API | Each endpoint: normal, wrong input, wrong role | Requests and expected responses from docs/design/api-spec.md | Postman collection `tests/postman/jaben.postman_collection.json` | Nafez | Thu–Fri |
| System / end-to-end | Full ride: register → book → match → drive → complete → rate → admin sees revenue | Manual, two browser windows (passenger + driver) | Browser | Nafez | Fri |
| Acceptance | Each user story's Given/When/Then | Manual, from docs/requirements/user-stories.md | Browser | Nafez + Nibir | Fri–Sat |
| Regression | All Must cases again on the release build | Manual + Postman + CI | All | Nafez | Sat AM |

**Code review** is also a check: every PR is reviewed by one other member before Nibir merges it.

## 4. Test items
`api/`, `public/`, `engine/`, `database/schema.sql`, at the commit tagged for each test run.

## 5. Features to test
All FR and NFR in the SRS except FR-SURGE-02 (Won't for v1.0). The full list with test case IDs is
docs/TEST_CASES.md; the link from each requirement to its test is docs/TRACEABILITY.md.

## 6. Environment

| Item | Value |
|---|---|
| Machine | Team member's laptop, Windows 10/11 (and one Linux run for NFR-PORT-01) |
| Server | XAMPP: Apache, PHP 8, MySQL 8 |
| Database | `jaben_db` created fresh from database/schema.sql before each test run |
| Engine | Built with `engine\build.bat` (MinGW-w64 GCC/G++) |
| Browsers | Chrome (main), Firefox (one run) |
| Test data | Seed accounts in schema.sql (password `password`): admin@jaben.com, arif@jaben.com, karim@jaben.com |

## 7. Entry and exit criteria

**Entry (start testing a feature):** its PR is merged into develop, the engine builds, the database
is loaded from schema.sql.

**Exit (ready to release):**
- 100% of Must test cases run, 100% pass.
- At least 80% of Should test cases pass; failures are listed as known issues.
- All engine unit tests pass in CI.
- No open bug with severity High.

## 8. Bugs
Each failed test becomes a GitHub Issue with label `bug`: title, steps to reproduce, expected,
actual, severity (High / Medium / Low), test case ID. The owner fixes it on a
`fix/<issue#>-<short>` branch; Nafez re-tests and closes it through the fix PR.

## 9. Schedule

| Day | Testing work |
|---|---|
| Wed Dec 2 | Test plan and test cases (this document) |
| Thu Dec 3 | CI workflow; API tests of auth and admin as soon as they merge |
| Fri Dec 4 | API tests of passenger and driver endpoints; end-to-end; bugs; re-tests (code freeze 9 PM) |
| Sat Dec 5 | Regression on the release; docs/TEST_REPORT.md |

## 10. Roles

| Person | Testing role |
|---|---|
| Nafez | QA lead: plan, cases, CI, API + end-to-end + regression runs, bug reports, test report |
| Rakib | Engine unit tests; fixes backend bugs |
| Shakib | Fixes UI bugs; checks screens against wireframes |
| Nibir | Acceptance check of user stories; integration checklist |

## 11. Risks

| Risk | What we do |
|---|---|
| XAMPP differs between laptops | Test on one agreed laptop; note versions in the report |
| Features merge late on Friday | Test Must cases first; Should cases may become known issues |
| Engine does not build on a laptop | CI shows if the code itself is broken; use the CI build log |
