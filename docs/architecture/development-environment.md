# Development Environment

## Services

| Service | Purpose | Local address |
|---|---|---|
| Nginx | HTTP entry point and PHP-FPM proxy | http://localhost:8080 |
| Laravel | Application runtime | Internal service |
| PostgreSQL | Transactional system of record | localhost:5432 |
| Redis | Cache and queue transport | localhost:6379 |

## Start

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

## Useful commands

```bash
docker compose exec app php artisan test
docker compose exec app vendor/bin/pint --test
docker compose logs -f app nginx postgres redis
docker compose down
```

The named database and Redis volumes persist between container restarts. Use `docker compose down -v` only when intentionally deleting local data.
