# Architecture

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Nibir | First draft for the design review |

Covers course template section 5 (architectural views and patterns) and supports NFR-PERF-01,
NFR-SEC-01 to NFR-SEC-04, NFR-PORT-01 and NFR-MAIN-01.

## 1. Overview
Jaben is a **three-tier client-server web system** with a native compute engine beside the API.

```mermaid
flowchart LR
    subgraph Client["Tier 1: Presentation (browser)"]
        P[Passenger pages]
        D[Driver dashboard]
        A[Admin dashboard]
    end
    subgraph Server["Tier 2: Application (Apache + PHP 8)"]
        API[REST API<br/>api/auth, api/passenger,<br/>api/driver, api/admin]
        CFG[api/config<br/>db, response, auth_guard, engine]
    end
    subgraph Engine["Native engine (C / C++)"]
        F[fare_calculator]
        M[driver_matcher]
    end
    subgraph Data["Tier 3: Data"]
        DB[(MySQL 8<br/>jaben_db)]
    end
    OSM[OpenStreetMap tiles]

    P -- "fetch() JSON over HTTP" --> API
    D -- "fetch() JSON" --> API
    A -- "fetch() JSON" --> API
    API --> CFG
    CFG -- "PDO prepared statements" --> DB
    CFG -- "shell_exec + escapeshellarg<br/>JSON on stdout" --> F
    CFG -- "CSV file in, JSON out" --> M
    P -- "map tiles" --> OSM
    D -- "map tiles" --> OSM
```

## 2. Components
| Component | Folder | Responsibility | Owner |
|---|---|---|---|
| Passenger UI | `public/passenger/` | Login, map, fare estimate, booking, trip status, rating | Shakib |
| Driver UI | `public/driver/` | Online switch, location, current ride, status buttons | Shakib |
| Admin UI | `public/admin/` | KPI cards, users table, chart | Nafez |
| Shared front-end | `public/assets/` | Bootstrap layout, `api.js` fetch wrapper | Shakib |
| Auth API | `api/auth/` | Register, login, logout, sessions | Rakib |
| Passenger API | `api/passenger/` | Estimate, book, status, cancel, rate | Rakib |
| Driver API | `api/driver/` | Online, location, current ride, status | Rakib |
| Admin API | `api/admin/` | Stats, suspend/activate users | Nafez |
| Config | `api/config/` | DB connection, JSON response, role guard, engine runner | Rakib |
| Engine | `engine/` | Fare calculation (C), driver matching (C++) | Rakib |
| Database | `database/schema.sql` | Tables, keys, seed data | Nibir |

## 3. The four architectural views (4+1 model)

### 3.1 Logical view (what the system is made of)
The main objects are User (with Passenger, Driver and Admin roles), Ride, FareRule and Rating.
See `class-diagram.md` for the class diagram and `erd.md` for how they are stored.

### 3.2 Process view (what happens at runtime)
- Each HTTP request is handled by one PHP script, start to finish (no background workers).
- The PHP script starts the engine as a short-lived process, waits for one line of JSON, and
  continues. The engine never talks to the database.
- The browser checks trip status every 3 seconds (polling) instead of using push messages,
  which keeps the server simple on XAMPP.
- The session (PHP `$_SESSION`) holds user_id, role and driver_id between requests.
See `sequence-book-ride.md` for the two main runtime flows.

### 3.3 Development view (how the code is organised)
```
Jaben/
├── public/      front-end (HTML, CSS, JS) - one folder per role
├── api/         PHP REST API - one folder per role + config/
├── engine/      C/C++ source, tests, build scripts, bin/
├── database/    schema.sql (tables + seed data)
└── docs/        plan, requirements, design, tests, meetings
```
Rules: one branch per task from `develop`, PR review before merge, Conventional Commits
(see CONTRIBUTING.md). Engine logic files are separate from their command-line wrappers so
they can be unit tested (NFR-MAIN-01).

### 3.4 Physical view (what runs where)
```mermaid
flowchart TB
    subgraph Laptop["Demo laptop (Windows 10/11 or Linux)"]
        BR[Web browser<br/>passenger + driver + admin tabs]
        subgraph XAMPP
            AP[Apache + PHP 8]
            MY[(MySQL 8)]
        end
        EX[engine/bin/*.exe]
    end
    BR -- "http://localhost/Jaben" --> AP
    AP --> MY
    AP --> EX
```
Everything runs on one machine for the demo (NFR-PORT-01). Free hosting is not used because it
cannot run the C/C++ programs.

### 3.5 Scenarios (+1)
The views are checked against the main use cases "Book ride" and "Complete trip"
(see `use-cases.md` by Shakib).

## 4. Architectural patterns
| Pattern | Where | Why it fits |
|---|---|---|
| **Layered (3-tier)** | UI → API → database | Each layer can change on its own; the UI never touches SQL. Supports maintainability. |
| **Client-server** | Browser ↔ PHP API | Many clients (passenger, driver, admin) share one server and one database. |
| **REST + JSON** | All API endpoints | One simple format for every page; easy to test in Postman. |
| **Pipe and filter** | PHP → engine → PHP | Engine takes text in and gives JSON out; can be tested alone and replaced without touching PHP. |

## 5. How the design meets the NFRs
| NFR | Design decision |
|---|---|
| NFR-PERF-01, NFR-PERF-02 | Heavy calculation in compiled C/C++; one DB query per step |
| NFR-SEC-01 | `password_hash` / `password_verify` in auth API |
| NFR-SEC-02 | All engine arguments pass through `escapeshellarg()` in `engine.php` |
| NFR-SEC-03 | PDO prepared statements only |
| NFR-SEC-04 | `auth_guard.php` `require_role()` at the top of every driver/admin endpoint |
| NFR-PORT-01, NFR-PORT-02 | XAMPP + static engine builds, Windows and Linux build scripts |
| NFR-MAIN-01 | Layers and engine logic in separate files |
