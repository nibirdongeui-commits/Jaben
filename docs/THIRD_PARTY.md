# Third-party code and libraries

| Version | Date | Author | Change |
|---|---|---|---|
| 1.0 | 2026-12-01 | Nibir | First list (Bootstrap, Leaflet, OSM, Chart.js, Haversine, PHP manual, IEEE outlines) |
| 1.1 | 2026-12-04 | Shakib | CARTO basemaps row |
| 1.2 | 2026-12-05 | Nafez | License audit for release v1.0: CARTO now on both maps, Postman, GCC/MinGW, compliance column |

Every library, template or copied snippet used in Jaben is listed here.
Copied snippets also have a source comment above them in the code.

| Name | Version | License | Source | Used in |
|---|---|---|---|---|
| Bootstrap | 5.3 | MIT | https://getbootstrap.com | public/ (layout, forms) |
| Leaflet | 1.9 | BSD-2-Clause | https://leafletjs.com | public/ (passenger and driver maps) |
| OpenStreetMap tiles | n/a | ODbL (attribution required) | https://www.openstreetmap.org/copyright | public/ (map tiles) |
| CARTO basemaps (Voyager) | n/a | CARTO terms, attribution required ("© CARTO, © OpenStreetMap contributors") | https://carto.com/basemaps/ | public/assets/js/booking.js, public/assets/js/driver.js (map tiles) |
| Chart.js | 4 | MIT | https://www.chartjs.org | public/admin/ (charts) |
| Haversine formula | n/a | Public domain (math) | https://en.wikipedia.org/wiki/Haversine_formula | engine/src/ (distance) |
| PHP manual examples (PDO, password_hash, sessions) | PHP 8 | CC BY 3.0 | https://www.php.net/manual/ | api/config/, api/auth/ |
| Postman / newman | 11 / 6 | Apache-2.0 (newman); Postman app free tier | https://www.postman.com | tests/postman/ (API tests; tool only, not shipped) |
| GCC / G++ / MinGW-w64 | 13 | GPL-3.0 with GCC Runtime Library Exception | https://gcc.gnu.org, https://www.mingw-w64.org | engine/ (compiler only; the exception lets us ship our own binaries under any terms) |
| IEEE 830 / 1016 / 829 outlines | n/a | Section headings only | IEEE standards | docs/SRS.md, docs/SDD.md, docs/TEST_PLAN.md |

## License audit for v1.0 (2026-12-05)
| Component | What the license asks | How Jaben meets it |
|---|---|---|
| Bootstrap, Chart.js (MIT) | Keep the copyright and license notice | Loaded from the jsDelivr CDN with their notice inside the file; listed here |
| Leaflet (BSD-2-Clause) | Keep the copyright notice | Loaded from unpkg with its notice; Leaflet credit is shown in the map corner |
| OpenStreetMap data (ODbL) | Show "© OpenStreetMap contributors" | Shown in the map attribution on both map pages |
| CARTO basemaps | Show "© CARTO" and use a key within free-tier limits | Shown in the map attribution; student key, low traffic demo |
| PHP manual examples (CC BY 3.0) | Credit the source | Source comments in `api/config/` and `api/auth/`; listed here |
| GCC / MinGW (GPL + runtime exception) | Nothing for programs we compile | Only used as a build tool |

No GPL code is copied into Jaben, so the team is free to choose a license for its own code.

## How to add an entry
Add a row in the same PR that adds the borrowed code. Say what was copied and where.

## AI assistance
Parts of the documentation and code drafts were prepared with help from an AI assistant
and then reviewed and edited by the team.
