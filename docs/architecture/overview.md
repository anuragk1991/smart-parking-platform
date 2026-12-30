# Architecture Overview

## Architectural style

The application starts as a modular monolith. Modules own their business rules and expose application-level interfaces to other modules. A module must not reach into another module's infrastructure implementation.

## Initial modules

Identity, Facilities, Vehicles, Allocation, Parking Sessions, Pricing, Payments, Access Control, Devices, EV Charging and Reporting.

Each module will be organized around Domain, Application, Infrastructure and Presentation responsibilities where the complexity warrants those boundaries.

## Data ownership

PostgreSQL is authoritative for parking-space allocation, sessions and payment records. Redis is used for caching and queue transport, not as the authority for space availability.

## Critical allocation boundary

All gates call one allocation use case. A database transaction selects and reserves a compatible space while enforcing row-level locking and database uniqueness constraints. Gate identity is derived from authenticated credentials.

## External integrations

Payment providers and physical devices are behind interfaces. Local simulators implement the same contracts and exercise retries, timeouts and duplicate delivery without requiring hardware.

## Reliability

Important state changes will be recorded transactionally. Events that must be published after a database commit will use a transactional outbox. Consumers must be idempotent.

## Quality attributes

- Correctness under concurrent gate traffic.
- Recoverability after external service failures.
- Auditable pricing and payment decisions.
- Explicit state transitions.
- Automated architecture, integration and concurrency tests.
