# ADR 0002: PostgreSQL is authoritative for allocation

- Status: Accepted
- Date: 2026-12-30

## Context

Multiple entry gates may request spaces concurrently. A cache or distributed lock alone cannot guarantee that a space is allocated only once when requests race or processes fail.

## Decision

Use PostgreSQL transactions, row-level locks and database constraints to protect allocation invariants. Redis may support caching and queue processing but will not decide whether a space is available.

## Consequences

- Allocation decisions are made against committed database state.
- Transactions must remain short.
- Integration tests must exercise PostgreSQL rather than relying solely on SQLite.
- Database uniqueness constraints provide a final integrity boundary.
