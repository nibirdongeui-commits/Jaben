# UI Style Guide

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Shakib | First draft |

Applies to every page in `public/` (passenger, driver and admin).

## Libraries
| Library | Version | License | Use |
|---|---|---|---|
| Bootstrap | 5.3 | MIT | Layout, buttons, forms, cards |
| Leaflet | 1.9 | BSD-2 | Maps |
| OpenStreetMap tiles | - | ODbL (attribution required) | Map images |
| Chart.js | 4 | MIT | Admin chart |
All listed in docs/THIRD_PARTY.md.

## Colours
| Name | Hex | Use |
|---|---|---|
| Primary (Jaben green) | `#1B8A5A` | Main buttons, header, active step |
| Dark | `#1F2933` | Text |
| Light background | `#F5F7FA` | Page background |
| Warning | `#F0A202` | Surge notice |
| Danger | `#D64545` | Cancel button, error messages |
| Muted | `#7B8794` | Disabled buttons, hints |

## Text
- Font: system font stack from Bootstrap (no download needed).
- Page title 24 px bold, section title 18 px bold, body 16 px.
- Money: always `৳ 167.70` (taka sign, space, 2 decimals) (NFR-USE-02).

## Buttons
| Button | Bootstrap class | Example |
|---|---|---|
| Main action | `btn btn-success` (primary colour) | Book, Log in, Arrived |
| Secondary | `btn btn-outline-secondary` | Clear points |
| Dangerous | `btn btn-danger` | Cancel ride, Suspend |
| Not allowed yet | `disabled` | Start trip before Arrived |
One main button per screen. Buttons are at least 44 px tall so they're easy to tap.

## Messages
- Errors: red Bootstrap `alert alert-danger` above the form, in plain words ("Invalid email or password").
- Success: green `alert alert-success`, disappears after 3 seconds.
- Waiting: Bootstrap spinner + short text ("Finding a driver...").

## Layout
- Header bar on every page: "JABEN", user name, Log out.
- Desktop: map left (about 2/3), panel right (1/3). Phone (under 768 px): panel under the map.
- Maps always show "© OpenStreetMap contributors" at the bottom.
