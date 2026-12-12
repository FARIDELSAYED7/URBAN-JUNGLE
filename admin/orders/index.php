<?php
/**
 * Administrator order list (P1).
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_admin();

$orders = OrderService::recent(50);

$pageTitle = 'Orders';
$activeAdminNav = 'orders';

include __DIR__ . '/../../app/includes/admin-header.php';
?>

<div class="mb-4">
    <h1 class="admin-title">Recent orders</h1>
    <p class="admin-subtitle">Orders are created at checkout with server-calculated totals. Status changes are timestamped.</p>
</div>

<div class="admin-card">
    <?php if ($orders === []): ?>
        <div class="empty-state my-2">
            <h2 class="h4">No orders yet</h2>
            <p>Place an order through the storefront checkout to see it appear here.</p>
            <a class="btn btn-jungle" href="<?= e(url('/shop.php')) ?>" target="_blank" rel="noopener">Open storefront</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Reference</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Delivery</th>
                        <th scope="col">Total</th>
                        <th scope="col">Placed</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="font-monospace small fw-semibold"><?= e($order['order_number']) ?></td>
                            <td>
                                <div class="fw-semibold" style="color:var(--uj-navy)"><?= e($order['customer_name']) ?></div>
                                <div class="text-muted small"><?= e($order['email']) ?> · <?= e($order['phone']) ?></div>
                            </td>
                            <td class="small text-muted" style="max-width:280px"><?= e(mb_strimwidth((string) $order['address'], 0, 90, '…')) ?></td>
                            <td class="fw-semibold text-nowrap"><?= e(money($order['total'])) ?></td>
                            <td class="text-muted small text-nowrap"><?= e(date('j M Y, H:i', strtotime((string) $order['created_at']))) ?></td>
                            <td>
                                <form method="post" action="<?= e(url('/admin/orders/status.php')) ?>" class="d-flex gap-1 align-items-center">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                    <label class="visually-hidden" for="status-<?= (int) $order['id'] ?>">Status for <?= e($order['order_number']) ?></label>
                                    <select class="form-select form-select-sm" id="status-<?= (int) $order['id'] ?>" name="status" style="min-width:120px">
                                        <?php foreach (ORDER_STATUSES as $status): ?>
                                            <option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
                                                <?= e(ucfirst($status)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-jungle py-1 px-2">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../app/includes/admin-footer.php'; ?>
