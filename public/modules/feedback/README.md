# Team B3 — Polls & Feedback

**Section:** 2 · **Team members:** 4

## Your module
Collect student opinions and feedback on events.

## Minimum features
- Create/update/close a poll
- Submit a demo vote and feedback
- Display aggregate results from DB

## Required views
- Active poll list + options
- Vote/feedback form
- Simple results summary

## Primary data
- Table(s): `polls, poll_options, votes, feedback`
- Proposed fields: `polls(id, title, status); poll_options(id, poll_id, label); votes(id, poll_id, option_id, demo_user_id); feedback(id, event_id, rating, comment)`
- Dependency: A2 events.id for event feedback if used

See the complete step-by-step Team Brief in `docs/Team_Briefs` and the shared project specification. This folder contains an **HTML/CSS-only placeholder**, not a finished implementation.
