# Справочник по проекту PetMatch для ИИ / AI Project Summary

Этот документ предназначен для быстрого погружения в контекст проекта PetMatch (Tinder для питомцев).

## 1. Обзор архитектуры и стека
**Модель**: Модульный монолит (Backend) 
**Стек**:
- **Backend**: PHP 8.3, Symfony 7, Doctrine DBAL (без ORM!), PostgreSQL 16, Redis 7, Elasticsearch 8, RabbitMQ, Mercure.
- **Web**: Next.js 15 (App Router), TypeScript, Tailwind CSS.
- **Mobile**: Expo (React Native), TypeScript.
- **CI/CD**: Docker, GitLab CI.

Архитектура бэкенда основана на **модулях** (`Auth`, `User`, `Pet`, `Matching`, `Chat`, `Notification`, `Search`, `Moderation`). Модули общаются между собой строго через Event Bus (Symfony Messenger). Внутри каждого модуля соблюдается структура слоев: `Presentation`, `Application`, `Domain`, `Infrastructure`.

## 2. Аутентификация
Два флоу аутентификации:
1. **Email + Пароль**: 
   - `POST /api/v1/auth/register` (name, email, password)
   - `POST /api/v1/auth/login` (email, password)
2. **Passwordless (OTP на Email)**:
   - Шаг 1: `POST /api/v1/auth/request-code` (email, purpose: "login" | "register") -> шлет 6-значный код (в dev-среде перехватывается на localhost:8025 / Mailpit).
   - Шаг 2: `POST /api/v1/auth/verify-code` (email, code, purpose, name?) -> возвращает JWT.

Запросы к защищенным эндпоинтам требуют заголовка `Authorization: Bearer <access_token>`.

## 3. База данных (PostgreSQL)
- **Идентификаторы**: Все таблицы используют `UUID` в качестве PK.
- **Ключевые таблицы**:
  - `users` (id, email, password, name, avatar_url)
  - `pets` (id, owner_id (FK->users), name, species, breed, gender, age_months, location(POINT))
  - `pet_photos` (id, pet_id (FK->pets), url, is_primary)
  - `swipes` (id, pet_id, target_pet_id, liked)
  - `matches` (id, pet_id_1, pet_id_2, conversation_id)
  - `conversations` и `messages` (для чатов)
  - `notifications` и `reports`

## 4. Соглашения по API (API Conventions)
- **Prefix**: `/api/v1`
- **Обертка ответов**:
  ```json
  {
    "data": { ... },
    "meta": { "page": 1, "per_page": 20, "total": 100, "total_pages": 5 }
  }
  ```
- **Ошибки**:
  ```json
  {
    "error": { "code": "VALIDATION_ERROR", "message": "...", "violations": { "field": ["error message"] } }
  }
  ```
- **Нейминг**: эндпоинты в `kebab-case`, поля в ответе `snake_case`.

## 5. Структура проекта
- `backend/` — Бэкенд на Symfony (в `src/` лежат модули). Тесты находятся в `tests/` (Unit, Integration, Functional).
- `web/` — Next.js приложение.
- `mobile/` — Мобильное приложение (React Native / Expo).
- `docker/` — Конфигурации Docker.
- `docs/` — Документация (ADR, схемы, архитектура).
- `packages/api-types/` — Общие TypeScript типы для фронтенда и мобилки.

## 6. Как запускать и тестировать (Команды)
(На Windows использовать `.\run.ps1 <команда>`, на Unix/Mac - `make <команда>`)
- **Запуск среды**: `.\run.ps1 setup` (первый запуск) или `.\run.ps1 up`.
- **Запуск тестов**: `.\run.ps1 test` (все), `.\run.ps1 test-unit` (юнит). 
- Покрытие тестами: `.\run.ps1 coverage` (вывод в `backend/var/coverage/index.html`).

## 7. Рабочий процесс (Git Flow)
- Создать ветку под задачу: `feature/12-add-photo`.
- В коммитах ссылаться на задачу (`#12`).
- Вливать только через Merge Request. `lint` и `test` запускаются в GitLab CI. 

