<?php
/**
 * Storefront header: document head, navigation, flash messages, cart panel.
 *
 * Expected (optional) variables: $pageTitle, $pageDescription, $activeNav, $bodyClass.
 */

$pageTitle = $pageTitle ?? APP_NAME;
$pageDescription = $pageDescription ?? 'Browse easy-care houseplants, filter by light and care level, and order online from Urban Jungle.';
$activeNav = $activeNav ?? '';
$bodyClass = $bodyClass ?? '';
$cartSummary = $cartSummary ?? CartService::summary();
$cartCount = (int) $cartSummary['count'];
$cartNotice = flash('cart_notice');
$errorMessage = flash('error');
$successMessage = flash('success');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="icon" href="<?= e(url('assets/images/leaf-favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/tailwind.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body class="storefront <?= e($bodyClass) ?>">
<a class="skip-link" href="#main-content">Skip to content</a>

<div class="announcement-bar">
    <span>Plants delivered with care</span>
    <span class="announcement-dot" aria-hidden="true">•</span>
    <span>Free local delivery on orders over <?= e(money(50)) ?></span>
</div>

<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg container py-2" aria-label="Primary navigation">
        <a class="navbar-brand brand-mark" href="<?= e(url('/index.php')) ?>">
            <span class="brand-icon" aria-hidden="true">
                <svg viewBox="0 0 32 32" role="img" focusable="false">
                    <path d="M16 27c0-7 2-12 9-16-1 9-3 13-9 16Z" fill="#2F6B4F"/>
                    <path d="M16 27C16 18 13 11 5 7c1 10 4 16 11 20Z" fill="#4F8368"/>
                    <path d="M16 28v-9" stroke="#17324D" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="brand-text">
                <span class="brand-name">Urban Jungle</span>
                <span class="brand-sub">Plant shop</span>
            </span>
        </a>

        <div class="header-actions d-flex align-items-center gap-2">
            <a class="admin-link d-none d-lg-inline-flex" href="<?= e(url('/admin/login.php')) ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M4 20c.8-3.7 4-6 8-6s7.2 2.3 8 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                Admin
            </a>
            <button class="btn cart-button" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas"
                    aria-controls="cartOffcanvas" aria-label="Open cart, <?= $cartCount ?> item<?= $cartCount === 1 ? '' : 's' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 4h2l2.4 10.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.6L21 8H6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="10" cy="20" r="1.4" fill="currentColor"/>
                    <circle cx="18" cy="20" r="1.4" fill="currentColor"/>
                </svg>
                <span class="d-none d-sm-inline">Cart</span>
                <span class="cart-count" id="cartCount" aria-live="polite"><?= $cartCount ?></span>
            </button>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNav"
                aria-controls="primaryNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="primaryNav">
            <ul class="navbar-nav mx-auto mb-3 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>" href="<?= e(url('/index.php')) ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'shop' ? 'active' : '' ?>" href="<?= e(url('/shop.php')) ?>">Shop plants</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activeNav === 'care' ? 'active' : '' ?>" href="<?= e(url('/index.php#care')) ?>">Plant care</a>
                </li>
                <li class="nav-item d-lg-none">
                    <a class="nav-link" href="<?= e(url('/admin/login.php')) ?>">Admin</a>
                </li>
            </ul>
        </div>
    </nav>
</header>

<main id="main-content" tabindex="-1">
    <div class="container page-alerts" aria-live="polite">
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Something went wrong.</strong> <?= e($errorMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= e($successMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($cartNotice): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?= e($cartNotice) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>
