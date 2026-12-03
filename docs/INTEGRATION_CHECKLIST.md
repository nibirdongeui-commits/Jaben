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
