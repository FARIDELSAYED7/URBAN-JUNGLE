<?php
/**
 * Order confirmation. Only the order created in this session is shown.
 */

declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$orderId = (int) ($_SESSION['last_order_id'] ?? 0);
if ($orderId <= 0) {
    flash('error', 'No recent order was found in this session. Please start a new order.');
    redirect('/index.php');
}

$order = OrderService::findWithItems($orderId);
if ($order === null) {
    unset($_SESSION['last_order_id']);
    flash('error', 'We could not find that order. Please contact the store if you need help.');
    redirect('/index.php');
}

$pageTitle = 'Order confirmed';
$pageDescription = 'Your Urban Jungle order reference and summary.';
$activeNav = 'shop';

include __DIR__ . '/app/includes/header.php';
?>

<section class="confirmation-hero">
    <div class="container">
        <span class="confirmation-mark" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none">
                <path d="M5 12.5 9.5 17 19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <h1 class="font-display" style="color:var(--uj-navy)">Your order is in.</h1>
        <p class="text-muted mb-3" style="max-width:38rem">
            Thank you, <?= e($order['customer_name']) ?>. We have recorded your order against
            <strong><?= e($order['email']) ?></strong>. This is a coursework store, so no payment has been taken.
        </p>
        <div class="order-reference">
            <span class="text-muted small text-uppercase" style="letter-spacing:.1em">Order reference</span>
            <span><?= e($order['order_number']) ?></span>
        </div>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <div class="row g-4 g-lg-5">
        <div class="col-lg-7">
            <div class="checkout-card">
                <h2>What you ordered</h2>
                <?php foreach ($order['items'] as $item): ?>
                    <div class="summary-line">
                        <img class="summary-line__image"
                             src="<?= e(product_image($item['image_path'] ?? null)) ?>" alt="" width="54" height="54" loading="lazy">
                        <div class="summary-line__body">
                            <p class="summary-line__name"><?= e($item['product_name_snapshot']) ?></p>
                            <p class="summary-line__meta"><?= (int) $item['quantity'] ?> × <?= e(money($item['unit_price'])) ?></p>
                        </div>
                        <span class="summary-line__total"><?= e(money($item['line_total'])) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="summary-totals">
                    <div class="summary-totals__row">
                        <span>Subtotal</span>
                        <span><?= e(money($order['subtotal'])) ?></span>
                    </div>
                    <div class="summary-totals__row">
                        <span>Delivery</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-totals__row summary-totals__row--total">
                        <span>Total</span>
                        <span><?= e(money($order['total'])) ?></span>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap mt-4">
                <a class="btn btn-jungle" href="<?= e(url('/shop.php')) ?>">Continue shopping</a>
                <a class="btn btn-soft" href="<?= e(url('/index.php')) ?>">Back to home</a>
            </div>
        </div>

        <div class="col-lg-5">
            <aside class="summary-card">
                <h2>Order details</h2>
                <dl class="row small mb-0">
                    <dt class="col-5 text-muted fw-normal">Status</dt>
                    <dd class="col-7"><span class="badge text-bg-warning text-capitalize"><?= e($order['status']) ?></span></dd>

                    <dt class="col-5 text-muted fw-normal">Placed</dt>
                    <dd class="col-7"><?= e(date('j M Y, H:i', strtotime((string) $order['created_at']))) ?></dd>

                    <dt class="col-5 text-muted fw-normal">Name</dt>
                    <dd class="col-7"><?= e($order['customer_name']) ?></dd>

                    <dt class="col-5 text-muted fw-normal">Phone</dt>
                    <dd class="col-7"><?= e($order['phone']) ?></dd>

                    <dt class="col-5 text-muted fw-normal">Deliver to</dt>
                    <dd class="col-7"><?= nl2br(e($order['address'])) ?></dd>

                    <?php if (!empty($order['notes'])): ?>
                        <dt class="col-5 text-muted fw-normal">Notes</dt>
                        <dd class="col-7"><?= nl2br(e($order['notes'])) ?></dd>
                    <?php endif; ?>
                </dl>

                <div class="alert alert-info small mt-3 mb-0" role="note">
                    Keep this reference for any follow-up. The store team reviews new orders before dispatch.
                </div>
            </aside>
        </div>
    </div>
</div>

<?php include __DIR__ . '/app/includes/footer.php'; ?>
