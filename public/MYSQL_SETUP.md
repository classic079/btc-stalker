# MySQL setup for top-trade persistence

The dashboard charts run without a database. MySQL is only used to keep the largest buys and sells across page reloads.

## 1. Create a database

Create a database and a user that can read and write it. On shared hosting the name often gets a prefix. Use whatever name your host assigns.

## 2. Put the credentials in a gitignored file

```bash
cp public/includes/config.example.php public/includes/secrets.php
```

Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in `secrets.php`. You can use environment variables with those same names instead. Do not put the password in `api-trades.php`.

## 3. Create the table

Open this once, on your own server:

```
/api-trades.php?action=init
```

Expected response:

```json
{"success":true,"message":"Database initialized"}
```

## 4. Check it

```
/api-trades.php?action=stats
/api-trades.php?action=load
```

`load` is empty until the dashboard has saved trades.

## Schema

Table `top_trades`:

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Auto-increment primary key |
| timeframe | VARCHAR(10) | `30d`, `24h`, `12h`, `8h`, `1h` |
| trade_type | ENUM | `buy` or `sell` |
| price | DECIMAL(20,2) | Trade price in USD |
| size | DECIMAL(20,8) | Trade size in BTC |
| usd_value | DECIMAL(20,2) | Total USD value |
| trade_time | BIGINT | JavaScript timestamp (ms) |
| last_update | BIGINT | Last save timestamp |
| created_at | TIMESTAMP | Row creation time |

Shorter windows (10m, 5m, 1m) are not stored. They move too fast to be worth persisting.
