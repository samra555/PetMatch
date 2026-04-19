.PHONY: up down build migrate test test-unit test-functional coverage lint hooks setup jwt



up:
	docker compose -f docker/docker-compose.yml up -d

down:
	docker compose -f docker/docker-compose.yml down

build:
	docker compose -f docker/docker-compose.yml build

# Генерация JWT-ключей (нужно один раз после клона)
jwt:
	docker compose -f docker/docker-compose.yml exec php sh -c " \
		mkdir -p config/jwt && \
		openssl genpkey -algorithm RSA -out config/jwt/private.pem -pkeyopt rsa_keygen_bits:2048 && \
		openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem && \
		echo '✓ JWT-ключи созданы'"

# Первоначальная настройка после клона
setup: build up
	docker compose -f docker/docker-compose.yml exec php composer install
	$(MAKE) jwt
	$(MAKE) migrate
	@echo ""
	@echo "✓ Готово! Открывай:"
	@echo "  API:      http://localhost"
	@echo "  Web:      http://localhost:3001"
	@echo "  RabbitMQ: http://localhost:15672"

migrate:
	docker compose -f docker/docker-compose.yml exec php bin/console doctrine:migrations:migrate --no-interaction

test:
	docker compose -f docker/docker-compose.yml exec php vendor/bin/phpunit

# Только юнит-тесты (быстро, без БД)
test-unit:
	docker compose -f docker/docker-compose.yml exec php vendor/bin/phpunit --testsuite Unit

# Только функциональные тесты
test-functional:
	docker compose -f docker/docker-compose.yml exec php vendor/bin/phpunit --testsuite Functional

# Запуск тестов + HTML-отчёт о покрытии → открой backend/var/coverage/index.html
coverage:
	docker compose -f docker/docker-compose.yml exec -e XDEBUG_MODE=coverage php vendor/bin/phpunit --coverage-html var/coverage --coverage-text
	@echo ""
	@echo "✓ Отчёт о покрытии: backend/var/coverage/index.html"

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
