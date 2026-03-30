# PetMatch — PowerShell helper (replaces Makefile on Windows)
# Usage: .\run.ps1 <command>

param([string]$Command = "help")

$compose = "docker compose -f docker/docker-compose.yml"

switch ($Command) {
    "up"      { Invoke-Expression "$compose up -d" }
    "down"    { Invoke-Expression "$compose down" }
    "build"   { Invoke-Expression "$compose build" }
    "migrate" { Invoke-Expression "$compose exec php php bin/console doctrine:migrations:migrate --no-interaction" }
    "test"            { Invoke-Expression "$compose exec php sh -c 'XDEBUG_MODE=off vendor/bin/phpunit'" }
    "test-unit"       { Invoke-Expression "$compose exec php sh -c 'XDEBUG_MODE=off vendor/bin/phpunit --testsuite Unit'" }
    "test-functional" { Invoke-Expression "$compose exec php sh -c 'XDEBUG_MODE=off vendor/bin/phpunit --testsuite Functional'" }
    "coverage"        {
        Invoke-Expression "$compose exec -e XDEBUG_MODE=coverage php vendor/bin/phpunit --coverage-html var/coverage --coverage-text"
        Write-Host ""
        Write-Host "Coverage report: backend/var/coverage/index.html" -ForegroundColor Green
    }
    "lint"    {
        Invoke-Expression "$compose exec php vendor/bin/php-cs-fixer fix --dry-run"
        Invoke-Expression "$compose exec php vendor/bin/phpstan analyse"
    }
    "jwt"     {
        Invoke-Expression "$compose exec php sh -c 'mkdir -p config/jwt && openssl genpkey -algorithm RSA -out config/jwt/private.pem -pkeyopt rsa_keygen_bits:2048 && openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem'"
        Write-Host "JWT keys created" -ForegroundColor Green
    }
    "setup"   {
        Write-Host "Building images..." -ForegroundColor Cyan
        Invoke-Expression "$compose build"
        Write-Host "Starting containers..." -ForegroundColor Cyan
        Invoke-Expression "$compose up -d"
        Write-Host "Waiting for PostgreSQL..." -ForegroundColor Cyan
        Start-Sleep -Seconds 5
        Write-Host "Installing dependencies..." -ForegroundColor Cyan
        Invoke-Expression "$compose exec php composer install"
        Write-Host "Generating JWT keys..." -ForegroundColor Cyan
        Invoke-Expression "$compose exec php sh -c 'mkdir -p config/jwt && openssl genpkey -algorithm RSA -out config/jwt/private.pem -pkeyopt rsa_keygen_bits:2048 && openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem'"
        Write-Host "Running migrations..." -ForegroundColor Cyan
        Invoke-Expression "$compose exec php php bin/console doctrine:migrations:migrate --no-interaction"
        Write-Host ""
        Write-Host "Done! Open:" -ForegroundColor Green
        Write-Host "  API:      http://localhost"
        Write-Host "  Web:      http://localhost:3001"
        Write-Host "  RabbitMQ: http://localhost:15672"
        Write-Host "  Mailpit:  http://localhost:8025"
    }
    "hooks"   {
        git config core.hooksPath .githooks
        Write-Host "Git hooks enabled" -ForegroundColor Green
    }
    default   {
        Write-Host ""
        Write-Host "Usage: .\run.ps1 <command>" -ForegroundColor Cyan
        Write-Host ""
        Write-Host "  setup    First run (build + deps + JWT + migrate)"
        Write-Host "  up       Start all containers"
        Write-Host "  down     Stop containers"
        Write-Host "  build    Rebuild images"
        Write-Host "  migrate          Run migrations"
        Write-Host "  jwt              Generate JWT keys"
        Write-Host "  test             Run all PHPUnit tests"
        Write-Host "  test-unit        Run only unit tests (fast, no DB)"
        Write-Host "  test-functional  Run only functional tests"
        Write-Host "  coverage         Run tests + generate HTML coverage report"
        Write-Host "  lint             PHP-CS-Fixer + PHPStan"
        Write-Host "  hooks            Enable git hooks"
        Write-Host ""
    }
}
