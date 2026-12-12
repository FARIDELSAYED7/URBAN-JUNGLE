<?php
/**
 * Update an order status (P1). POST only, admin only.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_admin();

if (!is_post()) {
    redirect('/admin/orders/index.php');
}

csrf_guard();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$id = $id === false ? 0 : (int) $id;
$status = input_string($_POST, 'status');

if (!in_array($status, ORDER_STATUSES, true)) {
    flash('error', 'That order status is not recognised.');
    redirect('/admin/orders/index.php');
}

if (!OrderService::updateStatus($id, $status)) {
    flash('error', 'The order could not be updated.');
    redirect('/admin/orders/index.php');
}

flash('success', 'Order status updated to ' . $status . '.');
redirect('/admin/orders/index.php');
