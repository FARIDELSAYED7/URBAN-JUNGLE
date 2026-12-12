<?php
/**
 * Administrator authentication and route protection.
 */

declare(strict_types=1);

function current_admin(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    static $admin = null;
    if ($admin !== null) {
        return $admin;
    }

    $stmt = db()->prepare('SELECT id, full_name, email, role FROM users WHERE id = ? AND role = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['admin_id'], 'admin']);
    $admin = $stmt->fetch() ?: null;

    if ($admin === null) {
        unset($_SESSION['admin_id']);
    }

    return $admin;
}

function is_admin(): bool
{
    return current_admin() !== null;
}

/** Gate an admin page: browsers are redirected, API callers get a 403. */
function require_admin(bool $asJson = false): array
{
    $admin = current_admin();
    if ($admin !== null) {
        return $admin;
    }

    if ($asJson) {
        json_response(['ok' => false, 'message' => 'Administrator sign-in required.'], 403);
    }

    flash('error', 'Please sign in to open the administration area.');
    redirect('/admin/login.php');
}

function attempt_admin_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id, password_hash FROM users WHERE email = ? AND role = ? LIMIT 1');
    $stmt->execute([mb_strtolower($email), 'admin']);
    $user = $stmt->fetch();

    if ($user === false || !password_verify($password, (string) $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $user['id'];
    $_SESSION['admin_last_seen'] = time();
    return true;
}

function admin_logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
    }

    session_destroy();
}
