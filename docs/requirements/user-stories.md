# User Stories

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-01 | Shakib | Updated after review (US-10, version) |

Format: "As a <user>, I want <goal> so that <reason>." Each story has acceptance criteria (Given / When / Then) and a MoSCoW priority: Must, Should, Could, Won't (this version).

## Summary

| ID | Story | Priority | Source |
|---|---|---|---|
| US-01 | Register and log in | Must | FR-AUTH-01, FR-AUTH-03 |
| US-02 | See fare before booking | Must | INT-01, FR-PAS-02, Survey Q4 |
| US-03 | See fare breakdown | Should | INT-02, FR-PAS-03, Survey Q5 |
| US-04 | Book a ride and get a driver | Must | INT-03, FR-PAS-04, Survey Q6 |
| US-05 | See driver details | Must | INT-04, FR-PAS-05, Survey Q7 |
| US-06 | Follow trip status | Must | INT-05, FR-PAS-06 |
| US-07 | Cancel before pickup | Must | INT-06, FR-PAS-07 |
| US-08 | Rate the driver | Should | INT-07, FR-PAS-08 |
| US-09 | Driver goes online / offline | Must | Persona 2, Domain |
| US-10 | Driver sees the assigned ride | Must | Persona 2, FR-PAS-04 |
| US-11 | Driver updates trip status | Must | Persona 2, FR-PAS-06 |
| US-12 | Admin sees system totals | Must | FR-ADM-01 |
| US-13 | Admin suspends a user | Should | FR-ADM-02 |
| US-14 | Share trip with a friend | Won't (v1.0) | Survey Q7 |

## Passenger stories

### US-01 Register and log in (Must)
As a new passenger, I want to create an account and log in so that I can book rides.
- **Given** I am on the register page, **when** I enter name, email, phone and password and submit,
  **then** my account is created and I can log in.
- **Given** I have an account, **when** I log in with the right email and password,
  **then** I am taken to the passenger page.
- **Given** I enter a wrong password, **when** I log in, **then** I see an error and stay logged out.

### US-02 See fare before booking (Must)
As a passenger, I want to see the estimated fare before I book so that I can decide and compare prices.
- **Given** I have chosen pickup and drop-off, **when** I click "Estimate",
  **then** I see an estimated fare in taka before any booking is made.

### US-03 See fare breakdown (Should)
As a passenger, I want to see how the fare is made up so that I trust the price.
- **Given** a fare estimate is shown, **when** I open the details,
  **then** I see base fare, distance charge and surge (if any), and they add up to the total.

### US-04 Book a ride and get a driver (Must)
As a passenger, I want to book a ride and be matched to a nearby driver quickly so that I don't wait.
- **Given** at least one driver is online nearby, **when** I click "Book",
  **then** a driver is assigned within 60 seconds.
- **Given** no driver is available, **when** 60 seconds pass,
  **then** I see "No driver found" and can try again.

### US-05 See driver details (Must)
As a passenger, I want to see who is coming so that I feel safe.
- **Given** my ride is matched, **when** the match screen opens,
  **then** I see the driver's name, vehicle number and rating.

### US-06 Follow trip status (Must)
As a passenger, I want to see the trip status so that I know what's happening.
- **Given** I have a ride, **when** the driver changes its status,
  **then** my page shows the new status (matched, arrived, in progress, completed) without me reloading by hand.

### US-07 Cancel before pickup (Must)
As a passenger, I want to cancel before pickup so that I'm not stuck if the driver is too far.
- **Given** my ride is matched but not started, **when** I click "Cancel",
  **then** the ride is marked cancelled and the driver is freed.
- **Given** the trip is in progress, **then** the Cancel button is not shown.

### US-08 Rate the driver (Should)
As a passenger, I want to rate my driver so that bad drivers get fewer rides.
- **Given** my trip is completed, **when** I choose 1 to 5 stars and submit,
  **then** the rating is saved and the driver's average updates.

## Driver stories

### US-09 Go online / offline (Must)
As a driver, I want to switch online and offline so that I only get requests when I'm working.
- **Given** I am logged in as a driver, **when** I switch to Online,
  **then** I can be matched; **when** I switch to Offline, **then** I get no new requests.

### US-10 Driver sees the assigned ride (Must)
As a driver, I want to see the pickup, drop-off and fare of the ride assigned to me so that I know what the trip pays before I start driving.
- **Given** I am online and a passenger nearby books, **when** the system assigns the ride to me,
  **then** I see the pickup, drop-off and fare.

### US-11 Update trip status (Must)
As a driver, I want simple buttons for each trip stage so that the passenger is kept informed.
- **Given** a ride is assigned to me, **when** I press "Arrived", "Start trip" and "Complete" in order,
  **then** the ride status changes each time and the passenger sees it.

## Admin stories

### US-12 See system totals (Must)
As an admin, I want a dashboard with totals so that I can monitor the service.
- **Given** I log in as admin, **when** the dashboard loads,
  **then** I see total users, online drivers, active rides and total revenue.

### US-13 Suspend a user (Should)
As an admin, I want to suspend a user so that I can stop abuse.
- **Given** I am on the users list, **when** I click "Suspend" on a user,
  **then** that user can no longer log in until reactivated.

## Not in v1.0

### US-14 Share trip with a friend (Won't, v1.0)
Raised as a safety wish (survey Q7) but out of scope for the 5-day build. Kept for a later version.
