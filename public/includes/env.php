<?php
/**
 * Loads optional local secrets, then exposes btc_secret().
 *
 * Copy includes/config.example.php to includes/secrets.php (gitignored)
 * or set the same names as environment variables.
 * secrets.php wins when it defines a non-empty constant.
 */

$btcSecretsFile = __DIR__ . '/secrets.php';
if (is_file($btcSecretsFile)) {
    require_once $btcSecretsFile;
}

function btc_secret($name, $default = '') {
    if (defined($name)) {
        $value = constant($name);
        if ($value !== null && $value !== '') {
            return (string) $value;
        }
    }

    $env = getenv($name);
    if ($env !== false && $env !== '') {
        return (string) $env;
    }

    return (string) $default;
}
