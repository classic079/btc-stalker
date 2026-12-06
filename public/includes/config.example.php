<?php
/**
 * Copy this file to secrets.php and fill in your own values.
 * secrets.php is gitignored. Leave a value empty to turn that integration off.
 *
 * The Bitcoin charts use Coinbase's public market data and do not need any of these.
 * You can set the same names as environment variables instead of creating secrets.php.
 */

// Twelve Data — gold price (XAU/USD). https://twelvedata.com
define('TWELVE_API_KEY', '');

// OilPriceAPI — WTI crude. https://www.oilpriceapi.com
define('OIL_API_KEY', '');

// OpenWeatherMap — header weather. https://openweathermap.org/api
define('WEATHER_API_KEY', '');

// MySQL for optional top-trade persistence (api-trades.php).
define('DB_HOST', 'localhost');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');

// Realtime Database origin only, no path and no trailing slash.
// Used only by the one-time migration script. Leave empty to skip it.
define('FIREBASE_DATABASE_URL', '');
