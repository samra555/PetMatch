.PHONY: up down build migrate test lint hooks

up:
	docker compose -f docker/docker-compose.yml up -d

down:
	docker compose -f docker/docker-compose.yml down

build:
	docker compose -f docker/docker-compose.yml build

migrate:
	docker compose -f docker/docker-compose.yml exec php bin/console doctrine:migrations:migrate --no-interaction

test:
	docker compose -f docker/docker-compose.yml exec php vendor/bin/phpunit

lint:
	docker compose -f docker/docker-compose.yml exec php vendor/bin/php-cs-fixer fix --dry-run
	docker compose -f docker/docker-compose.yml exec php vendor/bin/phpstan analyse

hooks:
	git config core.hooksPath .githooks
	@echo "✓ Git hooks активированы"

web-dev:
	cd web && npm run dev

mobile-dev:
	cd mobile && npx expo start

