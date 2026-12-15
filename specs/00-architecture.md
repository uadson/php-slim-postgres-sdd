# 00 - Architecture Specification

## Purpose
This project provides a clean, spec-driven PHP 8.3 + Slim 4 + PostgreSQL 16 + Phinx starter environment designed for manual and AI-assisted development from scratch.

## Container Topology
- `nginx` (`nginx:1.27-alpine`): HTTP reverse proxy on port `${APP_PORT:-8080}`, serving `public/` and forwarding PHP requests to `app:9000`.
- `app` (`php:8.3-fpm-alpine`): PHP-FPM runtime with `pdo_pgsql`, `pgsql`, `intl`, `zip`, `opcache`, `bcmath`, and Composer 2. Runs as non-root `appuser` (`UID`/`GID` mapped to host user).
- `postgres` (`postgres:16-alpine`): Primary relational database on port `${DB_PORT:-5432}` with `uuid-ossp` and `pgcrypto` extensions enabled.
- `pgadmin` (`dpage/pgadmin4:latest`): Web database management UI on port `${PGADMIN_PORT:-5050}`, pre-configured with the local PostgreSQL server (`docker/pgadmin/servers.json`).

## Application Layers
Keep domain code cleanly separated as features grow:
- **Action (`src/Action/`)**: HTTP request parsing, input validation delegation, and PSR-7 response formatting.
- **Service (`src/Service/`)**: Business rules, transactions, and orchestration.
- **Repository (`src/Repository/`)**: PostgreSQL persistence via `PDO` (prepared statements only).
- **Domain (`src/Domain/`)**: Value objects, entities, DTOs, and domain exceptions.

## Coding & Quality Standards
- `declare(strict_types=1);` is mandatory in every PHP file.
- Follow PSR-12 formatting and PSR-4 autoloading (`App\` -> `src/`, `Tests\` -> `tests/`).
- Resolve dependencies via PHP-DI (`config/container.php`); avoid global state or static service locators.
- Maintain PHPStan level 6 compliance (`composer analyse`) with zero errors.
- Cover every endpoint and feature behavior with PHPUnit 11 tests (`composer test`).
