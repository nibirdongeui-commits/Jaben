# SRS Core Sections (draft for SRS v1.0)

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-01 | Nibir | Introduction, overall description, core FRs |

## 1. Introduction
### 1.1 Purpose
This document specifies the requirements of Jaben, a ride-hailing web application, for the
team, the course instructor and testers.
### 1.2 Scope
Jaben lets passengers get a fare estimate and book a ride, matches them with a nearby driver,
tracks the trip until completion, and lets an admin monitor users, rides and revenue.
Payment processing, a mobile app and real GPS tracking are out of scope for v1.0.
### 1.3 Definitions
| Term | Meaning |
|---|---|
| Passenger | Registered user who books rides |
| Driver | Registered user who accepts and completes rides |
| Admin | Staff user who monitors the system |
| Fare engine | C program that calculates the fare |
| Matcher | C++ program that selects the best nearby driver |
| FR / NFR | Functional / non-functional requirement |
### 1.4 References
- IEEE 830-1998 Recommended Practice for SRS
- docs/PROJECT_PLAN.md
- docs/requirements/interview-01.md

## 2. Overall description
### 2.1 Product perspective
A three-tier web system: browser UI (HTML/CSS/JS) → PHP 8 REST API → MySQL database.
The API calls a C fare engine and a C++ matcher as command-line programs.
### 2.2 User classes
| Class | Description | Frequency |
|---|---|---|
| Passenger | Students and commuters, basic smartphone/PC skills | Daily |
| Driver | Vehicle owners, uses dashboard while on duty | Daily, long sessions |
| Admin | Team operator | Occasional |
### 2.3 Operating environment
Windows 10/11 or Linux, XAMPP (Apache, PHP 8, MySQL 8), current Chrome/Edge/Firefox.
### 2.4 Constraints
- Must run locally on XAMPP for the demo; no paid services.
- Five-day development schedule, four developers.
- Map tiles from OpenStreetMap with attribution.
### 2.5 Assumptions
- Driver location is entered or simulated, not real GPS.
- Payment is cash and recorded as a fare amount only.