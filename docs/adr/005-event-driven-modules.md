# ADR 005 — Event-Driven Modules

**Status:** Accepted  
**Date:** 2026-03-14

## Context

Modules must not import each other's classes directly (no coupling). Yet they need to react to each other's events: e.g., when a match occurs the Chat module must create a conversation and the Notification module must notify users.

## Decision

Use **Symfony Messenger** as the Event Bus (`EventBusInterface`). Domain Events are dispatched after successful use-case execution. Listener classes in `Application/Listener/` of the consumer module subscribe to these events.

Async transport: **RabbitMQ** (AMQP) for events that don't need to be synchronous.

Example flow:
```
SwipeUseCase → PetsMatchedEvent
                 ├── OnPetsMatchedCreateConversation  (Chat module)
                 └── OnPetsMatchedNotify              (Notification module)
```

## Consequences

- ✅ Modules are fully decoupled — communicate by events, not imports
- ✅ Easy to add new subscribers without touching existing code
- ✅ Async handlers don't block the HTTP response
- ⚠️ Event contracts must be kept backward-compatible
- ⚠️ Async failures require retry/dead-letter queue monitoring

