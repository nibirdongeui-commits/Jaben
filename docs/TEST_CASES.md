
# Jaben Ride Booking System — Test Cases

| Version | Date | Author | Status |
|---|---|---|---|
| 1.0 | 2026-12-03 | Nafez | Initial test cases |

## 1. Purpose

This document contains test cases for verifying the functional and non-functional requirements of the Jaben ride-booking system.

## 2. Test Case Format

- **ID:** Unique test case identifier.
- **Requirement:** Related SRS requirement.
- **Priority:** Must or Should.
- **Preconditions:** Conditions required before testing.
- **Steps:** Actions performed during testing.
- **Expected Result:** Correct system behavior.

## 3. Authentication and Account Management

### TC-01 — Passenger Registration
- **Requirement:** FR-01
- **Priority:** Must
- **Preconditions:** Passenger does not already have an account.
- **Steps:**
  1. Open registration.
  2. Select passenger role.
  3. Enter valid name, email, phone, and password.
  4. Submit the form.
- **Expected Result:** Passenger account is created successfully.

### TC-02 — Driver Registration
- **Requirement:** FR-01, FR-02
- **Priority:** Must
- **Preconditions:** Driver does not already have an account.
- **Steps:**
  1. Open registration.
  2. Select driver role.
  3. Enter valid account information.
  4. Enter license number, vehicle model, and plate number.
  5. Submit the form.
- **Expected Result:** Driver account is created with the required driver and vehicle details.

### TC-03 — Duplicate Email Registration
- **Requirement:** FR-01
- **Priority:** Must
- **Preconditions:** An account already exists with the email.
- **Steps:**
  1. Open registration.
  2. Enter an existing email.
  3. Submit the form.
- **Expected Result:** Registration is rejected with a clear validation message.

### TC-04 — Duplicate Phone Registration
- **Requirement:** FR-01
- **Priority:** Must
- **Preconditions:** An account already exists with the phone number.
- **Steps:**
  1. Open registration.
  2. Enter an existing phone number.
  3. Submit the form.
- **Expected Result:** Registration is rejected because the phone number must be unique.

### TC-05 — Missing Driver Details
- **Requirement:** FR-02
- **Priority:** Must
- **Preconditions:** Driver registration page is available.
- **Steps:**
  1. Select driver role.
  2. Leave the license number or vehicle details empty.
  3. Submit the form.
- **Expected Result:** Required driver information is validated.

### TC-06 — Valid Login
- **Requirement:** FR-03
- **Priority:** Must
- **Preconditions:** A valid account exists.
- **Steps:**
  1. Open login.
  2. Enter the correct email and password.
  3. Submit.
- **Expected Result:** User is authenticated and receives the correct role-based session.

### TC-07 — Invalid Password
- **Requirement:** FR-03
- **Priority:** Must
- **Preconditions:** A valid account exists.
- **Steps:**
  1. Enter the registered email.
  2. Enter an incorrect password.
  3. Submit.
- **Expected Result:** Login is rejected without exposing sensitive information.

### TC-08 — Suspended Account Login
- **Requirement:** FR-04
- **Priority:** Must
- **Preconditions:** Account is suspended.
- **Steps:**
  1. Attempt to log in using the suspended account.
- **Expected Result:** Login is blocked.

### TC-09 — Suspended Passenger Booking
- **Requirement:** FR-04
- **Priority:** Must
- **Preconditions:** Passenger account is suspended.
- **Steps:**
  1. Attempt to request a ride.
- **Expected Result:** Booking is blocked.

### TC-10 — Suspended Driver Accepting Rides
- **Requirement:** FR-04
- **Priority:** Must
- **Preconditions:** Driver account is suspended.
- **Steps:**
  1. Attempt to go online or accept a ride.
- **Expected Result:** Driver cannot accept rides.

## 4. Passenger Module

### TC-11 — Select Pickup Location
- **Requirement:** FR-05
- **Priority:** Must
- **Preconditions:** Passenger is logged in.
- **Steps:**
  1. Open the booking map.
  2. Select a pickup coordinate.
- **Expected Result:** Selected pickup location is displayed.

### TC-12 — Select Drop-off Location
- **Requirement:** FR-05
- **Priority:** Must
- **Preconditions:** Passenger is on the booking map.
- **Steps:**
  1. Select a valid drop-off coordinate.
- **Expected Result:** Selected destination is displayed.

### TC-13 — Calculate Estimated Distance
- **Requirement:** FR-06
- **Priority:** Must
- **Preconditions:** Valid pickup and drop-off coordinates are selected.
- **Steps:**
  1. Request a fare estimate.
- **Expected Result:** System displays the estimated trip distance.

### TC-14 — Calculate Estimated Duration
- **Requirement:** FR-06
- **Priority:** Must
- **Preconditions:** Valid trip coordinates are selected.
- **Steps:**
  1. Request a fare estimate.
- **Expected Result:** System displays the estimated trip duration.

### TC-15 — Display Estimated Fare
- **Requirement:** FR-06, FR-13
- **Priority:** Must
- **Preconditions:** Valid trip coordinates and fare configuration exist.
- **Steps:**
  1. Request a fare estimate.
- **Expected Result:** System displays the calculated estimated fare before booking confirmation.

### TC-16 — Request a Ride
- **Requirement:** FR-07
- **Priority:** Must
- **Preconditions:** Passenger is authenticated and has selected valid locations.
- **Steps:**
  1. Confirm the ride request.
- **Expected Result:** A ride is created with status REQUESTED.

### TC-17 — View Requested Ride Status
- **Requirement:** FR-07
- **Priority:** Must
- **Preconditions:** Passenger has an active ride.
- **Steps:**
  1. Open trip status.
- **Expected Result:** Current ride status is displayed.

### TC-18 — View Updated Ride Status
- **Requirement:** FR-07
- **Priority:** Must
- **Preconditions:** Passenger has an active ride.
- **Steps:**
  1. Driver advances the ride status.
  2. Passenger refreshes or receives the status update.
- **Expected Result:** Passenger sees the latest available trip status.

### TC-19 — Cancel Ride Before Trip Starts
- **Requirement:** FR-08
- **Priority:** Must
- **Preconditions:** Ride is not IN_PROGRESS.
- **Steps:**
  1. Open active ride.
  2. Select cancel.
  3. Confirm cancellation.
- **Expected Result:** Ride status changes to CANCELLED.

### TC-20 — Reject Cancellation After Trip Starts
- **Requirement:** FR-08
- **Priority:** Must
- **Preconditions:** Ride status is IN_PROGRESS.
- **Steps:**
  1. Attempt to cancel the ride.
- **Expected Result:** Cancellation is rejected.

### TC-21 — Submit Driver Rating
- **Requirement:** FR-09
- **Priority:** Must
- **Preconditions:** Ride status is COMPLETED.
- **Steps:**
  1. Open rating form.
  2. Select a rating from 1 to 5 stars.
  3. Submit.
- **Expected Result:** Rating is accepted and associated with the completed ride.

### TC-22 — Reject Rating Outside Valid Range
- **Requirement:** FR-09
- **Priority:** Must
- **Preconditions:** Ride is completed.
- **Steps:**
  1. Attempt to submit a rating below 1 or above 5.
- **Expected Result:** Invalid rating is rejected.

## 5. Driver Module

### TC-23 — Set Driver Online
- **Requirement:** FR-10
- **Priority:** Must
- **Preconditions:** Driver is authenticated and active.
- **Steps:**
  1. Open driver dashboard.
  2. Toggle availability to ONLINE.
- **Expected Result:** Driver availability changes to ONLINE.

### TC-24 — Set Driver Offline
- **Requirement:** FR-10
- **Priority:** Must
- **Preconditions:** Driver is ONLINE.
- **Steps:**
  1. Toggle availability to OFFLINE.
- **Expected Result:** Driver availability changes to OFFLINE.

### TC-25 — Update Driver Location
- **Requirement:** FR-11
- **Priority:** Must
- **Preconditions:** Driver is online and location permission is available.
- **Steps:**
  1. Send updated latitude and longitude.
- **Expected Result:** System stores or updates the driver's latest location.

### TC-26 — View Matched Ride Request
- **Requirement:** FR-12
- **Priority:** Must
- **Preconditions:** Driver has been matched with a ride.
- **Steps:**
  1. Open driver dashboard.
  2. View the assigned ride.
- **Expected Result:** Matched ride information is displayed.

### TC-27 — Mark Driver Arrived
- **Requirement:** FR-12
- **Priority:** Must
- **Preconditions:** Ride status is MATCHED.
- **Steps:**
  1. Driver selects Arrived.
- **Expected Result:** Ride status changes to DRIVER_ARRIVED.

### TC-28 — Start Trip
- **Requirement:** FR-12
- **Priority:** Must
- **Preconditions:** Ride status is DRIVER_ARRIVED.
- **Steps:**
  1. Driver selects Start Trip.
- **Expected Result:** Ride status changes to IN_PROGRESS.

### TC-29 — Complete Trip
- **Requirement:** FR-12
- **Priority:** Must
- **Preconditions:** Ride status is IN_PROGRESS.
- **Steps:**
  1. Driver selects Complete.
- **Expected Result:** Ride status changes to COMPLETED.

### TC-30 — Reject Invalid Trip Transition
- **Requirement:** FR-12
- **Priority:** Must
- **Preconditions:** Ride is in an invalid state for the requested transition.
- **Steps:**
  1. Attempt to complete a ride that has not started.
- **Expected Result:** Invalid status transition is rejected.

## 6. Fare and Matching Engines

### TC-31 — Fare Calculation with Valid Inputs
- **Requirement:** FR-13
- **Priority:** Must
- **Preconditions:** Fare engine is compiled and configured.
- **Steps:**
  1. Provide valid distance, duration, base fare, per-km rate, and per-minute rate.
  2. Execute fare calculation.
- **Expected Result:** Engine returns the calculated fare.

### TC-32 — Fare Calculation with Surge
- **Requirement:** FR-13
- **Priority:** Must
- **Preconditions:** Surge parameter is configured.
- **Steps:**
  1. Provide valid trip inputs and a surge value.
  2. Execute fare calculation.
- **Expected Result:** Fare reflects the configured surge parameter.

### TC-33 — Invalid Fare Input
- **Requirement:** FR-13
- **Priority:** Must
- **Preconditions:** Fare engine is available.
- **Steps:**
  1. Provide invalid or negative distance, duration, or rate values.
  2. Execute fare calculation.
- **Expected Result:** Invalid input is rejected safely.

### TC-34 — Match Driver Within 5 km
- **Requirement:** FR-14
- **Priority:** Must
- **Preconditions:** An available driver is within the 5 km radius.
- **Steps:**
  1. Request a ride.
  2. Run driver matching.
- **Expected Result:** Eligible nearby driver can be selected.

### TC-35 — Exclude Driver Outside 5 km
- **Requirement:** FR-14
- **Priority:** Must
- **Preconditions:** Driver is outside the 5 km radius.
- **Steps:**
  1. Request a ride.
  2. Run matching with the outside driver.
- **Expected Result:** Outside driver is excluded from eligible matches.

### TC-36 — Matching Uses Driver Rating
- **Requirement:** FR-14
- **Priority:** Must
- **Preconditions:** Multiple eligible drivers have different ratings.
- **Steps:**
  1. Run matching with the eligible drivers.
  2. Review matching results.
- **Expected Result:** Driver rating contributes to the matching score.

### TC-37 — No Eligible Driver
- **Requirement:** FR-14
- **Priority:** Must
- **Preconditions:** No available driver is within 5 km.
- **Steps:**
  1. Request a ride.
  2. Run matching.
- **Expected Result:** No ineligible driver is assigned.

## 7. Administration

### TC-38 — View Total Users
- **Requirement:** FR-15
- **Priority:** Must
- **Preconditions:** Administrator is authenticated.
- **Steps:**
  1. Open admin dashboard.
- **Expected Result:** Total user count is displayed.

### TC-39 — View Online Drivers
- **Requirement:** FR-15
- **Priority:** Must
- **Preconditions:** Administrator is authenticated.
- **Steps:**
  1. Open admin dashboard.
- **Expected Result:** Online driver count is displayed.

### TC-40 — View Active Trips
- **Requirement:** FR-15
- **Priority:** Must
- **Preconditions:** Active trips exist.
- **Steps:**
  1. Open admin dashboard.
- **Expected Result:** Active trip count is displayed.

### TC-41 — View Cumulative Revenue
- **Requirement:** FR-15
- **Priority:** Must
- **Preconditions:** Completed trips with recorded fares exist.
- **Steps:**
  1. Open admin dashboard.
- **Expected Result:** Cumulative revenue is displayed based on recorded trip data.

### TC-42 — Activate Passenger Account
- **Requirement:** FR-16
- **Priority:** Must
- **Preconditions:** Administrator is authenticated and a passenger account is suspended.
- **Steps:**
  1. Open passenger account management.
  2. Select the suspended account.
  3. Activate the account.
- **Expected Result:** Passenger account becomes active.

### TC-43 — Suspend Passenger Account
- **Requirement:** FR-16
- **Priority:** Must
- **Preconditions:** Administrator is authenticated and passenger account is active.
- **Steps:**
  1. Open passenger account management.
  2. Select the account.
  3. Suspend the account.
- **Expected Result:** Passenger account becomes suspended.

### TC-44 — Activate Driver Account
- **Requirement:** FR-16
- **Priority:** Must
- **Preconditions:** Administrator is authenticated and a driver account is suspended.
- **Steps:**
  1. Open driver account management.
  2. Select the account.
  3. Activate the account.
- **Expected Result:** Driver account becomes active.

### TC-45 — Suspend Driver Account
- **Requirement:** FR-16
- **Priority:** Must
- **Preconditions:** Administrator is authenticated and driver account is active.
- **Steps:**
  1. Open driver account management.
  2. Select the account.
  3. Suspend the account.
- **Expected Result:** Driver account becomes suspended.

## 8. Non-Functional Requirements

### TC-46 — Password Hashing
- **Requirement:** NFR-02
- **Priority:** Must
- **Preconditions:** Registration is available.
- **Steps:**
  1. Register an account.
  2. Inspect the stored password field in the test database.
- **Expected Result:** Password is stored using PASSWORD_BCRYPT hashing, not as plaintext.

### TC-47 — SQL Injection Protection
- **Requirement:** NFR-02
- **Priority:** Must
- **Preconditions:** Authentication and database operations are available.
- **Steps:**
  1. Submit SQL injection-style input in a login or search field.
  2. Observe the result.
- **Expected Result:** Input does not execute unintended SQL commands. Database queries use PDO prepared statements.

### TC-48 — JSON API and Performance
- **Requirement:** NFR-01, NFR-02, NFR-03
- **Priority:** Must
- **Preconditions:** Backend API and compiled engine binaries are available.
- **Steps:**
  1. Send a valid API request.
  2. Inspect the response format.
  3. Measure C/C++ calculation execution time.
  4. Verify shell arguments are safely handled.
- **Expected Result:** API returns JSON over HTTP, C/C++ calculations execute in under 100 ms per request, and shell arguments are sanitized using escapeshellarg().

## 9. Test Case Summary

| Test Area | Test Case IDs | Total |
|---|---|---:|
| Authentication and Account Management | TC-01 to TC-10 | 10 |
| Passenger Module | TC-11 to TC-22 | 12 |
| Driver Module | TC-23 to TC-30 | 8 |
| Fare and Matching Engines | TC-31 to TC-37 | 7 |
| Administration | TC-38 to TC-45 | 8 |
| Non-Functional Requirements | TC-46 to TC-48 | 3 |
| **Total** | **TC-01 to TC-48** | **48** |

## 10. Test Execution Record

The following fields should be completed during actual test execution.

| Test Case ID | Actual Result | Status | Defect ID |
|---|---|---|---|
| TC-01 to TC-48 | To be recorded | Not Run | Not Assigned |

**Status values:** Not Run, Pass, Fail, Blocked.

## 11. Notes

- These test cases are based on the Jaben SRS.
- Test execution results must be recorded after implementation.
- Failed test cases should be reported to the responsible developer.
- Regression testing should be performed after defect fixes.
