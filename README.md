# Money Tracker API (Laravel)

This repository contains a simple Money Tracker API built for a backend assessment. It uses Laravel-style structure (Eloquent models, migrations, controllers, and API routes).

Requirements
- PHP 8+
- Composer
- A database (MySQL/Postgres/SQLite)

Quick setup

1. Install dependencies:

```bash
composer install
```

2. Copy `.env` and set your DB connection.

3. Run migrations:

```bash
php artisan migrate
```

4. Run the server:

```bash
php artisan serve
```

API Endpoints
- `POST /api/users` - create user
- `GET /api/users/{id}` - view user profile (wallets + balances + total)
- `POST /api/wallets` - create wallet
- `GET /api/wallets/{id}` - view wallet (transactions + balance)
- `POST /api/wallets/{wallet}/transactions` - add transaction to wallet

Examples (curl)

1) Create a user

```bash
curl -X POST http://127.0.0.1:8000/api/users \
	-H "Content-Type: application/json" \
	-d '{"name":"Alice","email":"alice@example.com"}'
```

2) Create a wallet for the user (replace user_id with returned id)

```bash
curl -X POST http://127.0.0.1:8000/api/wallets \
	-H "Content-Type: application/json" \
	-d '{"user_id":1,"name":"Business Account"}'
```

3) Add an income transaction to a wallet (replace wallet id)

```bash
curl -X POST http://127.0.0.1:8000/api/wallets/1/transactions \
	-H "Content-Type: application/json" \
	-d '{"type":"income","amount":1500.00,"description":"Client payment"}'
```

4) Add an expense transaction to a wallet

```bash
curl -X POST http://127.0.0.1:8000/api/wallets/1/transactions \
	-H "Content-Type: application/json" \
	-d '{"type":"expense","amount":200.00,"description":"Office supplies"}'
```

5) View user profile (wallets + balances + total)

```bash
curl http://127.0.0.1:8000/api/users/1
```

6) View a single wallet (transactions + balance)

```bash
curl http://127.0.0.1:8000/api/wallets/1
```

Notes
- The API expects JSON request bodies and returns JSON responses.
- Ensure you run `php artisan serve` and configure `.env` before using the endpoints.

