<?php
/**
 * Redirect /admin/ to the product list.
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (is_admin()) {
    redirect('/admin/products/index.php');
}

redirect('/admin/login.php');
