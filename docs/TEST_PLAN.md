
# Jaben Ride Booking System — Test Plan

| Version | Date | Author | Status |
|---|---|---|---|
| 1.0 | 2026-12-03 | Nafez | Initial test plan |

## 1. Introduction

### 1.1 Purpose

This document defines the testing approach for the Jaben ride-booking system. It describes the testing scope, objectives, methods, environment, responsibilities, and completion criteria.

### 1.2 System Overview

Jaben is an urban ride-booking system that connects passengers with nearby available drivers. It provides fare estimation, automated driver matching, trip status updates, ratings, and administrative monitoring.

### 1.3 References

- Software Requirements Specification (SRS)
- Project architecture and design documentation
- Database schema
- API specification
- Project kickoff meeting minutes

## 2. Test Objectives

The objectives are to:

- Verify that all functional requirements work correctly.
- Verify passenger and driver registration and authentication.
- Test ride booking, cancellation, and trip status updates.
- Verify fare calculation and driver matching.
- Test administrative monitoring and account management.
- Check security, performance, and API response requirements.
- Identify and document defects before release.

## 3. Scope of Testing

### 3.1 Features to Be Tested


| Area | Requirements | Testing Focus |
|---|---|---|
| Authentication | FR-AUTH-01 to FR-AUTH-04 | Registration, login, logout, passwords |
| Passenger | FR-PAS-01 to FR-PAS-08 | Maps, estimates, booking, ratings |
| Driver | FR-DRI-01, FR-DRI-03, FR-DRI-04 | Availability, assigned rides, trip updates |
| Fare | FR-FARE-01 to FR-FARE-06 | Fare calculation and breakdown |
| Surge | FR-SURGE-01 to FR-SURGE-03 | Surge validation and display |
| Matching | FR-MATCH-01 to FR-MATCH-08 | Distance, rating, matching |
| Administration | FR-ADM-01 to FR-ADM-03 | Dashboard, account management |
| Security | NFR-SEC-01 to NFR-SEC-04 | Password security, SQL, authorization |
| Performance | NFR-PERF-01, NFR-PERF-02 | Response time, engine tests |
| Reliability | NFR-REL-01, NFR-REL-02 | Consistency and test results |
| Portability | NFR-PORT-01, NFR-PORT-02 | Windows/Linux compatibility |

### 3.2 Features Not Covered

- Native Android application testing beyond API compatibility.
- External payment gateway integration unless implemented.
- Third-party map provider internal functionality.
- Production infrastructure and load testing beyond the defined project environment.

## 4. Test Strategy

### 4.1 Unit Testing

Individual functions and modules will be tested independently.

Examples:
- Fare calculation functions.
- Haversine distance calculation.
- Driver matching score.
- Input validation.
- Account authentication logic.

### 4.2 Integration Testing

Testing will verify that connected components work together.

Examples:
- PHP backend communicating with the database.
- PHP backend executing C and C++ binaries.
- Passenger booking connected to driver matching.
- Driver trip updates reflected in passenger status.
- API responses returned in JSON format.

### 4.3 System Testing

The complete system will be tested using realistic user workflows.

Examples:
- Passenger registers, logs in, and requests a ride.
- Driver becomes online and receives a matched request.
- Driver completes a trip.
- Passenger submits a driver rating.
- Administrator views system statistics.

### 4.4 Acceptance Testing

The team will verify that the implemented system satisfies the requirements documented in the SRS.

## 5. Test Environment

| Item | Environment |
|---|---|
| Operating System | Linux / Windows development environment |
| Backend | PHP |
| Database | MySQL |
| Database Access | PDO |
| Fare Engine | Compiled C binary |
| Matching Engine | Compiled C++ binary |
| API Format | HTTP with JSON responses |
| Browser | Chrome or equivalent modern browser |
| Testing Tools | PHPUnit or manual test scripts, Postman, terminal |

The actual environment may vary depending on the development machine.

## 6. Test Data

Test data will include:

- Valid passenger accounts.
- Valid driver accounts with license and vehicle details.
- Invalid email addresses and duplicate accounts.
- Suspended and active accounts.
- Drivers inside and outside the 5 km matching radius.
- Different driver ratings.
- Different pickup and drop-off coordinates.
- Valid and invalid ride status transitions.
- Fare calculation inputs with different distances, durations, and surge values.

All test accounts should use non-production data.

## 7. Entry Criteria

Testing can begin when:

- The relevant feature has been implemented.
- The required database tables are available.
- The development environment is configured.
- Required C and C++ binaries can be compiled.
- Test data is prepared.
- The feature is available for testing.

## 8. Exit Criteria

Testing is considered complete when:

- All planned test cases have been executed.
- All critical and high-priority defects are resolved or formally reported.
- Functional requirements have been checked.
- Test results are documented.
- Remaining known issues are communicated to the team.

## 9. Defect Management

Each discovered defect should include:

| Field | Description |
|---|---|
| Defect ID | Unique defect identifier |
| Summary | Short description of the problem |
| Steps to Reproduce | Actions required to reproduce it |
| Expected Result | Correct expected behavior |
| Actual Result | Observed behavior |
| Severity | Critical, High, Medium, or Low |
| Status | Open, In Progress, Fixed, or Closed |
| Assigned To | Responsible team member |

## 10. Test Schedule

| Phase | Activity |
|---|---|
| Phase 1 | Review SRS and design documents |
| Phase 2 | Prepare test cases and test data |
| Phase 3 | Execute unit tests |
| Phase 4 | Execute integration tests |
| Phase 5 | Execute system tests |
| Phase 6 | Verify fixes and perform regression testing |
| Phase 7 | Prepare final test report |

The schedule will follow the project team's agreed development timeline.

## 11. Roles and Responsibilities

| Role | Responsibility |
|---|---|
| Test Planner | Prepare test plan and coordinate testing |
| Developers | Implement features and fix reported defects |
| Testers | Execute test cases and record results |
| Project Team | Review test results and confirm requirements |

## 12. Risks and Mitigation

| Risk | Impact | Mitigation |
|---|---|---|
| Incomplete requirements | Incorrect test coverage | Review the SRS before testing |
| Database connection failure | Testing interruption | Verify database configuration |
| C/C++ compilation errors | Engine tests blocked | Compile and test binaries early |
| Invalid test data | Incorrect results | Prepare and validate test data |
| Integration problems | Features may fail together | Perform integration testing early |
| Limited testing time | Some defects may remain | Prioritize critical requirements |

## 13. Test Deliverables

The testing process will produce:

- Test Plan (`docs/TEST_PLAN.md`)
- Test Cases (`docs/TEST_CASES.md`)
- Test execution results
- Defect reports
- Final Test Summary Report

## 14. Requirement Traceability

Test cases will be mapped to the functional and non-functional requirements in the SRS.

The traceability mapping will cover FR-01 through FR-16 and NFR-01 through NFR-03.

## 15. Approval

This test plan is an initial document for team review. It may be updated as implementation progresses and requirements are clarified.
