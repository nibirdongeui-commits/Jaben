# Third-party code and libraries

Every library, template or copied snippet used in Jaben is listed here.
Copied snippets also have a source comment above them in the code.

| Name | Version | License | Source | Used in |
|---|---|---|---|---|
| Bootstrap | 5.3 | MIT | https://getbootstrap.com | public/ (layout, forms) |
| Leaflet | 1.9 | BSD-2-Clause | https://leafletjs.com | public/ (booking map) |
| OpenStreetMap tiles | n/a | ODbL (attribution required) | https://www.openstreetmap.org/copyright | public/ (map tiles) |
| CARTO basemaps (Voyager) | n/a | CARTO terms, attribution required ("© CARTO, © OpenStreetMap contributors") | https://carto.com/basemaps/ | public/assets/js/booking.js (map tiles) |
| Chart.js | 4 | MIT | https://www.chartjs.org | public/admin/ (charts) |
| Haversine formula | n/a | Public domain (math) | https://en.wikipedia.org/wiki/Haversine_formula | engine/src/ (distance) |
| PHP manual examples (PDO, password_hash, sessions) | PHP 8 | CC BY 3.0 | https://www.php.net/manual/ | api/config/, api/auth/ |
| IEEE 830 / 1016 / 829 outlines | n/a | Section headings only | IEEE standards | docs/SRS.md, docs/SDD.md, docs/TEST_PLAN.md |

## How to add an entry
Add a row in the same PR that adds the borrowed code. Say what was copied and where.

## AI assistance
Parts of the documentation and code drafts were prepared with help from an AI assistant
and then reviewed and edited by the team.
