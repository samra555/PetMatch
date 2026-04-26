---
name: learn
description: Изучает реальные паттерны, архитектуру и соглашения PetMatch перед написанием нового кода. Используется в начале сессии, перед входом в новый модуль или перед заметным изменением.
user-invocable: true
disable-model-invocation: false
argument-hint: "[опционально: модуль, слой или область — например backend/src/Pet, web/src/components/ui, mobile/lib/hooks]"
---

# Learn Patterns

Перед написанием нового кода сначала изучи, как проект уже устроен.

## Шаг 1. Определи область изучения

Если передан аргумент, фокусируйся на нем.

Если аргумент не передан, начни с этого набора:

- `AGENTS.md`
- `.github/copilot-instructions.md`
- `backend/src/`
- `backend/tests/`
- `web/src/`
- `mobile/app/`
- `mobile/lib/`
- `docs/api-conventions.md`
- `docs/architecture.md`
- `docs/adr/`

## Шаг 2. Найди эталонные файлы

Ищи не абстрактные описания, а реальные рабочие примеры.

Хорошие стартовые точки в этом репозитории:

### Backend
- `backend/src/Auth/Presentation/Controller/LoginController.php`
- `backend/src/Auth/Infrastructure/Repository/DbalEmailCodeRepository.php`
- `backend/tests/Unit/Auth/Application/UseCase/*`
- `backend/tests/Functional/Auth/LoginControllerTest.php`

### Web
- `web/src/app/layout.tsx`
- `web/src/app/page.tsx`
- `web/src/components/ui/`
- `web/src/lib/hooks/useAuth.ts`
- `web/src/lib/utils/`

### Mobile
- `mobile/app/_layout.tsx`
- `mobile/app/(tabs)/`
- `mobile/lib/hooks/useAuth.ts`
- `mobile/lib/hooks/usePets.ts`
- `mobile/lib/stores/authStore.ts`
- `mobile/components/`

## Шаг 3. Извлеки реальные паттерны

### Backend

Проверь и зафиксируй:

- как модули делятся на `Presentation`, `Application`, `Domain`, `Infrastructure`;
- как контроллеры делегируют работу в use case;
- как ответы упаковываются через `ApiResponse`;
- как DBAL-репозитории пишут SQL и гидратируют доменные сущности;
- как используются `UUID` и value object'ы из `Shared`;
- где проходят границы между модулями и как применяются события.

### Web

Проверь и зафиксируй:

- где используются server components, а где нужен `'use client'`;
- какие общие UI-компоненты уже есть в `web/src/components/ui/`;
- какие hooks уже существуют в `web/src/lib/hooks/`;
- какие утилиты уже есть в `web/src/lib/utils/`;
- какие alias-импорты и naming conventions применяются.

### Mobile

Проверь и зафиксируй:

- как устроены маршруты через `Expo Router`;
- какие hooks уже есть в `mobile/lib/hooks/`;
- какие Zustand-store уже существуют в `mobile/lib/stores/`;
- как организован API-слой в `mobile/lib/api/`;
- какие компоненты уже можно переиспользовать из `mobile/components/`.

### Тесты и проверки

Проверь:

- какие unit / integration / functional тесты уже покрывают похожую логику в backend;
- есть ли автотесты для web/mobile или там пока основной упор на lint и typecheck;
- какие команды проверки реально доступны через `run.ps1`, `Makefile`, `package.json` и `composer.json`.

## Шаг 4. Найди, что можно переиспользовать

Перед созданием нового кода найди:

- существующие DTO, request/response-модели и value object'ы;
- общие UI-компоненты и layout-компоненты;
- существующие hooks/stores/api-клиенты;
- существующие тестовые фикстуры или похожие тесты.

## Шаг 5. Сформулируй короткое резюме

После изучения подготовь краткий отчет:

1. какие паттерны нужно соблюдать;
2. какие готовые классы/компоненты/хуки уже можно использовать;
3. какие ограничения и анти-паттерны критичны именно для этой области;
4. какие проверки нужно прогнать после изменений.

## Шаг 6. После реализации прогоняй проверки

Когда изучение закончено и ты переходишь к изменениям, после правок обязательно:

- выбери релевантные проверки по затронутой области;
- запусти их, а не только перечисли;
- если что-то не удалось запустить, явно зафиксируй это в финальном отчете;
- не завершай задачу без краткого списка выполненных проверок.

## Правила

- Читай реальный код, а не угадывай.
- Пиши конкретно: с указанием файлов и найденных паттернов.
- Если находишь расхождения между файлами, явно помечай это как неоднозначность.
- Не предлагай новый паттерн, пока не проверил существующие реализации.
- Если пользователь просит конкретный способ, но ты видишь более сильный или более безопасный вариант, сначала предложи его, объясни trade-offs и уточни, точно ли нужен исходный путь.
- Для backend всегда помни: DBAL — да, ORM/EntityManager — нет.

