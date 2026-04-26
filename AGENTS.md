# PetMatch — рабочий справочник для AI-агента

Этот файл нужен для быстрого старта в проекте `PetMatch`. Прочитай его первым, затем при необходимости открой `README.md`, `.github/copilot-instructions.md` и профильные документы в `docs/`.

## 1. Что это за проект

`PetMatch` — платформа знакомств для питомцев.

- **Backend**: PHP 8.3, Symfony 7, Doctrine DBAL **без ORM**, PostgreSQL 16, Redis 7, Elasticsearch 8, RabbitMQ, Mercure
- **Web**: Next.js 15 (App Router), TypeScript, Tailwind CSS
- **Mobile**: Expo / React Native, TypeScript, Expo Router, Zustand
- **CI/CD**: Docker, GitLab CI

## 2. Как думать о системе

### Backend = модульный монолит

Основные модули в `backend/src/`:

- `Auth`
- `User`
- `Pet`
- `Matching`
- `Chat`
- `Notification`
- `Search`
- `Moderation`
- `Shared`

Каждый модуль по возможности держит слои:

- `Presentation`
- `Application`
- `Domain`
- `Infrastructure`

Правило границ:

- модули **не должны срастаться напрямую** случайными зависимостями;
- межмодульное взаимодействие — через события и `Symfony Messenger`;
- SQL и DBAL — в инфраструктурном слое, а не в контроллерах и не в домене;
- `Doctrine ORM`, `EntityManager`, аннотации сущностей ORM — **не использовать**.

Если пользователь просит конкретный способ реализации, но есть более сильный или более безопасный архитектурный вариант, сначала предложи его, коротко объясни trade-offs и уточни, действительно ли нужно идти по исходному пути.

### Web

- приложение лежит в `web/`;
- используется `Next.js` с `App Router`;
- UI в основном в `web/src/components/`;
- прикладочная логика и hooks — в `web/src/lib/`.

### Mobile

- приложение лежит в `mobile/`;
- маршрутизация через `Expo Router` (`mobile/app/`);
- переиспользуемые компоненты — `mobile/components/`;
- state/hooks/api — `mobile/lib/`.

## 3. Ключевые соглашения проекта

### API

- префикс: `/api/v1`
- имена эндпоинтов: `kebab-case`
- поля в JSON: `snake_case`

Успешный ответ:

```json
{
  "data": {},
  "meta": {
    "page": 1,
    "per_page": 20,
    "total": 100,
    "total_pages": 5
  }
}
```

Ошибка:

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "...",
    "violations": {
      "field": ["..."]
    }
  }
}
```

На бэкенде ориентируйся на `App\Shared\Presentation\ApiResponse` и уже существующие контроллеры, например в `backend/src/Auth/Presentation/Controller/`.

### База данных

- в качестве первичных ключей используются `UUID`;
- миграции лежат в `backend/migrations/`;
- типичные таблицы: `users`, `pets`, `pet_photos`, `swipes`, `matches`, `conversations`, `messages`, `notifications`, `reports`, `auth_email_codes`.

### Аутентификация

Поддерживаются 2 сценария:

1. **Email + пароль**
   - `POST /api/v1/auth/register`
   - `POST /api/v1/auth/login`
2. **Passwordless / OTP по email**
   - `POST /api/v1/auth/request-code`
   - `POST /api/v1/auth/verify-code`

В dev-среде письма попадают в `Mailpit`: `http://localhost:8025`.

## 4. Основные команды

> Windows: `\.\run.ps1 <команда>`  
> macOS / Linux: `make <команда>`

### Корневые команды

- `setup` — первый запуск: сборка, зависимости, JWT, миграции
- `up` / `down` — поднять или остановить окружение
- `build` — пересобрать контейнеры
- `migrate` — применить миграции
- `jwt` — сгенерировать JWT-ключи
- `lint` — backend lint (`php-cs-fixer`, `phpstan`)
- `test` — все backend тесты
- `test-unit` — быстрые unit-тесты backend
- `test-functional` — functional backend tests
- `coverage` — покрытие в `backend/var/coverage/index.html`
- `hooks` — подключить git hooks из `.githooks/`

### Дополнительно по приложениям

```powershell
cd web
npm run dev
npm run build
npm run lint
```

```powershell
cd mobile
npm run start
npm run android
npm run ios
```

## 5. Навыки AI-агента

Дополнительные playbook-файлы для Copilot лежат в `.github/copilot/skills/`.

### `/learn`

Используй перед началом работы в новой области.

Что изучать в первую очередь:

- `AGENTS.md`
- `backend/src/<Module>/...`
- `backend/tests/...`
- `web/src/...`
- `mobile/app/` и `mobile/lib/`
- `docs/api-conventions.md`, `docs/architecture.md`, `docs/adr/`

На что смотреть:

- как устроены слои модулей;
- как оформляются DBAL-репозитории;
- как упаковываются API-ответы;
- какие хуки, сторы, утилиты и компоненты уже существуют;
- какие тесты уже покрывают похожее поведение.

### `/brainstorm`

Используй для проектирования фич и архитектурных изменений:

- сначала понять задачу;
- потом задать **один** уточняющий вопрос;
- затем предложить 2–3 подхода с trade-offs;
- только после выбора переходить к структуре решения.

### `/clarify`

Используй, когда нужно объяснить текущее поведение:

- сначала объяснение, потом решение;
- обязательно ссылаться на конкретные файлы и строки;
- явно разделять: «странно, но специально» и «это реальный баг».

## 6. Автоматические проверки и хуки

### Git hooks

Реально исполняемые git hooks живут в `.githooks/`.

Сейчас в репозитории уже есть минимум:

- `.githooks/pre-push` — запрещает прямой push в `main`

Подключение:

```powershell
.\run.ps1 hooks
```

Для AI в проекте основными точками входа остаются `AGENTS.md`, `.github/copilot-instructions.md` и `.github/copilot/skills/`.

## 7. Архитектурные ориентиры по коду

### Backend

- смотри контроллеры в `backend/src/*/Presentation/Controller/`
- use case-логика должна жить в `Application`
- доменные правила и сущности — в `Domain`
- DBAL-запросы и внешние интеграции — в `Infrastructure`
- переиспользуемые value objects, API helpers и общее — в `Shared`

### Web

- клиентские компоненты явно помечаются `'use client'`, если это требуется
- hooks лежат в `web/src/lib/hooks/`
- общие UI-компоненты и layout-компоненты не дублировать без причины
- при добавлении нового UI сначала проверить `web/src/components/ui/` и `web/src/lib/utils/`

### Mobile

- навигация — через файлы в `mobile/app/`
- состояние часто лежит в `mobile/lib/stores/`
- API-слой и hooks уже вынесены в `mobile/lib/`
- перед созданием нового стора или hook сначала проверить существующие `useAuth`, `usePets`, `useMatches`, `useChat`

## 8. Тестирование

### Backend

Основные наборы тестов:

- `backend/tests/Unit/`
- `backend/tests/Integration/`
- `backend/tests/Functional/`

Если меняешь backend-логику — почти всегда нужен хотя бы один тест или обновление существующего.

### Web / Mobile

В текущем состоянии в репозитории не видно развитого набора автотестов для `web/` и `mobile/`, поэтому минимум перед завершением работы:

- проверить линт/типизацию там, где это доступно;
- не ломать существующие маршруты и импорт-граф;
- по возможности добавлять код так, чтобы его было легко покрыть тестами позже.

После любых правок агент обязан выбрать и прогнать релевантные проверки по затронутой области. Если какая-то проверка не запускалась или не смогла запуститься, это нужно явно указать в финальном отчете.

## 9. Критичные файлы

Менять аккуратно и только понимая последствия:

- `backend/composer.json`
- `web/package.json`
- `mobile/package.json`
- `run.ps1`
- `Makefile`
- `docker/docker-compose.yml`
- `backend/config/packages/*`
- `backend/config/routes.yaml`
- `backend/src/Kernel.php`

## 10. Анти-паттерны

Не делай так:

- не добавляй ORM и EntityManager поверх DBAL-архитектуры;
- не пиши SQL в `Controller` или `Domain`;
- не смешивай слои модуля;
- не обходи общий формат API-ответов;
- не вводи `any` в TypeScript без крайней необходимости;
- не дублируй уже существующие hooks/stores/components;
- не захардкоживай URL, секреты, токены и env-параметры;
- не правь `vendor/`, `backend/var/`, `web/.next/`, `mobile/dist/`;
- не делай прямой push в `main`.

## 11. Ожидаемый рабочий процесс AI-агента

1. Прочитать `AGENTS.md`
2. При необходимости запустить мысленный режим `/learn`
3. Найти существующий паттерн перед тем, как изобретать новый
4. Если есть более сильный вариант реализации, сначала предложить его и уточнить направление
5. Внести минимально необходимые изменения
6. Прогнать релевантные проверки
7. Кратко зафиксировать, что изменено и что проверено

