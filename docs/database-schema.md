# Database Schema

All tables use `UUID` primary keys. Timestamps are `TIMESTAMPTZ`.

## users
| Column       | Type           | Notes                  |
|--------------|----------------|------------------------|
| id           | UUID PK        |                        |
| email        | VARCHAR(255)   | unique                 |
| password     | VARCHAR(255)   | bcrypt hash            |
| name         | VARCHAR(100)   |                        |
| avatar_url   | TEXT           | nullable               |
| created_at   | TIMESTAMPTZ    | default now()          |
| updated_at   | TIMESTAMPTZ    |                        |

## pets
| Column       | Type           | Notes                             |
|--------------|----------------|-----------------------------------|
| id           | UUID PK        |                                   |
| owner_id     | UUID FK→users  |                                   |
| name         | VARCHAR(100)   |                                   |
| species      | VARCHAR(50)    | dog/cat/bird/rabbit/other         |
| breed        | VARCHAR(100)   |                                   |
| gender       | VARCHAR(10)    | male/female                       |
| age_months   | INT            |                                   |
| description  | TEXT           | nullable                          |
| location     | POINT          | nullable (lat, lng)               |
| created_at   | TIMESTAMPTZ    |                                   |

## pet_photos
| Column     | Type        | Notes          |
|------------|-------------|----------------|
| id         | UUID PK     |                |
| pet_id     | UUID FK→pets|                |
| url        | TEXT        |                |
| is_primary | BOOLEAN     | default false  |
| created_at | TIMESTAMPTZ |                |

## swipes
| Column        | Type         | Notes                |
|---------------|--------------|----------------------|
| id            | UUID PK      |                      |
| pet_id        | UUID FK→pets |                      |
| target_pet_id | UUID FK→pets |                      |
| liked         | BOOLEAN      |                      |
| created_at    | TIMESTAMPTZ  |                      |

## matches
| Column          | Type           | Notes        |
|-----------------|----------------|--------------|
| id              | UUID PK        |              |
| pet_id_1        | UUID FK→pets   |              |
| pet_id_2        | UUID FK→pets   |              |
| conversation_id | UUID FK→conv.  | nullable     |
| matched_at      | TIMESTAMPTZ    |              |

## conversations
| Column     | Type           | Notes    |
|------------|----------------|----------|
| id         | UUID PK        |          |
| match_id   | UUID FK→matches|          |
| created_at | TIMESTAMPTZ    |          |

## messages
| Column          | Type               | Notes          |
|-----------------|--------------------|----------------|
| id              | UUID PK            |                |
| conversation_id | UUID FK→conv.      |                |
| sender_id       | UUID FK→users      |                |
| content         | TEXT               |                |
| is_read         | BOOLEAN            | default false  |
| sent_at         | TIMESTAMPTZ        |                |

## notifications
| Column     | Type        | Notes                          |
|------------|-------------|--------------------------------|
| id         | UUID PK     |                                |
| user_id    | UUID FK→users|                               |
| type       | VARCHAR(50) | match/message/system           |
| message    | TEXT        |                                |
| payload    | JSONB       |                                |
| is_read    | BOOLEAN     | default false                  |
| created_at | TIMESTAMPTZ |                                |

## reports
| Column      | Type        | Notes                           |
|-------------|-------------|---------------------------------|
| id          | UUID PK     |                                 |
| reporter_id | UUID FK→users|                               |
| target_type | VARCHAR(20) | user/pet/message                |
| target_id   | UUID        |                                 |
| reason      | VARCHAR(50) | spam/abuse/fake/other           |
| comment     | TEXT        | nullable                        |
| status      | VARCHAR(20) | pending/resolved/dismissed      |
| created_at  | TIMESTAMPTZ |                                 |

