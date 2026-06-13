# AuthAPI — Laravel RESTful API with Session Handling

A Laravel 12 REST API for tracking user interactions across sessions, built with Laravel Sanctum for token-based authentication.

---

## Requirements

- PHP 8.2+
- Composer
- MySQL (XAMPP recommended)

---

## Setup

### 1. Clone / unzip the project into your web root

```bash
# Example using XAMPP
F:\xampp\htdocs\AuthAPI
```

### 2. Install dependencies

```bash
composer install
```

### 3. Copy environment file

```bash
cp .env.example .env
```

### 4. Configure `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=auth_api
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate app key

```bash
php artisan key:generate
```

### 6. Create the database

```sql
CREATE DATABASE auth_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Start the server

```bash
php artisan serve
# or via XAMPP: http://localhost/AuthAPI/public
```

---

## API Endpoints

All endpoints return JSON. Protected routes require the header:
```
Authorization: Bearer <token>
```

### Authentication

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/api/register` | No | Register a new user |
| POST | `/api/login` | No | Login and receive a token |
| POST | `/api/logout` | Yes | Revoke current token |
| GET | `/api/me` | Yes | Get authenticated user info |

#### POST /api/register

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "secret123",
  "password_confirmation": "secret123"
}
```

#### POST /api/login

```json
{
  "email": "john@example.com",
  "password": "secret123"
}
```

**Response:**
```json
{
  "message": "Login successful.",
  "token": "1|abc123...",
  "token_type": "Bearer",
  "user": { "id": 1, "name": "John Doe", "email": "john@example.com" }
}
```

---

### Interaction Logging

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/api/interactions` | Yes | Log an interaction |
| GET | `/api/interactions` | Yes | Get all interactions (paginated) |
| GET | `/api/interactions/stats` | Yes | Get event counts grouped by type |

#### POST /api/interactions

```json
{
  "page_url": "https://example.com/products",
  "event_type": "click",
  "event_data": { "element": "btn-add-to-cart", "product_id": 42 }
}
```

Automatically stores `ip_address` and `user_agent` from the request.

#### GET /api/interactions

Optional query params:
- `event_type=click` — filter by event type
- `from=2026-01-01` — filter from date
- `to=2026-06-30` — filter to date
- `per_page=15` — results per page (default 15)

#### GET /api/interactions/stats

**Sample response:**
```json
{
  "stats": {
    "click": 20,
    "scroll": 5,
    "page_view": 12,
    "form_submit": 3
  },
  "total": 40
}
```

---

### Session Tracking (Bonus)

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/sessions` | Yes | Last 5 sessions for the user |

**Sample response:**
```json
{
  "sessions": [
    {
      "token_id": 3,
      "token_name": "api-token",
      "session_start": "2026-06-13T08:00:00.000000Z",
      "last_used_at": "2026-06-13T09:15:00.000000Z",
      "is_current": true
    }
  ]
}
```

---

## Error Responses

All errors return JSON:

```json
{ "message": "Validation failed.", "errors": { "email": ["The email field is required."] } }
{ "message": "Unauthenticated. Please provide a valid token." }
{ "message": "Resource not found." }
```

---

## Logging

All API requests and errors are written to `storage/logs/laravel.log`.
