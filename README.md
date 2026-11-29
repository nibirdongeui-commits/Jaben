# Jaben? — Ride-Hailing Web Platform

**Jaben?** is a full-stack ride-hailing platform supporting passenger ride booking, automated driver matching, dynamic fare estimation, real-time trip lifecycle management, and administrative monitoring.

The backend is built as a decoupled JSON REST API so the current web application and a future Android client share the same server logic and database.

---

## System Architecture

```mermaid
flowchart LR
    Web["Web Frontend (HTML/CSS/JS)"] --> API["PHP 8 REST API (XAMPP)"]
    Android["Future Android App"] -.-> API
    API --> MySQL[("MySQL Database")]
    API --> CEngine["fare_calculator.exe (C)"]
    API --> CppEngine["driver_matcher.exe (C++)"]
```

---

## Team Role Distribution (4 Members)

| Member | Role | Assigned Modules | Git Branch |
| :--- | :--- | :--- | :--- |
| **Nibir (Team Lead)** | System Architect & Backend Core | Repo management, MySQL schema, Auth & Trip Lifecycle APIs, PHP-to-C/C++ integration | `develop` / `feature/nibir-core-api` |
| **Member 2** | Native Compute Engine Developer | Fare & surge calculation (`C`), Haversine driver matching (`C++`), CLI unit tests | `feature/m2-native-engine` |
| **Member 3** | Passenger & Driver Frontend | Login/Register UI, Passenger map booking, live trip polling, Driver dashboard | `feature/m3-user-ui` |
| **Member 4** | Admin Portal, QA & Documentation | Admin monitoring dashboard, SRS/SDD/API docs maintenance, API & E2E test reports | `feature/m4-admin-docs` |

---

## Repository Structure

```text
Jaben/
├── docs/               # SRS, SDD, API contracts, and Test Reports (updated iteratively)
├── database/           # MySQL schema and seed data (schema.sql)
├── engine/
│   ├── src/            # C and C++ source files
│   └── bin/            # Compiled Windows executables invoked by PHP
├── api/
│   ├── config/         # Database PDO connection and JSON response helpers
│   ├── auth/           # Registration, login, and logout endpoints
│   ├── passenger/      # Fare estimation, ride booking, status polling, ratings
│   ├── driver/         # Availability toggle, GPS updates, ride acceptance, trip stages
│   └── admin/          # System metrics, live trips, user status management
└── public/
    ├── assets/         # Shared CSS and Fetch API wrappers
    ├── passenger/      # Passenger booking and trip tracking interface
    ├── driver/         # Driver dispatch and trip execution console
    └── admin/          # Administrative monitoring portal
```

---

## Local Setup (XAMPP)

1. Clone this repository into `C:\xampp\htdocs\Jaben`.
2. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`, go to **Import**, and execute `database/schema.sql`.
4. Access the application at `http://localhost/Jaben/public/`.

---

## Git Branching Workflow

1. `main` holds stable, verified milestone releases only.
2. `develop` is the active integration branch.
3. Every member creates a feature branch from `develop`:
   ```bash
   git checkout develop
   git pull origin develop
   git checkout -b feature/<member>-<task>
   ```
4. Open a Pull Request into `develop` once a module is tested locally.