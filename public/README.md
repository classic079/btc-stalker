# BTC Stalker

Documentation for this project is in the repository root [README](../README.md).

This folder is the web root. API keys, database passwords, and other secrets do not belong in these files.

```bash
cp includes/config.example.php includes/secrets.php
cp local-config.example.js local-config.js
```

`secrets.php` and `local-config.js` are gitignored. The Bitcoin charts use public Coinbase market data and run without either file.
