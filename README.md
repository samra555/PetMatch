# PetMatch 🐾

Платформа для знакомства животных — Tinder для питомцев.

## Технологии

- **Backend**: Symfony 7, PHP 8.3, Doctrine DBAL, PostgreSQL, Redis, Elasticsearch, RabbitMQ, Mercure
- **Web**: Next.js 14, TypeScript, Tailwind CSS
- **Mobile**: Expo (React Native), TypeScript

## Архитектура

Модульный монолит с Clean Architecture (4 слоя: Presentation, Application, Domain, Infrastructure).

## Запуск

```bash
make up        # Поднять все сервисы
make migrate   # Применить миграции
make test      # Запустить тесты
```

## Документация

Смотри папку `/docs`.

