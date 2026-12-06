
# Design Review Minutes

| Field | Details |
|---|---|
| Date | 2026-12-02 to 2026-12-04 |
| Format | Asynchronous review in GitHub pull requests |
| Chair | Nibir |
| Minutes | Nafez |
| Team | Nibir, Rakib, Shakib, Nafez |
| Documents reviewed | docs/design/* (PRs #26, #27, #28), docs/TEST_PLAN.md and docs/TEST_CASES.md (PR #30) |

## Questions asked for each file

- Does it match the SRS v1.0?
- Can we build and test from it?
- Is anything missing?

## Findings

| # | PR | Reviewer | Comment or finding | Decision | Fixed in |
|---|---|---|---|---|---|
| 1 | #26 | Rakib | Reviewed api-spec.md and erd.md. All 12 endpoints I build are there with methods, fields, responses and errors. Two small notes inline. ERD matches schema.sql. | API and ERD are consistent with the implementation design. | #26 |
| 2 | #26 | Rakib | Question: state-trip.md is not in the repo yet. Is it coming from Nafez's test-plan PR? | Include the trip state diagram in the test-plan PR. Rakib subsequently confirmed that it matches the allowed changes. | #30 |
| 3 | #26 | Rakib | The engine prints the fields flat, so estimate_fare.php will group them under breakdown. | Keep the engine output flat and group the fare breakdown in the PHP API response. | API integration |
| 4 | #27 | Nibir | Fare breakdown (FR-FARE-05) and the 1 to 5 rating rule (FR-MATCH-04) are clear, and the I/O contract matches the API spec. Approved. | Accept the engine design and command-line contract. | #27 |
| 5 | #28 | Nafez | No written review comment was returned by GitHub. | Review details require confirmation. | Pending confirmation |
| 6 | #30 | Shakib | Approved on 2026-12-03. No written review comment. | Test design approved. | #30 |
| 7 | #30 | Nibir | Test case IDs used FR-01..FR-16, while SRS v1.0 uses FR-AUTH, FR-PAS, FR-DRI, FR-FARE, FR-MATCH and FR-ADM identifiers, as reported in the team task instructions. | Renumber test cases to match the SRS. Nafez confirmed the correction in the PR conversation. | #30 |

## Review evidence

- [PR #26: Architecture, ERD, class diagram and API specification](https://github.com/nibirdongeui-commits/Jaben/pull/26)
- [PR #27: Engine design](https://github.com/nibirdongeui-commits/Jaben/pull/27)
- [PR #28: UI design and use cases](https://github.com/nibirdongeui-commits/Jaben/pull/28)
- [PR #30: Test plan and trip state design](https://github.com/nibirdongeui-commits/Jaben/pull/30)

## Additional integration action

PR #41 introduces CARTO basemaps. Shakib should document CARTO and the required attribution in docs/THIRD_PARTY.md and verify that any client-side key is intended for public use.

## Result

The SDD v1.0 has been assembled from the team design documents.

The consolidated SDD and traceability updates are submitted for Nibir's review under Issue #25.

Final acceptance and the sdd-v1.0 tag will be recorded after the SDD pull request is merged.

Any review details not available in GitHub must be confirmed by the relevant team member.
