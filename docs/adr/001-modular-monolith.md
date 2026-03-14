# ADR 001 — Modular Monolith

**Status:** Accepted  
**Date:** 2026-03-14

## Context

We need a backend architecture that allows multiple domains (Auth, Pet, Matching, Chat…) to evolve independently while keeping deployment simple for an early-stage product.

## Decision

Use a **Modular Monolith** — a single Symfony application split into bounded modules. Each module owns its Presentation / Application / Domain / Infrastructure layers. Cross-module communication happens **only** via Domain Events dispatched on the Event Bus.

## Consequences

- ✅ Single deployment unit — simple Docker setup
- ✅ Clear boundaries make future microservice extraction straightforward
- ✅ No network overhead between modules
- ⚠️ Requires discipline to avoid direct cross-module class imports

