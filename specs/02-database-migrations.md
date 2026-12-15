# 02 - Database & Migrations Specification

## PostgreSQL Configuration
- Engine: PostgreSQL 16 (`postgres:16-alpine`)
- Persistent volume: `postgres_data` mounted at `/var/lib/postgresql/data`
- Initialization script: `docker/postgres/init.sql` (enables `"uuid-ossp"` and `"pgcrypto"` extensions on fresh initialization)
- No dummy domain tables are created by default.

## pgAdmin 4 Configuration
- Accessible at `http://localhost:${PGADMIN_PORT:-5050}`
- Desktop mode (`PGADMIN_CONFIG_SERVER_MODE=False`, `PGADMIN_CONFIG_MASTER_PASSWORD_REQUIRED=False`)
- Pre-registered server definition in `docker/pgadmin/servers.json`:
  - Host: `postgres`
  - Port: `5432`
  - Maintenance DB: `slim_app`
  - Username: `slim_user`

## Phinx Migration & Seed Lifecycle
- Config file: `phinx.php` (reads `.env` via `vlucas/phpdotenv`, uses `pgsql` adapter)
- Migrations directory: `database/migrations`
- Seeds directory: `database/seeds`
- Migration tracking table: `phinxlog`
- Version order: `creation`

### Standard Commands
- Create migration: `make migrate-create NAME=CreateExampleTable`
- Check status: `make migrate-status` (or `docker compose exec app composer migrate:status`)
- Run migrations: `make migrate` (or `docker compose exec app composer migrate`)
- Rollback last migration: `make migrate-rollback`
- Create seed: `docker compose exec app vendor/bin/phinx seed:create ExampleSeeder`
- Run seeds: `make seed`

## Migration Conventions
- Prefer reversible Phinx definitions (`change()`) when possible; provide explicit `up()` and `down()` when writing raw PostgreSQL DDL.
- Always use explicit types, constraints, foreign keys, and indexes.
- Update or add a feature spec under `specs/` before writing new schema migrations.
