# Jaben: Software Engineering Project Documentation

Course: Software Engineering 502098-002/3, Department of Intelligence Computing
Project title: Jaben, a ride hailing system for Dhaka
Submitted to: [Instructor name]
Date: December 2026

> Status: OUTLINE (started Day 3). Each section lists where the material already is in the repo.
> Write every answer in your own words, then delete the "Sources" and "To write" lines before submission.

## Project team
| Role | Student name | Student ID | Industry equivalent | Responsibility in Jaben |
|---|---|---|---|---|
| Product Owner / Analyst | [Name] | [ID] | | Requirements, user stories, stakeholder interview |
| ScrumMaster / Developer | [Name] | [ID] | | Daily coordination, unblocking, backend code |
| Lead Architect / Developer | [Name] | [ID] | | Architecture, database, engine design |
| QA Lead / Developer | [Name] | [ID] | | Test plan, CI/CD, configuration management |

To write: agree as a team who holds which role (Nibir, Rakib, Shakib, Nafez).

## 1. Executive Summary & Business Vision (Chapter 1)
### 1.1 System vision
Sources: `README.md`, `docs/requirements/interview-01.md`, `docs/SRS.md` section 1.
To write: one paragraph. Problem, who it serves (passengers, drivers, admin), value.
### 1.2 Product type
To write: generic or customized product, and why.

## 2. Software Process & Agile Methodology (Chapters 2 & 3)
### 2.1 Process model
Sources: `docs/PROJECT_PLAN.md` (5-day plan: requirements, design, two implementation days, testing and release).
To write: name the model you used and justify it.
### 2.2 Agile practices
Sources: `docs/requirements/user-stories.md`, GitHub issues and sub-issues, tags `v0.1-prototype`, `srs-v1.0`, `sdd-v1.0`.
To write: user stories, frequent releases (tags), test-first work on the engine (`engine/tests/`), pair review on every PR.
### 2.3 Team organization
Sources: `docs/meetings/`, the PR table in `docs/PROJECT_PLAN.md`.
To write: how you coordinated each day, who reviewed whom, who merged.

## 3. Requirements Engineering (Chapter 4)
### 3.1 User requirements
Sources: `docs/requirements/user-stories.md`, `docs/requirements/personas.md`, `docs/requirements/survey-results.md`.
### 3.2 System requirements
Sources: `docs/SRS.md` (FR-AUTH, FR-FARE, FR-MATCH, FR-SURGE, FR-DRI, FR-ADM ...; NFRs).
To write: a short table of key FRs, then NFRs grouped as dependability, security, efficiency, maintainability.

## 4. System Modeling (Chapter 5)
### 4.1 Context and interaction
Sources: `docs/design/use-cases.md`, `docs/design/sequence-book-ride.md`.
To write: system boundary, actors, and the book-a-ride sequence diagram.
### 4.2 Structural model
Sources: `docs/design/class-diagram.md`, `docs/design/erd.md`.

## 5. Architectural Design (Chapter 6)
### 5.1 Architectural views (4+1)
Sources: `docs/design/architecture.md`, `docs/SDD.md`.
| View | What to show for Jaben |
|---|---|
| Logical | Main abstractions: User, Driver, Ride, FareRule, Rating |
| Process | Browser → PHP request → MySQL; PHP starts `fare_calculator` / `driver_matcher` as a child process per request |
| Development | Folders: `public/`, `api/`, `engine/`, `database/`, `docs/`, `tests/` |
| Physical | One XAMPP machine (Apache + PHP + MySQL + engine binaries), browser on the same or another computer |
To write: one diagram or paragraph per view.
### 5.2 Architectural patterns
To write: layered and client-server (browser / REST API / database), pipe-and-filter style call to the engine. Tie each to an NFR.

## 6. Design, Implementation & Reuse (Chapter 7)
### 6.1 Object-oriented design
Sources: `docs/design/class-diagram.md`, `engine/src/matcher.hpp` (Driver, MatchResult), `api/config/` helpers.
### 6.2 Reuse and open source
Sources: `docs/THIRD_PARTY.md`.
### 6.3 License management
Sources: `docs/THIRD_PARTY.md` (MIT, BSD-2-Clause, ODbL attribution).
To write: how each license's terms are met (notices kept, OSM attribution shown on the map).
### 6.4 Configuration management
Sources: `CONTRIBUTING.md`, branch list on GitHub, PR history.
To write: `develop` as the main branch, one feature branch per person, PR + review + merge commit, tags, how conflicts were solved.

## 7. Software Testing & Validation (Chapter 8)
### 7.1 Development testing
Sources: `engine/tests/test_engine.cpp`, `docs/ENGINE_TEST_REPORT.md`, `tests/postman/`, `docs/TEST_PLAN.md`, `docs/TEST_CASES.md`.
### 7.2 Quality management
Sources: PR review comments, `.github/workflows/ci.yml`, `docs/INTEGRATION_CHECKLIST.md`.
To write: code review rule (one reviewer per PR), CI on every PR, integration checks after each merge.

## 8. Software Evolution & Maintenance (Chapter 9)
### 8.1 Refactoring strategy
To write: real examples from this project, e.g. the fare engine split into `calculate_fare_parts` with the same total (tests F11, F12 prove behaviour did not change); shared PHP helpers moved into `api/config/`.
### 8.2 Future handoff plan
To write: list `README.md`, `database/schema.sql`, `engine/build.sh` / `build.bat`, `.github/workflows/ci.yml`, `docs/SRS.md`, `docs/SDD.md`, `docs/API_DOCS.md`, `docs/TEST_PLAN.md`, `CONTRIBUTING.md`, and what a new team would change to scale (hosting that can run the engine, HTTPS, real maps routing).

## Appendix: tools used
To write: GitHub (issues, PRs, Actions), VS Code, XAMPP, Postman, Mermaid for diagrams.
