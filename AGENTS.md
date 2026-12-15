# AI Coding Agent Instructions (SDD Workflow)

This repository follows **Spec-Driven Development (SDD)** for PHP 8.3 + Slim 4 + PostgreSQL 16.

## Mandatory Workflow
1. **Read existing specs first**: Check `specs/00-architecture.md`, `specs/01-environment.md`, and `specs/02-database-migrations.md` before changing architecture or adding endpoints.
2. **Spec before code**: For any new feature, endpoint, or schema change, create a spec file in `specs/` using `specs/templates/feature-spec.template.md` before writing application code or migrations.
3. **Run commands inside Docker**: Execute PHP, Composer, Phinx, PHPUnit, and PHPStan through `docker compose exec -T app ...` or `Makefile` targets (`make test`, `make analyse`, `make migrate`, `make migrate-status`).
4. **Keep layers clean**:
   - `src/Action/` handles HTTP input/output only.
   - `src/Service/` holds business logic.
   - `src/Repository/` handles PostgreSQL queries via `PDO` prepared statements.
5. **Strict quality gates**:
   - Every PHP file must start with `declare(strict_types=1);`.
   - `make test` (PHPUnit 11) must pass.
   - `make analyse` (PHPStan level 6) must pass with zero errors.
   - Database schema changes must be captured in `database/migrations/` via Phinx and verified with `make migrate`.
