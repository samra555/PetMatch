# API Conventions

## Base URL
```
/api/v1
```

## Response Envelope

All responses follow this structure:

```json
{
  "data": { ... },
  "meta": {
    "page": 1,
    "per_page": 20,
    "total": 100,
    "total_pages": 5
  }
}
```

Error responses:
```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Human-readable message",
    "violations": { "field": ["error message"] }
  }
}
```

## HTTP Status Codes

| Status | Meaning                          |
|--------|----------------------------------|
| 200    | OK — read / update succeeded     |
| 201    | Created — resource created       |
| 204    | No Content — delete succeeded    |
| 400    | Bad Request — validation error   |
| 401    | Unauthorized — missing/invalid token |
| 403    | Forbidden — insufficient rights  |
| 404    | Not Found                        |
| 422    | Unprocessable Entity — domain error |
| 500    | Internal Server Error            |

## Authentication

All protected routes require:
```
Authorization: Bearer <access_token>
```

Tokens are obtained from `POST /api/v1/auth/login` or `POST /api/v1/auth/register`.  
Refresh via `POST /api/v1/auth/refresh`.

## Pagination

Query params: `?page=1&per_page=20`

## Naming Conventions

- Routes: `kebab-case` (`/api/v1/pet-photos`)
- JSON fields: `snake_case`
- UUIDs for all IDs

