# Team A2 — Events & Calendar

**Section:** 1 · **Team members:** 4

## Your module
Keep track of upcoming events, workshops, and important dates.

## Minimum features
- Browse/filter events by date and type
- Create/update/archive events
- Share stable event IDs with B1

## Required views
- Upcoming events view
- Events calendar or date grouping
- Event details + management

## Primary data
- Table(s): `events`
- Proposed fields: `id, title, description, event_type, start_at, end_at, location, capacity, club_id, status`
- Dependency: B1 registration references events.id; optional A3 club_id

See the complete step-by-step Team Brief in `docs/Team_Briefs` and the shared project specification. This folder contains an **HTML/CSS-only placeholder**, not a finished implementation.
