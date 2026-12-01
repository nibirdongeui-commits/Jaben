# Jaben Project Plan

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-01 | Nibir | First version after kickoff |

## 1. Purpose and scope
Jaben is a ride-hailing web application for a Software Engineering course.
Passengers book rides and see a fare estimate, drivers accept and complete trips,
and an admin monitors users, rides and revenue. A C fare calculator and a C++
driver matcher form the engine.

In scope for v1.0: registration and login, fare estimate, booking, driver matching,
trip status, rating, driver dashboard, admin dashboard.
Out of scope: online payment, mobile app, real GPS tracking, deployment to a public server.

## 2. SDLC model
Incremental waterfall with prototyping.
- Fixed 5-day deadline and stable requirements suit a plan-driven model.
- Requirements and design are reviewed and baselined before coding.
- The existing code is tagged `v0.1-prototype`: an early feasibility prototype
  that proved the engine and auth approach. It is reused and reworked through this process.

## 3. Team and roles
| Member | Role | Owns (parent issues) |
|---|---|---|
| Nibir | Team lead, requirements and design | Planning, Requirements, Design |
| Rakib | Engine and backend developer | Backend, Engine + driver backend |
| Shakib | UI/UX and frontend developer | Frontend |
| Nafez | QA, documentation, admin portal | Admin + testing, Documentation + release |

## 4. Schedule
| Day | Date | Phase | Gate |
|---|---|---|---|
| 1 | Tue Dec 1 | Planning + requirements | Requirements review, SRS v1.0 |
| 2 | Wed Dec 2 | Design | Design review, SDD v1.0 |
| 3 | Thu Dec 3 | Implementation 1 | Core PRs merged |
| 4 | Fri Dec 4 | Implementation 2 + testing | Code freeze 9 PM |
| 5 | Sat Dec 5 | Release + documentation | v1.0 tag, demo |

## 5. Tools
GitHub (issues, sub-issues, project board, pull requests), VS Code, XAMPP (PHP 8, MySQL),
GCC/G++, draw.io for UML, Google Forms for the survey, Postman for API tests.

## 6. Risks
| Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|
| XAMPP or PHP setup differs between members | Medium | Medium | One setup guide in README; test on one machine first |
| A member is unavailable for a day | Medium | High | Daily stand-up; any member can take over a sub-issue from the board |
| Engine does not compile on a member's PC | Medium | Medium | Build scripts for Windows and Linux; prebuilt binary kept out of git |
| Scope too large for 5 days | High | High | MoSCoW priorities in the SRS; "Could" items dropped first |
| Merge conflicts near the deadline | Medium | Medium | Small PRs, fixed merge order, code freeze Fri 9 PM |

## 7. Communication
- Group chat for daily coordination; GitHub issues and PR comments for technical decisions.
- Daily stand-up (15 min): done, next, blockers. Minutes in `docs/meetings/`.
- Review meetings: requirements review (Day 1), design review (Day 2).

## 8. Quality
- Every PR is reviewed by one other member before merge.
- Requirements are traceable from the SRS to design, code and tests (`docs/TRACEABILITY.md`).
- Change requests are raised as `change-request` issues and update SRS/SDD versions.