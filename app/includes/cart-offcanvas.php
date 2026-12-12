<?php
/**
 * Bootstrap offcanvas cart. Rendered server-side on load, then kept in sync by
 * assets/js/app.js using the JSON cart summary endpoints.
 */

$cartSummary = $cartSummary ?? CartService::summary();
$cartIsEmpty = (bool) $cartSummary['empty'];
?>
<div class="offcanvas offcanvas-end cart-offcanvas" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
    <div class="offcanvas-header cart-offcanvas__header">
        <div>
            <p class="cart-offcanvas__eyebrow mb-1">Your selection</p>
            <h2 class="offcanvas-title" id="cartOffcanvasLabel">Plant cart</h2>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="cart-count cart-count--light" id="cartOffcanvasCount"><?= (int) $cartSummary['count'] ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close cart"></button>
        </div>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        <div id="cartNotices" class="cart-notices" aria-live="polite">
            <?php foreach ($cartSummary['notices'] as $notice): ?>
                <div class="alert alert-warning py-2 px-3 mb-2 small"><?= e($notice) ?></div>
            <?php endforeach; ?>
        </div>

        <div id="cartItems" class="flex-grow-1 <?= $cartIsEmpty ? 'd-none' : '' ?>">
            <?php foreach ($cartSummary['items'] as $item): ?>
                <article class="cart-item" data-product-id="<?= (int) $item['id'] ?>">
                    <img class="cart-item__image" src="<?= e($item['image']) ?>" alt="" width="72" height="72" loading="lazy">
                    <div class="cart-item__body">
                        <div class="cart-item__top">
                            <a class="cart-item__name" href="<?= e(url('/product.php?slug=' . urlencode($item['slug']))) ?>"><?= e($item['name']) ?></a>
                            <button type="button" class="cart-remove" data-cart-remove="<?= (int) $item['id'] ?>"
                                    aria-label="Remove <?= e($item['name']) ?> from cart">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                        <p class="cart-item__meta"><?= e($item['unit_price']) ?> each</p>
                        <div class="cart-item__controls">
                            <div class="qty-stepper" role="group" aria-label="Quantity for <?= e($item['name']) ?>">
                                <button type="button" data-qty-action="decrease" data-product-id="<?= (int) $item['id'] ?>"
                                        aria-label="Decrease quantity of <?= e($item['name']) ?>">−</button>
                                <input type="number" inputmode="numeric" min="1" max="<?= MAX_CART_QUANTITY ?>"
                                       value="<?= (int) $item['quantity'] ?>" data-cart-qty data-product-id="<?= (int) $item['id'] ?>"
                                       aria-label="Quantity of <?= e($item['name']) ?>">
                                <button type="button" data-qty-action="increase" data-product-id="<?= (int) $item['id'] ?>"
                                        aria-label="Increase quantity of <?= e($item['name']) ?>">+</button>
                            </div>
                            <span class="cart-item__total"><?= e($item['line_total']) ?></span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div id="cartEmptyFallback" class="cart-empty <?= $cartIsEmpty ? '' : 'd-none' ?>">
            <span class="cart-empty__icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none">
                    <path d="M24 40c0-10 3-17 13-23-1.5 13-4.5 19-13 23Z" fill="#A9C2B3"/>
                    <path d="M24 40c0-12-4-19-15-24 1.5 14 6 22 15 24Z" fill="#CFDAD2"/>
                    <path d="M24 41V28" stroke="#2F6B4F" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <h3 class="h5 mb-2">Your cart is empty</h3>
            <p class="text-muted mb-3">Explore the plants and find your next green companion.</p>
            <a class="btn btn-jungle" href="<?= e(url('/shop.php')) ?>">Browse plants</a>
        </div>

        <div id="cartFooter" class="cart-footer <?= $cartIsEmpty ? 'd-none' : '' ?>">
            <div class="cart-subtotal">
                <span>Subtotal</span>
                <strong id="cartSubtotal"><?= e($cartSummary['subtotal']) ?></strong>
            </div>
            <p class="cart-shipping-note">Free local delivery on orders over <?= e(money(50)) ?>. No payment is taken online.</p>
            <a class="btn btn-jungle btn-lg w-100" href="<?= e(url('/checkout.php')) ?>" id="cartCheckoutLink">
                Continue to checkout
            </a>
            <button type="button" class="btn btn-link w-100 mt-1" data-bs-dismiss="offcanvas">Continue shopping</button>
        </div>
    </div>
</div>
