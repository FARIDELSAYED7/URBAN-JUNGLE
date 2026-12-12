<?php
/**
 * Session-bound CSRF protection for state-changing requests.
 */

declare(strict_types=1);

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_is_valid(?string $token): bool
{
    return is_string($token)
        && $token !== ''
        && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

/** Fetch the token from a header or the request body. */
function csrf_from_request(): ?string
{
    $header = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (is_string($header) && $header !== '') {
        return $header;
    }

    $data = request_data();
    $token = $data['csrf_token'] ?? null;
    return is_string($token) ? $token : null;
}

/** Abort a browser form submission when the token is missing or stale. */
function csrf_guard(): void
{
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_is_valid(is_string($token) ? $token : null)) {
        http_response_code(419);
        exit('Your session expired while the page was open. Please go back, refresh, and try again.');
    }
}

/** Abort an API call with a JSON error when the token is missing or stale. */
function csrf_api_guard(): void
{
    if (!csrf_is_valid(csrf_from_request())) {
        json_response([
            'ok'      => false,
            'message' => 'Your session expired. Please refresh the page and try again.',
        ], 419);
    }
}
