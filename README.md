# PetMatch 🐾

Платформа для знакомства животных — Tinder для питомцев.

## Технологии

- **Backend**: Symfony 7, PHP 8.3, Doctrine DBAL, PostgreSQL, Redis, Elasticsearch, RabbitMQ, Mercure
- **Web**: Next.js 15, TypeScript, Tailwind CSS
- **Mobile**: Expo (React Native), TypeScript
- **CI/CD**: GitLab CI, Docker, GitLab Container Registry

---

## Быстрый старт

```bash
# 1. Клонировать репозиторий
git clone git@gitlab.com:your-namespace/petmatch.git
cd petmatch

# 2. Активировать git-хуки (один раз после клона)
make hooks

# 3. Поднять локальное окружение
make up
make migrate

# 4. Запустить тесты
make test
```

---

## Команды Makefile

| Команда | Описание |
|---|---|
| `make up` | Поднять все сервисы (Docker) |
| `make down` | Остановить сервисы |
| `make build` | Пересобрать образы |
| `make migrate` | Применить миграции |
| `make test` | Запустить PHPUnit |
| `make lint` | PHP-CS-Fixer + PHPStan |
| `make hooks` | Активировать git-хуки (после клона) |
| `make web-dev` | Запустить Next.js в dev-режиме |
| `make mobile-dev` | Запустить Expo |

---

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
