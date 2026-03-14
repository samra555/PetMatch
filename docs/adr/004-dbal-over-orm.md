# ADR 004 — Doctrine DBAL over ORM

**Status:** Accepted  
**Date:** 2026-03-14

## Context

We follow Clean Architecture — Domain Entities must be plain PHP objects with no framework dependencies. Doctrine ORM requires annotations/attributes on domain entities and manages their lifecycle, violating this constraint.

## Decision

Use **Doctrine DBAL** only (raw SQL via query builder). Domain Entities are hydrated manually via `ReflectionHydrator`. Repositories are implemented as `Dbal*Repository` classes in the Infrastructure layer.

## Consequences

- ✅ Domain entities are pure PHP — no ORM magic
- ✅ Full control over SQL — easier to optimise queries
- ✅ Repository pattern enforced naturally
- ⚠️ More boilerplate: manual hydration, no lazy loading
- ⚠️ Schema changes require manual migrations

