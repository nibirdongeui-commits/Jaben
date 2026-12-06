# Jaben User Manual

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-05 | Shakib | First version for release v1.0 |

This manual shows passengers, drivers and the admin how to use Jaben, step by step.
Screenshots are in `docs/user-manual/`. Course template section 8 (handoff) and SRS section 3.1.1 (user interfaces).

## Contents
1. Start Jaben on your computer
2. Create an account and log in
3. Passenger: book a ride
4. Passenger: follow, cancel and rate a trip
5. Driver: go online and finish a trip
6. Admin: dashboard, users and fare rates
7. Messages you may see
8. Demo accounts

---

## 1. Start Jaben on your computer
1. Put the project in `C:\xampp\htdocs\Jaben`.
2. Open the **XAMPP Control Panel**, press **Start** next to **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` → **Import** → choose `database/schema.sql` → **Import**. (Do this once, or again to reset the data.)
4. Build the engine once: double-click `engine\build.bat`. It must end with `31 passed, 0 failed`.
5. Open `http://localhost/Jaben/public/` in Chrome or Edge.

## 2. Create an account and log in
![Login page](user-manual/01-login.png)

**Log in:** type your email and password, press **Log in**. Jaben opens the page for your role: passengers get the booking page, drivers the driver dashboard, the admin the admin page.

![Register page](user-manual/02-register.png)

**Create an account:** on the login page press **Create an account**.
1. Under **I am a** pick **Passenger** (I need rides) or **Driver** (I give rides).
2. Fill in full name, email, phone and a password of at least 6 characters.
3. Drivers also fill in **Vehicle details**: license no., vehicle model and plate number.
4. Press **Create account**. After "Account created" Jaben takes you back to the login page.

## 3. Passenger: book a ride
![Fare estimate](user-manual/03-fare-estimate.png)

1. **Click the map** where you want to be picked up (step 1, Pickup).
2. **Click the map again** where you want to go (step 2, Drop-off).
3. The **Fare estimate** appears at once: distance, time, base fare, distance charge, time charge, surge and the **Total** in taka (৳). If prices are higher than usual you see "Busy time: prices are higher right now."
4. Press **Book ride** (step 3). Wrong point? Press **Clear points** and start again.

![Driver assigned](user-manual/04-driver-assigned.png)

5. Jaben shows "Finding a driver..." and then **Driver assigned**: the driver's name, rating, plate and "Arrives in about N min".

If no driver is within 5 km you see "No driver found nearby. Please try again in a moment." Nothing is charged.

## 4. Passenger: follow, cancel and rate a trip
![Trip panel](user-manual/05-trip-panel.png)

- The **Trip** panel shows each step as the driver presses buttons: **Driver on the way → Driver arrived → On the trip → Arrived**. It updates by itself every 3 seconds.
- You can close or reload the page: when you come back, your trip panel comes back too.
- **Cancel:** before the trip starts, press **Cancel ride**, then **Tap again to cancel**. After the trip has started the button is gone.

![Rate your driver](user-manual/06-rating.png)

- **Rate:** when the trip is finished, tap 1 to 5 stars under **Rate your driver** and press **Send rating**. You see "Thank you! Driver rating is now ★ ...". You can rate each trip once.
- Press **Book another ride** to start again.

## 5. Driver: go online and finish a trip
![Driver dashboard](user-manual/07-driver-online.png)

1. Log in with a driver account. The **Driver dashboard** shows your rating and an **Offline** switch.
2. Turn the switch **Online**.
3. Set **Your location**: click the map where you are (or press **Use my GPS location**). You see "Location updated".
4. Wait. "No ride yet" changes by itself when a passenger books you.

![New ride](user-manual/08-driver-new-ride.png)

5. "New ride! Go to the pickup point." The **Ride** card shows the passenger, pickup, drop-off and fare.
6. At the pickup press **I've arrived at pickup**, then **Start trip** when the passenger is in, then **Complete trip** at the drop-off. You see "Trip completed. Fare ৳ ...".

The buttons only allow the next step, in this order. You can't go offline during a ride.

## 6. Admin: dashboard, users and fare rates
![Admin dashboard](user-manual/09-admin-dashboard.png)

- **Cards:** Total users, Online drivers, Active rides, Revenue (from completed rides).
- **Chart:** rides per day for the last 7 days.
- **Users table:** press **Suspend** to stop a user from logging in, **Reactivate** to allow them again. You can't suspend yourself.

![Fare rates](user-manual/10-admin-fare-rates.png)

- **Fare rates (CR-01):** type the base fare, per km, per minute and surge (1.0 to 5.0), then **Save rates**. New rates are used for the next estimate. Old rates stay in **Last changes**.
- Values out of range (for example surge 6) are refused with a red message and nothing is saved.

## 7. Messages you may see
| Message | What it means | What to do |
|---|---|---|
| Invalid email or password | Wrong login details | Check the email and password |
| You already have an active ride | You booked already | Finish or cancel that ride first |
| No driver found nearby | No online driver within 5 km | Try again, or pick a pickup near the drivers |
| Engine did not return valid JSON | The fare engine is not built | Double-click `engine\build.bat` |
| A grey map | No internet for the map tiles | Check the internet connection |

## 8. Demo accounts
All demo accounts use the password `password`.

| Role | Email | Note |
|---|---|---|
| Admin | `admin@jaben.com` | |
| Passenger | `arif@jaben.com` | Arif Rahman |
| Passenger | `nadia@jaben.com` | Nadia Islam |
| Driver | `karim@jaben.com` | Karim Uddin, near Farmgate, online |
| Driver | `tanvir@jaben.com` | Tanvir Hasan, near Banani, online |
| Driver | `sajid@jaben.com` | Sajid Mahmud, offline |
