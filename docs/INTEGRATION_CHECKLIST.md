# Integration checklist (Day 3, Implementation 1)

Owner: Nibir. Fill this in after each merge into `develop`.
Tick a box only after you have tried it yourself on your own computer (XAMPP).

## 0. Before testing (once per merge)
- [ ] `git pull` on `develop` in VS Code (Source Control, ... menu, Pull)
- [ ] Copy or keep the repo inside `C:\xampp\htdocs\Jaben`
- [ ] XAMPP Control Panel: Apache and MySQL are green
- [ ] phpMyAdmin: drop `jaben_db` if it exists, then Import `database/schema.sql`
- [ ] Double-click `engine/build.bat` (or run it in a terminal). It must end with `0 failed`
- [ ] GitHub Actions tab: the latest CI run on `develop` is green

## 1. Merge order for today
| # | PR | Why this order |
|---|---|---|
| 1 | `feature/rakib-core-api` | Login guard, engine runner and fare helper. Everything else uses them |
| 2 | `feature/rakib-engine` | Fare breakdown output used by the estimate API |
| 3 | `feature/rakib-passenger-booking` | Estimate and book APIs |
| 4 | `feature/shakib-ui` | `api.js` and `style.css` that the admin page also loads |
| 5 | `feature/nafez-admin` | Admin API, admin page, CI and Postman tests |

## 2. Checks after each merge
| Check | How | After merge # | Result | Who / date |
|---|---|---|---|---|
| Engine tests pass | `engine/build.bat` prints `30 passed, 0 failed` | 2 | | |
| Wrong password refused | Login page, `arif@jaben.com` / `wrong`, red message | 4 | | |
| Passenger login | `arif@jaben.com` / `password` opens the booking page | 4 | | |
| Fare estimate | Click two points on the map, fare and breakdown appear | 4 | | |
| Book a ride | Click Book, a driver card appears (or "No driver found" far away) | 4 | | |
| Second booking blocked | Book again while the first ride is active, message says you already have a ride | 4 | | |
| Register | `register.html`, new passenger, then log in with it | 4 | | |
| Admin login | `admin@jaben.com` / `password` opens the admin page | 5 | | |
| Admin numbers | Cards show users, online drivers, active rides, revenue; chart shows 7 days | 5 | | |
| Suspend user | Suspend Nadia, then log in as Nadia, login is refused | 5 | | |
| Passenger blocked from admin | Log in as Arif, open `public/admin/`, sent back to login | 5 | | |
| Postman run | Import `tests/postman/jaben.postman_collection.json`, Run collection, all green | 5 | | |
| CI green | Actions tab shows a green tick on the merge commit | 5 | | |

## 3. Problems found
| # | What happened | Steps to repeat | Issue opened | Fixed in PR |
|---|---|---|---|---|
| 1 | | | | |

## 4. Sign-off
- [ ] All checks above pass on `develop`
- [ ] Tag `v0.3-impl1` created on `develop` (optional, end of Day 3)

## 4. Day 4 (Implementation 2): full ride, driver page, rating, CR-01

### Merge order
| # | PR | Why this order |
|---|---|---|
| 1 | `feature/rakib-driver-api` | Driver online, location, current ride, status changes, and `ride_rules.php` |
| 2 | `feature/rakib-passenger-trip` | Ride status, cancel and rating APIs that the trip panel calls |
| 3 | `feature/shakib-trip-ui` | Trip panel on the passenger page and the driver dashboard |
| 4 | `feature/nafez-fare-rules` | CR-01 admin fare rates and the Day 4 Postman tests (they need 1 to 3) |
| 5 | `docs/nibir-v1.1` | CR-01 record, SRS/SDD v1.1, API spec v1.1, this checklist |

Before testing: open phpMyAdmin, drop the `jaben` database, import `database/schema.sql` again.
Use two browser windows: a normal one for the passenger, a private one for the driver.

### Checks
| Check | How | After merge # | Result | Who / date |
|---|---|---|---|---|
| Engine speed | `php tests/integration/engine_timing.php` prints `All checks passed` | 1 | | |
| Driver online | Private window, `karim@jaben.com` / `password`, switch Online on | 3 | | |
| Driver location | Click the map near Farmgate, marker moves, "Location updated" | 3 | | |
| Passenger books | Normal window, `arif@jaben.com`, pick pickup near Farmgate and a drop-off, Book | 3 | | |
| Driver sees ride | Within 3 seconds the driver page shows "New ride!" with Arif's name | 3 | | |
| Trip steps | Driver taps Arrived, Start trip, Complete trip; the passenger panel follows each step | 3 | | |
| Fare kept | Final fare on the passenger panel equals the estimate (FR-FARE-06) | 3 | | |
| Rating | Passenger taps 4 stars, Submit; "Thank you! Driver rating is now ..." message | 3 | | |
| Reload resumes | Book again, reload the passenger page, the trip panel comes back | 3 | | |
| Cancel | Tap Cancel ride twice; status Cancelled; driver page goes back to waiting | 3 | | |
| Offline blocked | Driver tries Online off during a ride, red message | 3 | | |
| CR-01 rates | Admin page, Fare rates card, surge 1.5, Save; a new estimate is higher | 4 | | |
| CR-01 limit | Surge 6, Save, red message, nothing saved | 4 | | |
| Put rates back | Base 50, per km 22, per min 3.5, surge 1.0, Save | 4 | | |
| Postman run | Run collection: all green (53 requests, 77 tests) on a fresh database | 4 | | |
| CI green | Actions tab shows a green tick on the last merge commit | 5 | | |
