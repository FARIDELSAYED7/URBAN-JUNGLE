<?php
/**
 * Application configuration.
 *
 * Values may be overridden with environment variables so the same code runs in
 * the course lab (XAMPP/MAMP) and on a local development machine.
 */

declare(strict_types=1);

function env_value(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

define('APP_NAME', 'Urban Jungle');
define('APP_TAGLINE', 'Plants that make a house feel alive.');
define('BASE_URL', rtrim((string) env_value('APP_BASE_URL', ''), '/'));
define('CURRENCY_SYMBOL', (string) env_value('APP_CURRENCY', '$'));
define('MAX_CART_QUANTITY', (int) env_value('APP_MAX_CART_QTY', '10'));
define('DEFAULT_PRODUCT_IMAGE', 'assets/images/products/placeholder.svg');

define('LIGHT_LEVELS', ['Low', 'Medium Indirect', 'Bright Indirect']);
define('CARE_LEVELS', ['Easy', 'Moderate', 'Advanced']);
define('ORDER_STATUSES', ['pending', 'confirmed', 'fulfilled', 'cancelled']);

// Show detailed errors locally, but never leak SQL or stack traces to visitors.
define('APP_DEBUG', filter_var(env_value('APP_DEBUG', '0'), FILTER_VALIDATE_BOOL));
