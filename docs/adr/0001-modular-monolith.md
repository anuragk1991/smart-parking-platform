# ADR 0001: Start with a modular monolith

- Status: Accepted
- Date: 2026-12-30

## Context

The platform has several related capabilities, including allocation, parking sessions, pricing, payments and device access. Deploying each independently at the outset would add operational overhead before boundaries and traffic characteristics are understood.

## Decision

Build a Laravel modular monolith with explicit module ownership and application-level contracts. Keep persistence and infrastructure details inside the owning module. Extract a service only when a demonstrated scaling, deployment or ownership requirement justifies it.

## Consequences

- One deployable application and one primary transactional database.
- Cross-module workflows remain straightforward to coordinate transactionally.
- Module boundaries and dependency rules must be tested.
- Future extraction remains possible when boundaries are stable.
