<?php
/**
 * Checkout: validates customer details, revalidates the cart and creates the
 * order transactionally. Server validation is authoritative.
 */

declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$errors = [];
$form = [
    'customer_name' => '',
    'email'         => '',
    'phone'         => '',
    'address'       => '',
    'notes'         => '',
];

$cartSummary = CartService::summary();

if (is_post()) {
    csrf_guard();

    [$customer, $errors] = validate_checkout_input($_POST);
    $form = array_merge($form, $customer);

    // Reconcile the cart against current product availability and prices.
    $cartSummary = CartService::summary();
    if ($cartSummary['notices'] !== []) {
        $errors['cart'] = implode(' ', $cartSummary['notices']);
    }

    if ($errors === []) {
        if ($cartSummary['empty']) {
            $errors['cart'] = 'Your cart is empty. Add a plant before checking out.';
        } else {
            try {
                $order = OrderService::create($customer);
                $_SESSION['last_order_id'] = (int) $order['id'];
                flash('success', 'Your order has been placed. Keep your order reference for follow-up.');
                redirect('/order-success.php');
            } catch (DomainException $exception) {
                $errors['cart'] = $exception->getMessage();
                $cartSummary = CartService::summary();
            } catch (RuntimeException $exception) {
                $errors['general'] = $exception->getMessage();
            }
        }
    }
}

$pageTitle = 'Checkout';
$pageDescription = 'Review your plant order and enter delivery details.';
$activeNav = 'shop';

include __DIR__ . '/app/includes/header.php';
?>

<?php if ($cartSummary['empty'] && !is_post()): ?>
    <div class="container py-5">
        <div class="empty-state">
            <span class="empty-state__icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none">
                    <path d="M4 6h16l-1.5 12.5a2 2 0 0 1-2 1.5h-9a2 2 0 0 1-2-1.5L4 6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M9 10V5a3 3 0 0 1 6 0v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </span>
            <h1 class="h3">Your cart is empty</h1>
            <p>Add a plant to your cart before checking out. Your selection will stay with you while you browse.</p>
            <a class="btn btn-jungle" href="<?= e(url('/shop.php')) ?>">Browse plants</a>
        </div>
    </div>
<?php else: ?>
    <section class="page-hero">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="<?= e(url('/index.php')) ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= e(url('/shop.php')) ?>">Shop plants</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </nav>
            <span class="eyebrow">Almost there</span>
            <h1>Checkout</h1>
            <p>Enter your delivery details and review the order. No payment is taken online.</p>
            <ol class="checkout-steps">
                <li><span class="step-dot">1</span> Cart</li>
                <li><span class="step-dot">2</span> Details</li>
                <li><span class="step-dot">3</span> Confirmation</li>
            </ol>
        </div>
    </section>

    <div class="container py-4 py-lg-5">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7">
                <?php if ($errors !== []): ?>
                    <div class="alert alert-danger" id="checkoutErrorSummary" role="alert">
                        <strong>Please review the highlighted fields and try again.</strong>
                        <?php if (!empty($errors['cart'])): ?>
                            <div class="mt-1"><?= e($errors['cart']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($errors['general'])): ?>
                            <div class="mt-1"><?= e($errors['general']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <form class="checkout-card" id="checkoutForm" method="post" action="<?= e(url('/checkout.php')) ?>" novalidate>
                    <?= csrf_field() ?>

                    <h2>Contact &amp; delivery</h2>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="customerName">Full name</label>
                            <input type="text" class="form-control <?= isset($errors['customer_name']) ? 'is-invalid' : '' ?>"
                                   id="customerName" name="customer_name" autocomplete="name" required maxlength="100"
                                   value="<?= e($form['customer_name']) ?>">
                            <div class="invalid-feedback <?= isset($errors['customer_name']) ? 'd-block' : '' ?>">
                                <?= e($errors['customer_name'] ?? 'Enter the name for this order.') ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="email">Email address</label>
                            <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   id="email" name="email" autocomplete="email" required maxlength="190"
                                   value="<?= e($form['email']) ?>">
                            <div class="invalid-feedback <?= isset($errors['email']) ? 'd-block' : '' ?>">
                                <?= e($errors['email'] ?? 'Enter a valid email address.') ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="phone">Phone number</label>
                            <input type="tel" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                                   id="phone" name="phone" autocomplete="tel" required maxlength="25"
                                   value="<?= e($form['phone']) ?>">
                            <div class="invalid-feedback <?= isset($errors['phone']) ? 'd-block' : '' ?>">
                                <?= e($errors['phone'] ?? 'Enter a contact phone number.') ?>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="address">Delivery address</label>
                            <textarea class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                                      id="address" name="address" autocomplete="street-address" required rows="3"
                                      maxlength="255"><?= e($form['address']) ?></textarea>
                            <div class="invalid-feedback <?= isset($errors['address']) ? 'd-block' : '' ?>">
                                <?= e($errors['address'] ?? 'Enter the delivery address.') ?>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="notes">Delivery notes <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea class="form-control <?= isset($errors['notes']) ? 'is-invalid' : '' ?>"
                                      id="notes" name="notes" rows="2" maxlength="500"
                                      placeholder="Buzzer code, safe place, or a preferred delivery window"><?= e($form['notes']) ?></textarea>
                            <div class="invalid-feedback <?= isset($errors['notes']) ? 'd-block' : '' ?>">
                                <?= e($errors['notes'] ?? 'Delivery notes must be 500 characters or fewer.') ?>
                            </div>
                        </div>
                    </div>

                    <p class="text-muted small mt-4 mb-4">
                        We collect these details only to process and deliver this coursework order. They are stored
                        in the store database and are not shared with third parties.
                    </p>

                    <button type="submit" class="btn btn-jungle btn-lg w-100">
                        Place order · <?= e($cartSummary['subtotal']) ?>
                    </button>
                    <p class="text-center text-muted small mt-2 mb-0">No card details required — no payment is taken.</p>
                </form>
            </div>

            <div class="col-lg-5">
                <aside class="summary-card" aria-labelledby="summaryHeading">
                    <h2 id="summaryHeading">Order summary</h2>

                    <?php foreach ($cartSummary['items'] as $item): ?>
                        <div class="summary-line">
                            <img class="summary-line__image" src="<?= e($item['image']) ?>" alt="" width="54" height="54" loading="lazy">
                            <div class="summary-line__body">
                                <p class="summary-line__name"><?= e($item['name']) ?></p>
                                <p class="summary-line__meta"><?= (int) $item['quantity'] ?> × <?= e($item['unit_price']) ?></p>
                            </div>
                            <span class="summary-line__total"><?= e($item['line_total']) ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="summary-totals">
                        <div class="summary-totals__row">
                            <span>Subtotal</span>
                            <span><?= e($cartSummary['subtotal']) ?></span>
                        </div>
                        <div class="summary-totals__row">
                            <span>Delivery</span>
                            <span>Free</span>
                        </div>
                        <div class="summary-totals__row summary-totals__row--total">
                            <span>Total</span>
                            <span><?= e($cartSummary['subtotal']) ?></span>
                        </div>
                    </div>

                    <a class="btn btn-link w-100 mt-2" href="<?= e(url('/shop.php')) ?>">Continue shopping</a>
                </aside>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/app/includes/footer.php'; ?>
