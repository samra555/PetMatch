# PetMatch 🐾

Платформа для знакомства животных — Tinder для питомцев.

## Технологии

- **Backend**: Symfony 7, PHP 8.3, Doctrine DBAL, PostgreSQL, Redis, Elasticsearch, RabbitMQ, Mercure
- **Web**: Next.js 15, TypeScript, Tailwind CSS
- **Mobile**: Expo (React Native), TypeScript
- **CI/CD**: GitLab CI, Docker, GitLab Container Registry

---

## Быстрый старт

### Mac / Linux
```bash
# 1. Клонировать репозиторий
git clone git@gitlab.com:your-namespace/petmatch.git
cd petmatch

# 2. Активировать git-хуки (один раз)
make hooks

# 3. Всё одной командой: сборка + зависимости + JWT + миграции
make setup
```

### Windows (PowerShell)
```powershell
# 1. Клонировать репозиторий
git clone git@gitlab.com:your-namespace/petmatch.git
cd petmatch

# 2. Активировать git-хуки (один раз)
.\run.ps1 hooks

# 3. Всё одной командой: сборка + зависимости + JWT + миграции
.\run.ps1 setup
```

После этого открывай:
- **API (backend)** → http://localhost
- **Web (Next.js)** → http://localhost:3001
- **RabbitMQ UI** → http://localhost:15672 (guest / guest)
- **Mailpit (email)** → http://localhost:8025 — все отправленные письма ловятся тут

---

## Аутентификация

Поддерживаются **два способа** входа и регистрации:

### 1. Email + Пароль (классический)
- **Регистрация**: `POST /api/v1/auth/register` `{ name, email, password }`
- **Вход**: `POST /api/v1/auth/login` `{ email, password }`

### 2. Email + Код (passwordless)
- **Шаг 1 — запрос кода**: `POST /api/v1/auth/request-code` `{ email, purpose: "login" | "register" }`
  - Отправляет 6-значный код на email (TTL 10 мин, макс 3 запроса за 15 мин)
- **Шаг 2 — подтверждение**: `POST /api/v1/auth/verify-code` `{ email, code, purpose, name? }`
  - Для `register` обязательно поле `name`
  - Возвращает JWT access/refresh токены

> В dev-среде все письма перехватываются Mailpit: http://localhost:8025

---

## Команды

> **Mac/Linux** → `make <команда>`  
> **Windows** → `.\run.ps1 <команда>`  
> Все команды одинаковые, только запускаются по-разному.

| Команда | Mac/Linux | Windows |
|---|---|---|
| Первый запуск | `make setup` | `.\run.ps1 setup` |
| Поднять сервисы | `make up` | `.\run.ps1 up` |
| Остановить сервисы | `make down` | `.\run.ps1 down` |
| Пересобрать образы | `make build` | `.\run.ps1 build` |
| Применить миграции | `make migrate` | `.\run.ps1 migrate` |
| Сгенерировать JWT | `make jwt` | `.\run.ps1 jwt` |
| Все тесты | `make test` | `.\run.ps1 test` |
| Только unit-тесты | `make test-unit` | `.\run.ps1 test-unit` |
| Только functional | `make test-functional` | `.\run.ps1 test-functional` |
| Покрытие кода | `make coverage` | `.\run.ps1 coverage` |
| Линтер | `make lint` | `.\run.ps1 lint` |
| Git-хуки | `make hooks` | `.\run.ps1 hooks` |

---

## Тестирование

### Запуск тестов

```bash
# Mac / Linux
make test-unit        # только unit-тесты (без БД, ~2 сек)
make test             # все тесты
make coverage         # тесты + HTML-отчёт → открой backend/var/coverage/index.html
```

```powershell
# Windows (PowerShell)
.\run.ps1 test-unit
.\run.ps1 test
.\run.ps1 coverage
```

> **Почему не работает `make` на Windows?**
> `make` — Unix-утилита, на Windows её нет. Используй `.\run.ps1` — это полный аналог со всеми теми же командами.
> Если хочешь именно `make` — установи через Chocolatey: `choco install make`

### Структура тестов

```
backend/tests/
├── Unit/
│   ├── Auth/
│   │   ├── Domain/Entity/EmailCodeTest.php        # Доменная сущность OTP-кода
│   │   └── Application/
│   │       ├── Service/OtpServiceTest.php          # Генерация и проверка OTP (rate-limit)
│   │       └── UseCase/
│   │           ├── LoginUseCaseTest.php            # Вход по email + пароль
│   │           ├── RegisterUseCaseTest.php         # Регистрация по email + пароль
│   │           ├── RequestCodeUseCaseTest.php      # Запрос OTP-кода на почту
│   │           └── VerifyCodeUseCaseTest.php       # Подтверждение кода (вход / регистрация)
│   ├── Matching/                                   # Тесты модуля матчинга
│   ├── Pet/                                        # Тесты модуля питомцев
│   └── Shared/                                     # Тесты shared-компонентов (UUID, Email, …)
├── Integration/                                    # Интеграционные тесты (с БД)
└── Functional/                                     # HTTP тесты (полный стек)
    └── Auth/LoginControllerTest.php
```

### Покрытие аутентификации

| Класс | Покрытие | Сценарии |
|---|---|---|
| `LoginUseCase` | 100% | Успех, нет пользователя, нет пароля, неверный пароль |
| `RegisterUseCase` | 100% | Успех, email занят, хэширование пароля, публикаци�� события |
| `RequestCodeUseCase` | 100% | Login/Register: успех и все ошибки |
| `VerifyCodeUseCase` | 100% | Login и Register flows, все граничные случаи |
| `OtpService` | 100% | Генерация, rate-limit, верный/неверный/просроченный код |
| `EmailCode` (entity) | 100% | Все методы домена |

### Как видеть покрытие в реальном времени

```bash
make coverage
# → открой: backend/var/coverage/index.html
```

Зелёный = ≥ 80%, жёлтый = 50–80%, красный = < 50%.



## Рабочий процесс (Git Flow)

### Правило одно: в `main` только через Merge Request

```
feature/12-add-photo  ──MR──→  main  ──(кнопка)──→  прод
```

### Шаг за шагом

**1. Создать задачу**

GitLab → Issues → New issue → шаблон **Standard**
Допустим получилась задача **#12**.

**2. Создать ветку из задачи**

Прямо на странице Issue нажать **"Create branch"** — GitLab предложит имя вида `12-add-pet-photo`. Или вручную:

```bash
git checkout main && git pull
git checkout -b 12-add-pet-photo
```

**3. Написать код и коммитить**

Ссылаться на задачу через `#номер` в сообщении коммита:

```bash
git commit -m "feat: add pet photo upload endpoint #12"
git commit -m "test: cover photo upload #12"
```

**4. Запушить ветку**

```bash
git push -u origin 12-add-pet-photo
```

GitLab запустит pipeline: `lint → test`.

**5. Создать Merge Request**

GitLab предложит ссылку на MR сразу после пуша. В описании MR написать:

```
Closes #12
```

Задача закроется автоматически после мержа.

**6. После мержа в main**

GitLab запустит полный pipeline: `lint → test → build → deploy:prod`.
Последний шаг — **кнопка ▶ deploy:prod** — нажать вручную когда готов к релизу.

---

## CI/CD Pipeline

```
feature/*   →  [lint]  [test]
                              ↓ Merge Request → main
main        →  [lint]  [test]  →  [build]  →  [deploy:prod 🔘]
```

| Стадия | Джобы | Триггер |
|---|---|---|
| `lint` | `backend:lint`, `web:lint`, `mobile:lint` | MR или пуш в `main` |
| `test` | `backend:test` (PostgreSQL + Redis) | MR или пуш в `main` |
| `build` | `build:backend`, `build:web` → GitLab Registry | Только `main` |
| `deploy` | `deploy:prod` | Только `main`, **вручную** |

---

## Настройка GitLab (один раз)

### Переменные CI/CD

`Settings → CI/CD → Variables`:

| Переменная | Описание |
|---|---|
| `SSH_PRIVATE_KEY` | Приватный SSH-ключ для подключения к серверу |
| `DEPLOY_HOST` | IP или hostname продакшн-сервера |
| `DEPLOY_USER` | SSH-пользователь на сервере |
| `APP_SECRET` | Symfony APP_SECRET |
| `POSTGRES_PASSWORD` | Пароль базы данных |
| `JWT_PASSPHRASE` | Парольная фраза JWT |
| `NEXT_PUBLIC_API_URL` | URL backend-а для фронта |

### Защита ветки main

`Settings → Repository → Protected branches`:

| Ветка | Allowed to merge | Allowed to push | Allowed to force push |
|---|---|---|---|
| `main` | Maintainers | No one | ❌ Выключить |

### Связь коммитов с задачами

| В тексте коммита / описании MR | Действие |
|---|---|
| `#12` | Ссылка на задачу |
| `Closes #12` | Закрывает задачу при мерже |
| `Fixes #12` | То же самое |
| `Related to #12` | Ссылается, не закрывает |

---

## Продакшн-сервер (первый запуск)

```bash
# 1. Клонировать репо на сервер
git clone git@gitlab.com:your-namespace/petmatch.git /opt/petmatch
cd /opt/petmatch

# 2. Создать .env из шаблона и заполнить
cp docker/.env.prod.example docker/.env
nano docker/.env

# 3. Сгенерировать JWT-ключи
mkdir -p backend/config/jwt
openssl genpkey -algorithm RSA -out backend/config/jwt/private.pem -pkeyopt rsa_keygen_bits:2048
openssl rsa -pubout -in backend/config/jwt/private.pem -out backend/config/jwt/public.pem

# 4. Первый запуск
docker compose -f docker/docker-compose.deploy.yml up -d
```

---

## Документация

Смотри папку `/docs`:

- `architecture.md` — архитектура приложения
- `database-schema.md` — схема базы данных
- `api-conventions.md` — соглашения по API
- `deployment.md` — деплой
- `adr/` — архитектурные решения (ADR)

---


```powershell
.\run.ps1 hooks
```


## AI

Стартовое сообщение:

Следуй .github/copilot-instructions.md и AGENTS.md. Если область новая — сначала используй learn.
Если нужно объяснить текущее поведение — сначала clarify. Если нужно спроектировать решение — сначала brainstorm. 
Работай минимальными изменениями, используй существующие паттерны. 
Если видишь более сильный или более безопасный вариант реализации, сначала предложи его, коротко объясни trade-offs и уточни, точно ли нужен исходный путь.
После изменений прогоняй релевантные проверки и в конце перечисляй измененные файлы и результаты проверок. Отвечай по-русски.


Для быстрого старта AI-агента используй файлы:

- `AGENTS.md` — главный справочник по проекту
- `.github/copilot-instructions.md` — краткие инструкции именно для Copilot
- `.github/copilot/skills/` — playbook-файлы `learn`, `brainstorm`, `clarify`

> Важно: команда `make hooks` / `.\run.ps1 hooks` подключает только реальные git hooks из `.githooks/`. Для Copilot основными файлами остаются `AGENTS.md`, `.github/copilot-instructions.md` и `.github/copilot/skills/`.

