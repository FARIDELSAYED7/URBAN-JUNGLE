<?php
/**
 * Deactivate (soft-delete) a product. POST only, admin only.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_admin();

if (!is_post()) {
    redirect('/admin/products/index.php');
}

csrf_guard();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$id = $id === false ? 0 : (int) $id;
$product = $id > 0 ? ProductService::find($id) : null;

if ($product === null) {
    flash('error', 'That product could not be found.');
    redirect('/admin/products/index.php');
}

ProductService::setActive($id, false);
flash('success', '“' . $product['name'] . '” is now inactive and hidden from the storefront.');
redirect('/admin/products/index.php');
