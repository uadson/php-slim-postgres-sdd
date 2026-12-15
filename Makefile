SHELL := /bin/bash
COMPOSE := docker compose

.PHONY: up down build restart logs shell composer migrate migrate-create migrate-rollback migrate-status seed test analyse psql

up:
	$(COMPOSE) up -d

down:
	$(COMPOSE) down

build:
	$(COMPOSE) up -d --build

restart:
	$(COMPOSE) restart

logs:
	$(COMPOSE) logs -f

shell:
	$(COMPOSE) exec app bash

composer:
	$(COMPOSE) exec -T app composer $(filter-out $@,$(MAKECMDGOALS))

migrate:
	$(COMPOSE) exec -T app composer migrate

migrate-create:
	@if [ -z "$(NAME)" ]; then echo "Usage: make migrate-create NAME=CreateUsersTable"; exit 1; fi
	$(COMPOSE) exec -T app vendor/bin/phinx create $(NAME)

migrate-rollback:
	$(COMPOSE) exec -T app composer migrate:rollback

migrate-status:
	$(COMPOSE) exec -T app composer migrate:status

seed:
	$(COMPOSE) exec -T app composer seed:run

test:
	$(COMPOSE) exec -T app composer test

analyse:
	$(COMPOSE) exec -T app composer analyse

psql:
	$(COMPOSE) exec postgres psql -U $${DB_USERNAME:-slim_user} -d $${DB_DATABASE:-slim_app}

%:
	@:
