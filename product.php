<?php
/**
 * Product detail page.
 */

declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$slug = input_string($_GET, 'slug');
$product = $slug !== '' ? ProductService::findActiveBySlug($slug) : null;

if ($product === null) {
    http_response_code(404);
    $pageTitle = 'Plant not found';
    $activeNav = 'shop';
    include __DIR__ . '/app/includes/header.php';
    ?>
    <div class="container py-5">
        <div class="empty-state">
            <span class="empty-state__icon" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none"><path d="M12 21c4-4 7-7.5 7-11a7 7 0 1 0-14 0c0 3.5 3 7 7 11Z" stroke="currentColor" stroke-width="1.8"/></svg>
            </span>
            <h1 class="h3">This plant is not available</h1>
            <p>It may have been renamed or taken out of the collection. Browse the current plants instead.</p>
            <a class="btn btn-jungle" href="<?= e(url('/shop.php')) ?>">Back to the collection</a>
        </div>
    </div>
    <?php
    include __DIR__ . '/app/includes/footer.php';
    exit;
}

$related = ProductService::related((int) $product['id'], 3);
$pageTitle = (string) $product['name'];
$pageDescription = mb_substr((string) $product['description'], 0, 155);
$activeNav = 'shop';
$careTone = 'care-pill--' . strtolower((string) $product['care_level']);

include __DIR__ . '/app/includes/header.php';
?>

<div class="container py-4 py-lg-5">
    <nav aria-label="Breadcrumb">
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?= e(url('/index.php')) ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= e(url('/shop.php')) ?>">Shop plants</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= e($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5 align-items-start">
        <div class="col-lg-6">
            <div class="product-detail__media">
                <img src="<?= e(product_image($product['image_path'])) ?>"
                     alt="<?= e($product['name']) ?> houseplant in a pot" width="900" height="760">
            </div>
        </div>

        <div class="col-lg-6">
            <span class="eyebrow">Houseplant</span>
            <h1 class="product-detail__title"><?= e($product['name']) ?></h1>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <span class="product-detail__price"><?= e(money($product['price'])) ?></span>
                <span class="care-pill <?= e($careTone) ?>"><?= e($product['care_level']) ?> care</span>
                <span class="stock-note">In stock and ready to order</span>
            </div>

            <p class="product-detail__desc"><?= nl2br(e($product['description'])) ?></p>

            <div class="spec-grid">
                <div class="spec-card">
                    <span>Light</span>
                    <strong><?= e($product['light_level']) ?></strong>
                </div>
                <div class="spec-card">
                    <span>Care difficulty</span>
                    <strong><?= e($product['care_level']) ?></strong>
                </div>
                <div class="spec-card">
                    <span>Price</span>
                    <strong><?= e(money($product['price'])) ?></strong>
                </div>
                <div class="spec-card">
                    <span>Delivery</span>
                    <strong>Local, 2–4 days</strong>
                </div>
            </div>

            <form class="mb-3" data-purchase data-product-qty>
                <label class="form-label" for="productQty">Quantity</label>
                <div class="purchase-row">
                    <div class="qty-stepper">
                        <button type="button" data-step="-1" aria-label="Decrease quantity">−</button>
                        <input type="number" id="productQty" data-qty-input inputmode="numeric"
                               min="1" max="<?= MAX_CART_QUANTITY ?>" value="1"
                               aria-label="Quantity of <?= e($product['name']) ?>">
                        <button type="button" data-step="1" aria-label="Increase quantity">+</button>
                    </div>
                    <button type="submit" class="btn btn-jungle btn-lg" data-add-to-cart="<?= (int) $product['id'] ?>">
                        Add to cart · <?= e(money($product['price'])) ?>
                    </button>
                </div>
            </form>

            <p class="text-muted small mb-4">
                Guest checkout, no account needed. No payment is taken online — this is a coursework store.
            </p>

            <div class="admin-card">
                <h2 class="h6 text-uppercase text-muted mb-3" style="letter-spacing:.08em">Care at a glance</h2>
                <ul class="list-unstyled mb-0 d-grid gap-2 small">
                    <li class="d-flex gap-2">
                        <span class="text-success" aria-hidden="true">●</span>
                        <span><strong>Light:</strong> <?= e($product['light_level']) ?> — position accordingly and avoid harsh midday sun.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <span class="text-success" aria-hidden="true">●</span>
                        <span><strong>Water:</strong> check the top few centimetres of soil before watering; never leave the pot standing in water.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <span class="text-success" aria-hidden="true">●</span>
                        <span><strong>Difficulty:</strong> rated <?= e($product['care_level']) ?>. <?= $product['care_level'] === 'Easy' ? 'A forgiving choice for a first plant.' : ($product['care_level'] === 'Moderate' ? 'Happiest with a steady routine.' : 'Best for an experienced plant keeper.') ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <?php if ($related !== []): ?>
        <section class="section pb-0">
            <div class="d-flex justify-content-between align-items-end gap-3 flex-wrap mb-4">
                <div class="section-heading">
                    <span class="eyebrow">Keep looking</span>
                    <h2>You might also like</h2>
                </div>
                <a class="btn btn-soft" href="<?= e(url('/shop.php')) ?>">All plants</a>
            </div>
            <div class="row g-4">
                <?php foreach ($related as $product): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php include __DIR__ . '/app/includes/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/app/includes/footer.php'; ?>
