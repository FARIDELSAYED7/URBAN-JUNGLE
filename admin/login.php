<?php
/**
 * Administrator sign-in.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (is_admin()) {
    redirect('/admin/products/index.php');
}

$error = null;
$email = '';

if (is_post()) {
    csrf_guard();

    $email = input_string($_POST, 'email');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' || $password === '') {
        $error = 'Enter both your email address and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        // Slow down repeated guessing without revealing whether the account exists.
        usleep(250000);
        if (attempt_admin_login($email, $password)) {
            flash('success', 'Signed in as administrator.');
            redirect('/admin/products/index.php');
        }
        $error = 'Those credentials did not match an administrator account.';
    }
}

$pageTitle = 'Administrator sign-in';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="<?= e(url('assets/images/leaf-favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/tailwind.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="admin-body">
<main class="admin-login">
    <div class="admin-login__card">
        <a class="brand-mark mb-4" href="<?= e(url('/index.php')) ?>">
            <span class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 32 32" focusable="false">
                    <path d="M16 27c0-7 2-12 9-16-1 9-3 13-9 16Z" fill="#2F6B4F"/>
                    <path d="M16 27C16 18 13 11 5 7c1 10 4 16 11 20Z" fill="#4F8368"/>
                    <path d="M16 28v-9" stroke="#17324D" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="brand-text">
                <span class="brand-name">Urban Jungle</span>
                <span class="brand-sub">Store administration</span>
            </span>
        </a>

        <h1>Sign in</h1>
        <p class="text-muted small mb-4">Product management is restricted to store administrators.</p>

        <?php if ($error !== null): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('/admin/login.php')) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" autocomplete="username"
                       required value="<?= e($email) ?>" autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                       autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn btn-jungle w-100">Sign in</button>
        </form>

        <div class="admin-login__hint mt-4">
            <strong>Coursework demo:</strong> use the administrator account created by
            <code>database/seed.php</code>. Credentials and password-reset steps are in
            <code>docs/setup.md</code> — change them before sharing the project.
        </div>

        <a class="d-inline-block mt-3 small" href="<?= e(url('/index.php')) ?>">← Back to the store</a>
    </div>
</main>
</body>
</html>
