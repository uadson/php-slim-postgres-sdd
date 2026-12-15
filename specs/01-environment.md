# 01 - Environment & Runtime Specification

## Services & Ports
| Service  | Image / Build         | Host Port | Container Port | Purpose                         |
| -------- | --------------------- | --------- | -------------- | ------------------------------- |
| `nginx`  | `nginx:1.27-alpine`   | `8080`    | `80`           | HTTP entrypoint (`public/`)     |
| `app`    | `docker/php/Dockerfile` | —       | `9000`         | PHP 8.3-FPM + Composer + CLI    |
| `postgres` | `postgres:16-alpine` | `5432`   | `5432`         | PostgreSQL 16 database          |
| `pgadmin` | `dpage/pgadmin4:latest` | `5050` | `80`           | pgAdmin 4 web UI                |

## Environment Variables Contract (`.env`)
- `APP_NAME`, `APP_ENV`, `APP_DEBUG`, `APP_PORT`
- `UID`, `GID` (host user mapping to prevent root-owned bind-mount files)
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `PGADMIN_PORT`, `PGADMIN_DEFAULT_EMAIL`, `PGADMIN_DEFAULT_PASSWORD`

## Startup & Dependency Behavior
- `app` depends on `postgres` passing `pg_isready`.
- `docker/php/entrypoint.sh` checks whether `/var/www/html/vendor/autoload.php` is missing or older than `/var/www/html/composer.json` and runs `composer install --no-interaction --prefer-dist --optimize-autoloader` automatically when needed.

## Baseline HTTP Contracts
### `GET /`
- **Status**: `200 OK`
- **Content-Type**: `application/json`
- **Body**:
```json
{
  "status": "ok",
  "framework": "Slim 4",
  "php": "8.3.x"
}
```

### `GET /health`
- **Success Status**: `200 OK`
- **Success Body**: `{"status":"ok","database":"connected"}`
- **Failure Status** (database unreachable): `503 Service Unavailable`
- **Failure Body**: `{"status":"error","database":"disconnected"}`
