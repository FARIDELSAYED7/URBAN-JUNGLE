<?php
/**
 * End the administrator session. POST-only to avoid link-triggered sign-outs.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (!is_post()) {
    redirect('/admin/products/index.php');
}

csrf_guard();
admin_logout();

// Start a fresh session so the flash message survives the destroy.
session_start();
flash('success', 'You have been signed out.');

redirect('/admin/login.php');
