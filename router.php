<?php
/**
 * Router for PHP's built-in server.
 *
 * Usage: php -S 127.0.0.1:8000 router.php
 *
 * Blocks direct downloads of application source, database scripts and docs,
 * then lets the built-in server handle everything else normally.
 */

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Never expose dotfiles or dot-directories (.git, .env, editor state).
if (preg_match('#(^|/)\.#', $path)) {
    http_response_code(404);
    exit('Not found');
}

$blockedPrefixes = ['/app/', '/database/', '/docs/', '/scripts/', '/node_modules/'];
$blockedFiles = [
    '/README.md',
    '/package.json',
    '/package-lock.json',
    '/tailwind.config.js',
    '/.gitignore',
];

foreach ($blockedPrefixes as $prefix) {
    if (str_starts_with($path, $prefix)) {
        http_response_code(404);
        exit('Not found');
    }
}

if (in_array($path, $blockedFiles, true)) {
    http_response_code(404);
    exit('Not found');
}

return false;
