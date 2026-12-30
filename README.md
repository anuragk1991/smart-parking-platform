# Smart Parking Platform

A modular parking management platform for multi-facility operations, with automated space allocation, parking sessions, configurable pricing, payment processing and device integration.

## Scope

Facilities contain floors, zones and parking spaces. Multiple entry gates share one allocation pool. PostgreSQL transactions and database constraints protect allocation correctness. Device integrations are isolated behind adapters; local development uses simulated gates and payment services, so no physical equipment is required.

## Technology

- PHP 8.3+ / Laravel 12
- PostgreSQL
- Redis and Laravel queues
- Docker Compose
- PHPUnit and Laravel Pint
- Prometheus and Grafana (observability milestone)

## Local development

Prerequisites: Docker Engine and Docker Compose.

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

The HTTP service will be available at http://localhost:8080.

## Engineering principles

- PostgreSQL is authoritative for allocations and parking sessions.
- All gates use the same facility-wide allocation service.
- State transitions are explicit and validated.
- External systems are accessed through adapters.
- Money is represented in integer minor units.
- Critical workflows are idempotent and covered by automated tests.
- Operational history is retained for audit and reconciliation.

## Development status

Implementation is organized into incremental milestones. See [architecture overview](docs/architecture/overview.md) and the architecture decision records in `docs/adr`.

## License

MIT
