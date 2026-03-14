# ADR 003 — Elasticsearch for Search

**Status:** Accepted  
**Date:** 2026-03-14

## Context

Pet discovery requires full-text search on name/breed/description and geo-distance filtering. PostgreSQL `ILIKE` + PostGIS can handle early load but won't scale well.

## Decision

Use **Elasticsearch 8** as the primary search backend via `ElasticsearchSearchRepository`. PostgreSQL remains the source of truth; pets are indexed via `PetIndexer` on `PetCreatedEvent` / `PetUpdatedEvent`.

`DbalSearchRepository` is kept as a fallback/simple filter implementation.

## Consequences

- ✅ Full-text + geo-distance in a single query
- ✅ Relevance scoring built-in
- ⚠️ Adds operational complexity (another service to run)
- ⚠️ Index can lag behind DB — acceptable for search use case

