# Architecture Overview

## Approach: Modular Monolith

PetMatch is built as a **modular monolith** — a single deployable PHP application divided into
strictly bounded modules that communicate only through an explicit Event Bus.

```
┌─────────────────────────────────────────────────────┐
│                    HTTP Request                      │
│                        │                            │
│              ┌──────────▼──────────┐                │
│              │   Symfony Kernel    │                │
│              └──────────┬──────────┘                │
│                         │                           │
│   ┌──────┐  ┌──────┐  ┌▼──────┐  ┌──────────────┐  │
│   │ Auth │  │ User │  │  Pet  │  │   Matching   │  │
│   └──┬───┘  └──┬───┘  └───┬───┘  └──────┬───────┘  │
│      │         │           │             │          │
│   ┌──▼─────────▼───────────▼─────────────▼───────┐  │
│   │              Event Bus (Messenger)            │  │
│   └──────────────────────┬────────────────────────┘  │
│                          │                           │
│              ┌───────────▼───────────┐              │
│              │ Chat / Notification / │              │
│              │ Search / Moderation   │              │
│              └───────────────────────┘              │
└─────────────────────────────────────────────────────┘
```

## Layer Structure (per module)

| Layer            | Responsibility                                  |
|------------------|-------------------------------------------------|
| **Presentation** | HTTP controllers, Console commands, Middleware  |
| **Application**  | Use Cases, DTOs, Application Services           |
| **Domain**       | Entities, Value Objects, Domain Events          |
| **Infrastructure**| DB repositories, external services, adapters  |

## Tech Stack

| Component     | Technology                     |
|---------------|--------------------------------|
| Backend       | PHP 8.3 + Symfony 7            |
| Database      | PostgreSQL 16                  |
| Cache         | Redis 7                        |
| Search        | Elasticsearch 8                |
| Queue         | RabbitMQ                       |
| Realtime      | Mercure                        |
| Web Frontend  | Next.js 15 (App Router)        |
| Mobile        | Expo (React Native)            |
| API Types     | Shared TypeScript package      |

