# Activity Diagram: Passenger Books a Ride

| Version | Date | Author | Change |
|---|---|---|---|
| 0.1 | 2026-12-02 | Shakib | First draft for the design review |

Covers US-02, US-04, US-05 and use case UC-04 (use-cases.md). Rounded boxes are actions,
diamonds are decisions.

```mermaid
flowchart TD
    S((Start)) --> L[Passenger logs in]
    L --> A{Active ride already?}
    A -- Yes --> T[Open trip status page]
    T --> E((End))
    A -- No --> P[Click pickup on map]
    P --> D[Click drop-off on map]
    D --> F[System calculates fare]
    F --> SG{Surge above 1.0?}
    SG -- Yes --> SW[Show fare, breakdown and surge warning]
    SG -- No --> SH[Show fare and breakdown]
    SW --> B{Passenger clicks Book?}
    SH --> B
    B -- "No, change points" --> P
    B -- Yes --> R[System saves ride as REQUESTED]
    R --> M[Matching engine looks for drivers within 5 km]
    M --> FD{Driver found?}
    FD -- No --> NC[Ride set to CANCELLED]
    NC --> NM[Show 'No driver found, try again']
    NM --> TA{Try again?}
    TA -- Yes --> P
    TA -- No --> E
    FD -- Yes --> MA[Ride set to MATCHED]
    MA --> SD[Show driver name, plate, rating, ETA]
    SD --> T
```

**Click count check (NFR-USE-01, 4 clicks or fewer after login):** pickup (1), drop-off (2),
Book (3). The fare appears on its own, so booking takes **3 clicks**.
