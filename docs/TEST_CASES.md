
# Jaben Ride Booking System — Test Cases

| Version | Date | Author | Status |
|---|---|---|---|
| 1.0 | 2026-12-03 | Nafez | Updated to match SRS v1.0 |

## 1. Purpose

This document defines test cases for verifying the functional and non-functional requirements of the Jaben ride-booking system.

All requirement references in this document use the official IDs defined in `docs/SRS.md`.

## 2. Test Case Format

- **ID:** Unique test case identifier.
- **Requirement:** Related SRS requirement ID.
- **Priority:** Must or Should.
- **Preconditions:** Conditions required before testing.
- **Steps:** Actions performed during testing.
- **Expected Result:** Correct system behavior.

## 3. Authentication and Account Management

### TC-01 — Passenger Registration
- **Requirement:** FR-AUTH-01
- **Priority:** Must
- **Preconditions:** Registration page is available.
- **Steps:**
  1. Open registration.
  2. Select passenger role.
  3. Enter name, email, phone number, and password.
  4. Submit the form.
- **Expected Result:** Passenger account is created.

### TC-02 — Driver Registration
- **Requirement:** FR-AUTH-01
- **Priority:** Must
- **Preconditions:** Registration page is available.
- **Steps:**
  1. Open registration.
  2. Select driver role.
  3. Enter the required registration information.
  4. Submit the form.
- **Expected Result:** Driver account is created.

### TC-03 — Password Hashing
- **Requirement:** FR-AUTH-02, NFR-SEC-01
- **Priority:** Must
- **Preconditions:** Registration is available.
- **Steps:**
  1. Register a new account.
  2. Inspect the stored password in the database.
- **Expected Result:** Password is stored as a bcrypt hash, not plain text.

### TC-04 — Valid User Login
- **Requirement:** FR-AUTH-03
- **Priority:** Must
- **Preconditions:** A registered account exists.
- **Steps:**
  1. Open login.
  2. Enter valid credentials.
  3. Submit the form.
- **Expected Result:** User is authenticated and directed to the correct role interface.

### TC-05 — Invalid Login
- **Requirement:** FR-AUTH-03
- **Priority:** Must
- **Preconditions:** A registered account exists.
- **Steps:**
  1. Enter an incorrect password.
  2. Submit the form.
- **Expected Result:** Login is rejected and an error message is displayed.

### TC-06 — User Logout
- **Requirement:** FR-AUTH-04
- **Priority:** Must
- **Preconditions:** User is logged in.
- **Steps:**
  1. Select logout.
  2. Attempt to access a protected page.
- **Expected Result:** Session ends and protected access is denied.

## 4. Passenger Module

### TC-07 — Select Pickup Location
- **Requirement:** FR-PAS-01
- **Priority:** Must
- **Preconditions:** Passenger is logged in.
- **Steps:**
  1. Open the booking map.
  2. Select a pickup location.
- **Expected Result:** Selected pickup location is displayed.

### TC-08 — Select Drop-off Location
- **Requirement:** FR-PAS-01
- **Priority:** Must
- **Preconditions:** Passenger is on the booking map.
- **Steps:**
  1. Select a drop-off location.
- **Expected Result:** Selected destination is displayed.

### TC-09 — Calculate Estimated Fare
- **Requirement:** FR-PAS-02, FR-FARE-01
- **Priority:** Must
- **Preconditions:** Valid pickup and drop-off locations are selected.
- **Steps:**
  1. Request a fare estimate.
- **Expected Result:** Estimated fare is calculated and displayed before booking.

### TC-10 — Display Fare Breakdown
- **Requirement:** FR-PAS-03, FR-FARE-05
- **Priority:** Should
- **Preconditions:** Fare estimate is available.
- **Steps:**
  1. Open the fare details.
- **Expected Result:** Base fare, distance charge, time charge, and surge component are displayed.

### TC-11 — Book a Ride
- **Requirement:** FR-PAS-04
- **Priority:** Must
- **Preconditions:** Passenger is authenticated and valid trip locations are selected.
- **Steps:**
  1. Request a ride.
  2. Confirm booking.
- **Expected Result:** Ride request is created and driver matching begins.

### TC-12 — Find an Available Driver
- **Requirement:** FR-PAS-04, FR-MATCH-01
- **Priority:** Must
- **Preconditions:** At least one eligible driver is available.
- **Steps:**
  1. Request a ride.
  2. Run the matching process.
- **Expected Result:** An eligible available driver is assigned within 60 seconds.

### TC-13 — No Driver Available
- **Requirement:** FR-PAS-04, FR-MATCH-06
- **Priority:** Must
- **Preconditions:** No eligible driver is available.
- **Steps:**
  1. Request a ride.
  2. Run the matching process.
- **Expected Result:** Passenger is informed that no driver was found.

### TC-14 — Display Matched Driver Information
- **Requirement:** FR-PAS-05
- **Priority:** Must
- **Preconditions:** Ride has been matched.
- **Steps:**
  1. Open the ride details.
- **Expected Result:** Driver name, vehicle number, and rating are displayed.

### TC-15 — Display Requested Ride Status
- **Requirement:** FR-PAS-06
- **Priority:** Must
- **Preconditions:** Passenger has requested a ride.
- **Steps:**
  1. Open trip status.
- **Expected Result:** Current ride status is displayed.

### TC-16 — Display Updated Ride Status
- **Requirement:** FR-PAS-06
- **Priority:** Must
- **Preconditions:** Passenger has an active ride.
- **Steps:**
  1. Driver updates the ride status.
  2. Passenger refreshes or receives the update.
- **Expected Result:** Latest ride status is displayed.

### TC-17 — Cancel Ride Before Pickup
- **Requirement:** FR-PAS-07
- **Priority:** Must
- **Preconditions:** Ride is matched but has not started.
- **Steps:**
  1. Open active ride.
  2. Select Cancel.
  3. Confirm cancellation.
- **Expected Result:** Ride is marked cancelled and driver becomes available again.

### TC-18 — Prevent Cancellation During Trip
- **Requirement:** FR-PAS-07
- **Priority:** Must
- **Preconditions:** Ride is already in progress.
- **Steps:**
  1. Open active ride.
  2. Check cancellation controls.
- **Expected Result:** Cancellation option is not shown.

### TC-19 — Submit Driver Rating
- **Requirement:** FR-PAS-08
- **Priority:** Should
- **Preconditions:** Ride is completed.
- **Steps:**
  1. Open rating form.
  2. Select a rating from 1 to 5.
  3. Submit the rating.
- **Expected Result:** Rating is saved and driver's average rating is updated.

### TC-20 — Reject Invalid Driver Rating
- **Requirement:** FR-PAS-08
- **Priority:** Should
- **Preconditions:** Ride is completed.
- **Steps:**
  1. Attempt to submit a rating outside the 1–5 range.
- **Expected Result:** Invalid rating is rejected.

## 5. Driver Module

### TC-21 — Set Driver Online
- **Requirement:** FR-DRI-01
- **Priority:** Must
- **Preconditions:** Driver is logged in.
- **Steps:**
  1. Open driver dashboard.
  2. Select Online.
- **Expected Result:** Driver availability changes to online.

### TC-22 — Set Driver Offline
- **Requirement:** FR-DRI-01
- **Priority:** Must
- **Preconditions:** Driver is online.
- **Steps:**
  1. Select Offline.
- **Expected Result:** Driver becomes unavailable for new ride assignments.

### TC-23 — View Assigned Ride Details
- **Requirement:** FR-DRI-03
- **Priority:** Must
- **Preconditions:** A ride is assigned to the driver.
- **Steps:**
  1. Open assigned ride.
- **Expected Result:** Pickup location, drop-off location, and fare are displayed.

### TC-24 — Update Ride Status to Arrived
- **Requirement:** FR-DRI-04
- **Priority:** Must
- **Preconditions:** Ride is assigned to the driver.
- **Steps:**
  1. Select Arrived.
- **Expected Result:** Ride status changes to arrived.

### TC-25 — Start Trip
- **Requirement:** FR-DRI-04
- **Priority:** Must
- **Preconditions:** Driver has arrived.
- **Steps:**
  1. Select Start Trip.
- **Expected Result:** Ride status changes to in progress.

### TC-26 — Complete Trip
- **Requirement:** FR-DRI-04
- **Priority:** Must
- **Preconditions:** Ride is in progress.
- **Steps:**
  1. Select Complete.
- **Expected Result:** Ride status changes to completed.

### TC-27 — Reject Invalid Trip Status Order
- **Requirement:** FR-DRI-04
- **Priority:** Must
- **Preconditions:** Ride has not reached the required previous status.
- **Steps:**
  1. Attempt to complete a ride before starting it.
- **Expected Result:** Invalid status transition is rejected.

## 6. Fare Calculation and Surge

### TC-28 — Fare Calculation with Valid Inputs
- **Requirement:** FR-FARE-01
- **Priority:** Must
- **Preconditions:** Fare engine is available.
- **Steps:**
  1. Enter valid distance, duration, base fare, rates, and surge.
  2. Execute fare calculation.
- **Expected Result:** Fare is calculated using the SRS formula and rounded to two decimal places.

### TC-29 — Read Fare Rules from Database
- **Requirement:** FR-FARE-02
- **Priority:** Must
- **Preconditions:** Fare rules exist in the database.
- **Steps:**
  1. Request a fare estimate.
  2. Inspect the fare parameters used.
- **Expected Result:** Fare engine uses values from the fare_rules table, including the specified default values when applicable.

### TC-30 — Reject Negative Fare Inputs
- **Requirement:** FR-FARE-03
- **Priority:** Must
- **Preconditions:** Fare engine is available.
- **Steps:**
  1. Provide negative distance, duration, or rates.
  2. Execute fare calculation.
- **Expected Result:** Invalid input is rejected with an error.

### TC-31 — Reject Non-Numeric Fare Inputs
- **Requirement:** FR-FARE-04
- **Priority:** Must
- **Preconditions:** Fare engine is available.
- **Steps:**
  1. Provide non-numeric, NaN, or infinite input.
  2. Execute fare calculation.
- **Expected Result:** Invalid input is rejected.

### TC-32 — Display Fare Components
- **Requirement:** FR-FARE-05
- **Priority:** Should
- **Preconditions:** Fare estimate is available.
- **Steps:**
  1. Request the fare breakdown.
- **Expected Result:** Base, distance, time, and surge components are returned.

### TC-33 — Preserve Final Fare
- **Requirement:** FR-FARE-06
- **Priority:** Should
- **Preconditions:** A ride has an accepted fare estimate.
- **Steps:**
  1. Complete the ride without changing the drop-off location.
  2. Compare the final fare with the original estimate.
- **Expected Result:** Final fare equals the original estimate.

### TC-34 — Validate Surge Multiplier
- **Requirement:** FR-SURGE-01
- **Priority:** Must
- **Preconditions:** Fare engine is available.
- **Steps:**
  1. Test surge values below 1.0 and above 5.0.
  2. Test values at 1.0 and 5.0.
- **Expected Result:** Values outside the allowed range are rejected; boundary values are accepted.

### TC-35 — Verify Fare Rule Change Restriction
- **Requirement:** FR-SURGE-02
- **Priority:** Won't
- **Preconditions:** Version 1.0 administration interface is available.
- **Steps:**
  1. Inspect available fare-rule management functions.
- **Expected Result:** Dynamic fare-rule changes are not provided in v1.0.

### TC-36 — Display Surge Before Booking
- **Requirement:** FR-SURGE-03
- **Priority:** Should
- **Preconditions:** Surge multiplier is above 1.0.
- **Steps:**
  1. Request a fare estimate.
  2. Review the booking confirmation screen.
- **Expected Result:** Passenger can see the surge multiplier before confirming the booking.

## 7. Driver Matching Engine

### TC-37 — Filter Available Drivers
- **Requirement:** FR-MATCH-01
- **Priority:** Must
- **Preconditions:** Online and offline driver records exist.
- **Steps:**
  1. Run the matching engine.
- **Expected Result:** Only online drivers who are not currently on a ride are considered.

### TC-38 — Calculate Driver Distance
- **Requirement:** FR-MATCH-02
- **Priority:** Must
- **Preconditions:** Valid driver and pickup coordinates exist.
- **Steps:**
  1. Run the matching engine.
  2. Inspect calculated distance.
- **Expected Result:** Distance is calculated using Haversine distance.

### TC-39 — Exclude Drivers Outside 5 km
- **Requirement:** FR-MATCH-03
- **Priority:** Must
- **Preconditions:** Drivers exist inside and outside the 5 km radius.
- **Steps:**
  1. Run driver matching.
- **Expected Result:** Drivers more than 5 km away are excluded.

### TC-40 — Calculate Driver Matching Score
- **Requirement:** FR-MATCH-04
- **Priority:** Must
- **Preconditions:** Multiple eligible drivers have different ratings.
- **Steps:**
  1. Run matching.
  2. Inspect calculated scores.
- **Expected Result:** Scores follow the specified SRS formula and the lowest score wins.

### TC-41 — Handle Drivers Without Ratings
- **Requirement:** FR-MATCH-04
- **Priority:** Must
- **Preconditions:** An eligible driver has no rating.
- **Steps:**
  1. Run matching.
  2. Inspect the driver's matching score.
- **Expected Result:** Driver is treated as having a rating of 5.0.

### TC-42 — Resolve Matching Score Ties
- **Requirement:** FR-MATCH-05
- **Priority:** Must
- **Preconditions:** Two eligible drivers have equal scores.
- **Steps:**
  1. Run matching with equal-score drivers.
- **Expected Result:** The closer driver wins; if distances are equal, the lower driver ID wins.

### TC-43 — Return Driver ETA
- **Requirement:** FR-MATCH-07
- **Priority:** Should
- **Preconditions:** An eligible driver is available.
- **Steps:**
  1. Run matching.
  2. Inspect the returned ETA.
- **Expected Result:** ETA is returned in whole minutes using the specified average city speed, with a minimum of one minute.

### TC-44 — Handle Invalid Driver Records
- **Requirement:** FR-MATCH-08
- **Priority:** Must
- **Preconditions:** Driver records include invalid coordinates or malformed data.
- **Steps:**
  1. Run matching.
- **Expected Result:** Invalid records are skipped without crashing the matcher.

## 8. Administration

### TC-45 — View Admin Dashboard Statistics
- **Requirement:** FR-ADM-01
- **Priority:** Must
- **Preconditions:** Administrator is authenticated.
- **Steps:**
  1. Open admin dashboard.
- **Expected Result:** Total users, online drivers, active rides, and revenue are displayed.

### TC-46 — Suspend or Reactivate User
- **Requirement:** FR-ADM-02
- **Priority:** Should
- **Preconditions:** Administrator is authenticated.
- **Steps:**
  1. Open user management.
  2. Select a user.
  3. Suspend and then reactivate the user.
- **Expected Result:** User status changes correctly.

### TC-47 — Store Ride Information
- **Requirement:** FR-ADM-03
- **Priority:** Must
- **Preconditions:** A ride has been created.
- **Steps:**
  1. Complete the ride.
  2. Inspect its database record.
- **Expected Result:** Ride record contains its times, pickup, drop-off, and fare.

## 9. Non-Functional Requirements

### TC-48 — Security, Performance, Reliability, and Portability
- **Requirement:** NFR-PERF-01, NFR-PERF-02, NFR-SEC-02, NFR-SEC-03, NFR-SEC-04, NFR-REL-01, NFR-REL-02, NFR-PORT-01, NFR-PORT-02
- **Priority:** Must
- **Preconditions:** Application and engine programs are available.
- **Steps:**
  1. Measure fare API response time.
  2. Test matcher performance with 1,000 online drivers.
  3. Inspect shell argument handling.
  4. Inspect SQL queries for prepared statements.
  5. Test role-based API access.
  6. Repeat identical engine calculations.
  7. Run engine unit tests.
  8. Build the programs using the documented build commands.
  9. Run the application in the supported environment.
- **Expected Result:**
  - Fare API responds in under 1 second.
  - Matcher returns a result in under 500 milliseconds for 1,000 online drivers.
  - Engine arguments are handled using escapeshellarg().
  - SQL queries use prepared statements.
  - Unauthorized roles receive HTTP 403 where required.
  - Identical inputs produce identical outputs.
  - All engine unit tests pass before an engine change is merged.
  - Programs build using the documented build scripts.
  - Application runs on the supported Windows/Linux environment.

## 10. Test Case Summary

| Test Area | Test Case IDs | Total |
|---|---|---:|
| Authentication | TC-01 to TC-06 | 6 |
| Passenger Module | TC-07 to TC-20 | 14 |
| Driver Module | TC-21 to TC-27 | 7 |
| Fare and Surge | TC-28 to TC-36 | 9 |
| Driver Matching | TC-37 to TC-44 | 8 |
| Administration | TC-45 to TC-47 | 3 |
| Non-Functional Requirements | TC-48 | 1 |
| **Total** | **TC-01 to TC-48** | **48** |

## 11. Test Execution Record

The following fields must be completed during actual test execution.

| Test Case ID | Actual Result | Status | Defect ID |
|---|---|---|---|
| TC-01 to TC-48 | To be recorded | Not Run | Not Assigned |

**Status values:** Not Run, Pass, Fail, Blocked.

## 12. Notes

- All requirement IDs are based on `docs/SRS.md` version 1.0.
- Test execution results must be recorded after implementation.
- Failed test cases should be reported to the responsible developer.
- Regression testing should be performed after defect fixes.
- Requirements traceability should be maintained when the SRS changes.
