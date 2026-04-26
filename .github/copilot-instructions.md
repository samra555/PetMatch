# Copilot Instructions for PetMatch

Сначала прочитай `AGENTS.md`. Этот файл — короткая выжимка именно для GitHub Copilot.

## 1. Общие правила

- Работай минимальными, точечными изменениями.
- Не изобретай новый паттерн, пока не проверил существующие реализации.
- Если задача касается новой области, сначала пройди по playbook `learn` из `.github/copilot/skills/learn.md`.
- Если пользователь просит конкретный способ реализации, но есть заметно более сильный или более безопасный архитектурный вариант, сначала предложи его, коротко объясни trade-offs и уточни, действительно ли нужно идти по исходному пути.
- После любых правок обязательно прогоняй релевантные проверки; если что-то не удалось запустить, явно напиши это в финальном отчете.
- Отвечай и комментируй изменения по-русски.

## 2. Backend

- Архитектура: модульный монолит в `backend/src/`.
- Слои: `Presentation` → `Application` → `Domain` → `Infrastructure`.
- Используется `Doctrine DBAL`, **не ORM**.
- SQL допустим только в инфраструктурном слое.
- Межмодульные связи — через события и `Symfony Messenger`.
- Ориентируйся на `App\Shared\Presentation\ApiResponse` и существующие контроллеры.

## 3. API

- Префикс API: `/api/v1`.
- Эндпоинты: `kebab-case`.
- JSON-поля: `snake_case`.
- Формат успеха:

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

- Формат ошибки:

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

## 4. Web

- Приложение лежит в `web/`.
- Используется `Next.js 15` с `App Router`.
- UI-компоненты — `web/src/components/`.
- Хуки, утилиты и клиентская логика — `web/src/lib/`.
- Перед созданием нового компонента проверь `web/src/components/ui/` и `web/src/lib/utils/`.

## 5. Mobile

- Приложение лежит в `mobile/`.
- Навигация — через `Expo Router` в `mobile/app/`.
- Общие компоненты — `mobile/components/`.
- Хуки, сторы, API — `mobile/lib/`.
- Перед созданием нового стора или hook проверь существующие `useAuth`, `usePets`, `useMatches`, `useChat`.

## 6. Проверки

После изменений не ограничивайся описанием — выбирай и запускай релевантные проверки по затронутой области.

### Windows (PowerShell)

```powershell
.\run.ps1 lint
.\run.ps1 test-unit
.\run.ps1 test
cd web
npm run lint
cd ..\mobile
npx tsc --noEmit
```

### macOS / Linux

```bash
make lint
make test-unit
make test
cd web
npm run lint
cd ../mobile
npx tsc --noEmit
```

## 7. Нельзя

- Не добавляй `EntityManager`, ORM entities и ORM annotations.
- Не пиши SQL в `Controller` или `Domain`.
- Не обходи общий формат API-ответов.
- Не используй `any` в TypeScript без крайней необходимости.
- Не хардкодь URL, токены, секреты и env-значения.
- Не меняй `vendor/`, `backend/var/`, `web/.next/`, `mobile/dist/`.

## 8. Где искать дополнительные playbook-файлы

- `.github/copilot/skills/learn.md`
- `.github/copilot/skills/brainstorm.md`
- `.github/copilot/skills/clarify.md`

