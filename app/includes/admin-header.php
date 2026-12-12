<?php
/**
 * Administration header. Expects $pageTitle and optionally $activeAdminNav.
 */

$pageTitle = $pageTitle ?? 'Administration';
$activeAdminNav = $activeAdminNav ?? 'products';
$admin = current_admin();
$flashSuccess = flash('success');
$flashError = flash('error');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?> Admin</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="<?= e(url('assets/images/leaf-favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/tailwind.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="admin-body">
<header class="admin-header">
    <nav class="navbar navbar-expand-lg container py-2" aria-label="Administration navigation">
        <a class="navbar-brand" href="<?= e(url('/admin/products/index.php')) ?>">
            <span class="brand-icon brand-icon--light" aria-hidden="true" style="width:36px;height:36px;border-radius:10px">
                <svg viewBox="0 0 32 32" width="22" height="22" focusable="false">
                    <path d="M16 27c0-7 2-12 9-16-1 9-3 13-9 16Z" fill="#A9C2B3"/>
                    <path d="M16 27C16 18 13 11 5 7c1 10 4 16 11 20Z" fill="#7BA28E"/>
                    <path d="M16 28v-9" stroke="#F4F7F5" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </span>
            Urban Jungle
            <span class="admin-badge ms-2">Admin</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                aria-controls="adminNav" aria-expanded="false" aria-label="Toggle administration menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto ms-lg-4 mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $activeAdminNav === 'products' ? 'active' : '' ?>"
                       href="<?= e(url('/admin/products/index.php')) ?>">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeAdminNav === 'orders' ? 'active' : '' ?>"
                       href="<?= e(url('/admin/orders/index.php')) ?>">Orders</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3 flex-wrap">
                <a class="nav-link px-0" href="<?= e(url('/index.php')) ?>" target="_blank" rel="noopener">View store ↗</a>
                <?php if ($admin !== null): ?>
                    <span class="small text-white-50 d-none d-lg-inline"><?= e($admin['email']) ?></span>
                <?php endif; ?>
                <form method="post" action="<?= e(url('/admin/logout.php')) ?>" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-light rounded-pill px-3">Sign out</button>
                </form>
            </div>
        </div>
    </nav>
</header>

<main class="admin-shell">
    <div class="container">
        <?php if ($flashSuccess): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= e($flashSuccess) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($flashError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= e($flashError) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
