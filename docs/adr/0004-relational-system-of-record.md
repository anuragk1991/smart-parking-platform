# ADR 0004: Use PostgreSQL as the transactional system of record

- Status: Accepted
- Date: 2026-12-30

## Context

Parking allocation, active sessions and payment state require transactional consistency, relational constraints and reliable concurrent updates.

## Decision

Use PostgreSQL for transactional domain data. Use Redis for cache and queue transport, not as the authoritative store for parking capacity or active allocations.

## Consequences

- Database constraints can enforce invariants independently of application code.
- PostgreSQL-specific integration tests are part of the delivery pipeline.
- Read projections may be introduced for dashboards without changing write ownership.
