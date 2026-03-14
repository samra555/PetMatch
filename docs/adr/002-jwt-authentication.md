# ADR 002 — JWT Authentication

**Status:** Accepted  
**Date:** 2026-03-14

## Context

We need stateless authentication for both web and mobile clients.

## Decision

Use **JWT (JSON Web Tokens)** with short-lived access tokens (15 min) and long-lived refresh tokens (30 days) stored in the `refresh_tokens` table.

- Access token → `Authorization: Bearer <token>` header
- Refresh token → `POST /api/v1/auth/refresh`
- Tokens are signed with HS256 using `JWT_SECRET`

## Consequences

- ✅ Stateless — no session storage needed
- ✅ Works for web and mobile with the same mechanism
- ✅ Refresh tokens can be revoked server-side
- ⚠️ Access token cannot be invalidated before expiry (mitigation: short TTL)

