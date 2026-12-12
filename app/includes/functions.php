<?php
/**
 * Shared view / request helpers.
 */

declare(strict_types=1);

/** HTML-escape a value for safe output. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Absolute URL for an application path (honours APP_BASE_URL). */
function url(string $path = '/'): string
{
    if ($path === '') {
        return BASE_URL === '' ? '/' : BASE_URL;
    }

    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    return BASE_URL . '/' . ltrim($path, '/');
}

/** Versioned asset URL so browsers pick up CSS/JS changes. */
function asset(string $path): string
{
    $file = __DIR__ . '/../../public/' . ltrim($path, '/');
    if (!is_file($file)) {
        $file = __DIR__ . '/../../' . ltrim($path, '/');
    }

    $version = is_file($file) ? (string) filemtime($file) : '1';
    return url($path) . '?v=' . $version;
}

/** Format a decimal amount with the configured currency symbol. */
function money(string|float|int $amount): string
{
    return CURRENCY_SYMBOL . number_format((float) $amount, 2);
}

/** Convert a decimal string/float to integer cents without float drift where possible. */
function to_cents(string|float|int $amount): int
{
    return (int) round(((float) $amount) * 100);
}

/** Convert integer cents back to a DB-safe decimal string. */
function cents_to_decimal(int $cents): string
{
    return number_format($cents / 100, 2, '.', '');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Store a one-shot flash message. */
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

/** Emit a JSON response and stop. */
function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

/** Read a JSON request body, falling back to form-encoded data. */
function request_data(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_contains($contentType, 'application/json')) {
        $decoded = json_decode((string) file_get_contents('php://input'), true);
        return is_array($decoded) ? $decoded : [];
    }

    return $_POST;
}

function input_string(array $source, string $key, string $default = ''): string
{
    return isset($source[$key]) && is_scalar($source[$key]) ? trim((string) $source[$key]) : $default;
}

/** Build a products image URL, falling back to the placeholder. */
function product_image(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '' || !preg_match('#^assets/images/products/[A-Za-z0-9._-]+$#', $path)) {
        $path = DEFAULT_PRODUCT_IMAGE;
    }

    return url($path);
}

function product_slug(string $value): string
{
    $slug = strtolower(trim($value));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-') ?: 'plant';
}

function old(array $source, string $key, string $default = ''): string
{
    return e(input_string($source, $key, $default));
}

/** Render a small plant-care badge. */
function care_badge(string $level): string
{
    $map = [
        'Easy'     => 'success',
        'Moderate' => 'warning',
        'Advanced' => 'danger',
    ];
    $tone = $map[$level] ?? 'secondary';
    return '<span class="badge text-bg-' . $tone . '">' . e($level) . '</span>';
}
