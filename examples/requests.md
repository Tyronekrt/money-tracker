# Example HTTP Requests

These are example `curl` commands demonstrating how to use the Money Tracker API.

Create user

```bash
curl -X POST http://127.0.0.1:8000/api/users \
  -H "Content-Type: application/json" \
  -d '{"name":"Alice","email":"alice@example.com"}'
```

Create wallet

```bash
curl -X POST http://127.0.0.1:8000/api/wallets \
  -H "Content-Type: application/json" \
  -d '{"user_id":1,"name":"Main Wallet"}'
```

Add transaction (income)

```bash
curl -X POST http://127.0.0.1:8000/api/wallets/1/transactions \
  -H "Content-Type: application/json" \
  -d '{"type":"income","amount":1200.00,"description":"Service revenue"}'
```

Add transaction (expense)

```bash
curl -X POST http://127.0.0.1:8000/api/wallets/1/transactions \
  -H "Content-Type: application/json" \
  -d '{"type":"expense","amount":75.50,"description":"Utilities"}'
```

View user profile

```bash
curl http://127.0.0.1:8000/api/users/1
```

View wallet

```bash
curl http://127.0.0.1:8000/api/wallets/1
```
