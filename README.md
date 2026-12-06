# BTC Stalker

Real-time Bitcoin desk that watches BTC-USD across several timeframes on one screen. Price, volume, and the largest trades come from Coinbase's public market data. The charts do not need an exchange account or an API key.

![BTC Stalker, live public Coinbase data, no API keys configured](docs/dashboard.png)

The screenshot is one live moment from the public Coinbase feed, with no API keys set. Gold, oil, and the weather strip stay blank until you add your own keys. Nothing in that image is a performance result.

## What it does

- Eight timeframes: 30 days, 24 hours, 12 hours, 8 hours, 1 hour, 10 minutes, 5 minutes, and 1 minute. The default view is 24h, 1h, 5m, and the news column. The others are switches in Settings.
- Live BTC-USD price from the Coinbase Exchange WebSocket. If the socket goes quiet, the page falls back to the public REST ticker.
- Canvas price charts, filled from Coinbase candles on load and then updated by the live trade stream.
- Volume bars, a buy/sell bias gauge, trades per minute, average size, median size, and VWAP.
- The largest buys and sells in each window.
- ETH, XRP, and ADA in the header, from CoinGecko's public price API.
- Optional gold (Twelve Data), WTI oil (OilPriceAPI), and a weather strip (OpenWeatherMap).
- Optional news column. A small PHP proxy reads public RSS feeds.
- Dark and light themes, remembered in the browser.
- Optional MySQL storage so the largest trades survive a refresh. Without a database, those lists still work for the current visit.

## Tech stack

- One page of HTML, CSS, and vanilla JavaScript. The main charts are canvas. `btc-charts.html` is a separate page and uses Chart.js from a CDN.
- PHP for the RSS proxy, the optional commodity and weather proxy, and the optional trades API.
- Coinbase Exchange public WebSocket and REST. CoinGecko public REST for the other coins.
- MySQL, only if you want the top trades saved.

## Run it

PHP 8 with the `curl` and SimpleXML extensions. PDO MySQL is only needed for saved top trades.

```bash
cd public
php -S localhost:8080
```

Open [http://localhost:8080/index.html](http://localhost:8080/index.html).

`index.php` is the same dashboard and sends phones to `mobile.html`. `index.html` stays on the desktop layout.

The charts run with that and nothing else. Type a ZIP in Settings if you want weather, after you add an OpenWeatherMap key.

Gold, oil, weather, and saved trades:

```bash
cp includes/config.example.php includes/secrets.php
```

Fill in `secrets.php`. The same names work as environment variables if you do not create that file. `secrets.php` is gitignored. There is an empty `.env.example` at the repo root with the same names. This app does not load a `.env` file by itself. On shared hosting, `secrets.php` is the straightforward option.

`local-config.example.js` is only for the extra pages: the Home Assistant view, the traffic page, the older news page, and the Firebase migration tool. Copy it to `local-config.js` if you use those. That file is gitignored.

MySQL steps are in [public/MYSQL_SETUP.md](public/MYSQL_SETUP.md).

## Built by

John Horn ([@classic079](https://github.com/classic079)). A personal multi-timeframe Bitcoin desk, built to keep the tape, the volume, and the biggest prints on one screen.

## Layout

`public/` is the web root. `index.html` is the dashboard to open. The repo also has a mobile layout, older page copies, and a couple of unrelated experiments (traffic, a camera page). Those are not required for the Bitcoin charts.

Do not commit `includes/secrets.php`, `local-config.js`, or any `.env` file that has real values.
