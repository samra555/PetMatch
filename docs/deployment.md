# Deployment

## Requirements

- Docker & Docker Compose v2
- Make

## Quick Start (local)

```bash
make up        # Start all containers
make migrate   # Run DB migrations
make seed      # (optional) seed demo data
```

Access points:
- API:     http://localhost:80
- Web:     http://localhost:3000
- Mobile:  Expo Go / simulator

## Environment Variables

Copy `.env.example` → `.env` in `backend/` and fill in:

| Variable              | Description                        |
|-----------------------|------------------------------------|
| DATABASE_URL          | PostgreSQL DSN                     |
| REDIS_URL             | Redis DSN                          |
| JWT_SECRET            | Secret for signing JWTs            |
| JWT_TTL               | Access token TTL (seconds)         |
| REFRESH_TOKEN_TTL     | Refresh token TTL (seconds)        |
| ELASTICSEARCH_URL     | Elasticsearch node URL             |
| RABBITMQ_DSN          | AMQP DSN for Messenger             |
| MERCURE_URL           | Mercure hub URL                    |
| MERCURE_JWT_SECRET    | Mercure JWT secret                 |
| S3_BUCKET             | S3 bucket name for photos          |
| S3_REGION             | AWS region                         |
| S3_KEY                | AWS access key                     |
| S3_SECRET             | AWS secret key                     |

## Production

```bash
docker compose -f docker/docker-compose.prod.yml up -d
```

CI/CD pipelines (`.github/workflows/`) handle:
- `backend-ci.yml`  — PHPStan, PHPUnit, PHP CS Fixer
- `frontend-ci.yml` — ESLint, TypeScript check, Next.js build
- `mobile-ci.yml`   — Expo build check
- `deploy.yml`      — Deploy to server on push to `main`

