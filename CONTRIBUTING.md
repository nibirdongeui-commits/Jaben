# Contributing to Jaben

## Workflow
1. Every task is a GitHub issue with a label, an assignee and the milestone `v1.0 Demo`.
2. Create a branch from `develop`, one per task:
   - `feature/<name>-<task>` for code
   - `docs/<name>-<doc>` for documents
   - `fix/<issue#>-<short>` for bugs
3. Commit small, logical changes. Push at least twice a day.
4. Open a pull request into `develop` using the template, with `Closes #<issue>`.
5. One other member reviews. The reviewer leaves at least one real comment; the author replies and fixes.
6. After approval, Nibir merges with "Create a merge commit" and deletes the branch.

## Commit messages
Conventional Commits, issue number at the end:
- `feat(api): add ride status endpoint (#14)`
- `fix(ui): correct fare display (#31)`
- `docs(requirements): add interview notes (#12)`

Types: feat, fix, docs, test, chore, refactor.

## Rules
- No direct pushes to `main` or `develop` (branch protection is on).
- Documents have a version table and go through PRs like code.
- Every borrowed library or snippet is listed in `docs/THIRD_PARTY.md`.
- Code freeze: Fri Dec 4, 9 PM. After that only `fix/` branches.