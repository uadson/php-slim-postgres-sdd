# PHP 8.3 + Slim 4 + PostgreSQL + pgAdmin (SDD Starter)

Ambiente Docker limpo e estruturado para **Spec-Driven Development (SDD)** com PHP 8.3, Slim Framework 4, PostgreSQL 16, pgAdmin 4 e migrações via Phinx, pronto para codificação manual ou assistida por IA do zero.

## Serviços e URLs

| Serviço | URL / Porta | Credenciais / Observações |
| --- | --- | --- |
| **Aplicação Slim 4 (Nginx + PHP-FPM)** | `http://localhost:8080` | Rotas iniciais: `GET /` e `GET /health` |
| **PostgreSQL 16** | `localhost:5432` | DB: `slim_app` / User: `slim_user` / Pass: `slim_secret` |
| **pgAdmin 4** | `http://localhost:5050` | Email: `admin@local.dev` / Pass: `admin` (servidor `postgres` pré-registrado) |

## Subindo o Ambiente

```bash
cp -n .env.example .env   # opcional: .env já incluído para dev local
make build                # ou: docker compose up -d --build
```

Na inicialização, o entrypoint do container `app` garante que `vendor/` esteja sincronizado com `composer.json` e mantém os arquivos com `UID/GID` do usuário local (`1000:1000`).

## Comandos Principais (`Makefile`)

```bash
make up                  # sobe os containers em background
make down                # derruba os containers
make logs                # acompanha os logs
make shell               # abre bash no container PHP
make test                # executa PHPUnit 11
make analyse             # executa PHPStan (nível 6)
make psql                # abre psql conectado ao banco slim_app
```

## Migrações e Seeds (Phinx)

```bash
make migrate-create NAME=CreateUsersTable   # cria uma nova migration em database/migrations/
make migrate-status                         # verifica status das migrations
make migrate                                # executa as migrations pendentes
make migrate-rollback                       # desfaz a última migration
make seed                                   # executa os seeders em database/seeds/
```

## Fluxo SDD (Spec-Driven Development)

1. Consulte as especificações base em [specs/00-architecture.md](specs/00-architecture.md), [specs/01-environment.md](specs/01-environment.md) e [specs/02-database-migrations.md](specs/02-database-migrations.md).
2. Antes de implementar uma nova funcionalidade, crie uma especificação em `specs/` a partir de [specs/templates/feature-spec.template.md](specs/templates/feature-spec.template.md).
3. Para desenvolvimento assistido por IA, mantenha as regras em [AGENTS.md](AGENTS.md).
4. Implemente migration (Phinx), código (`src/`), rotas (`config/routes.php`), testes (`tests/`) e valide com `make test` e `make analyse`.
