
# Admin Dashboard Wireframe

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-03 | Nafez | First draft for design review |

## 1. Purpose

This wireframe describes the proposed administrator dashboard for the ride-booking system. It provides an overview of rides, passengers, drivers, and ride activity.

## 2. Admin Dashboard Layout

```text
+--------------------------------------------------------------+
|                    RIDE BOOKING SYSTEM                       |
|  Admin Dashboard                         Admin | Logout      |
+--------------------------------------------------------------+
|                                                              |
|  SIDEBAR                    MAIN DASHBOARD                    |
|  +------------------+      +------------------------------+  |
|  | Dashboard        |      | Dashboard Overview           |  |
|  |                  |      +------------------------------+  |
|  | Manage Rides     |      | Total Rides  | Active Rides  |  |
|  | Manage Drivers   |      |     120      |      15       |  |
|  | Manage Passengers|      +------------------------------+  |
|  | Reports          |      | Completed    | Cancelled      |  |
|  | Settings         |      |     90       |      15       |  |
|  +------------------+      +------------------------------+  |
|                                                              |
|                            Recent Ride Requests               |
|  +--------------------------------------------------------+  |
|  | Ride ID | Passenger | Driver | Status      | Action    |  |
|  |---------|-----------|--------|-------------|-----------|  |
|  | 001     | User A    | Driver1| MATCHED     | View      |  |
|  | 002     | User B    | Driver2| IN_PROGRESS| View      |  |
|  | 003     | User C    |   -    | REQUESTED   | View      |  |
|  | 004     | User D    | Driver3| COMPLETED   | View      |  |
|  +--------------------------------------------------------+  |
|                                                              |
|                     [ View All Rides ]                       |
+--------------------------------------------------------------+
```

## 3. Dashboard Components

| Component | Description |
|---|---|
| Dashboard Overview | Displays a summary of system activity |
| Total Rides | Shows the total number of ride requests |
| Active Rides | Shows rides currently being processed |
| Completed Rides | Shows successfully completed rides |
| Cancelled Rides | Shows cancelled ride requests |
| Manage Rides | Allows administrators to view ride records |
| Manage Drivers | Provides access to driver information |
| Manage Passengers | Provides access to passenger information |
| Reports | Displays system activity reports |
| Logout | Ends the administrator session |

## 4. Ride Management Screen

The administrator should be able to view ride records and their current statuses.

| Ride Status | Meaning |
|---|---|
| REQUESTED | A passenger has requested a ride |
| MATCHED | A driver has been assigned |
| DRIVER_ARRIVED | The driver has arrived |
| IN_PROGRESS | The ride is ongoing |
| COMPLETED | The ride has finished |
| CANCELLED | The ride has been cancelled |

## 5. Design Notes

- The dashboard should have simple and clear navigation.
- Summary cards should display important ride statistics.
- Ride records should be displayed in a readable table.
- Administrators should be able to open individual ride details.
- The interface should be responsive and easy to use.
- Only authorized administrators should access the dashboard.

## 6. Requirements Supported

This wireframe supports the administration and monitoring of ride activity. It provides a visual reference for dashboard navigation, ride management, and status monitoring during system design and implementation.
