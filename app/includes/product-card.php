<?php
/**
 * Product card partial. Expects $product (array).
 */

$productUrl = url('/product.php?slug=' . urlencode((string) $product['slug']));
$careClass = 'care-pill--' . strtolower((string) $product['care_level']);
?>
<article class="product-card">
    <a class="product-card__media" href="<?= e($productUrl) ?>" aria-label="View <?= e($product['name']) ?>">
        <img src="<?= e(product_image($product['image_path'])) ?>"
             alt="<?= e($product['name']) ?> houseplant" width="640" height="480" loading="lazy">
        <?php if (!empty($product['is_new'])): ?>
            <span class="product-card__flag">New arrival</span>
        <?php endif; ?>
    </a>
    <div class="product-card__body">
        <div class="flex items-start justify-between gap-3">
            <h3 class="product-card__title"><a href="<?= e($productUrl) ?>"><?= e($product['name']) ?></a></h3>
            <span class="product-card__price"><?= e(money($product['price'])) ?></span>
        </div>

        <div class="mt-2 flex flex-wrap gap-1.5">
            <span class="care-pill">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <?= e($product['light_level']) ?>
            </span>
            <span class="care-pill <?= e($careClass) ?>"><?= e($product['care_level']) ?> care</span>
        </div>

        <p class="product-card__desc"><?= e($product['description']) ?></p>

        <button type="button" class="btn-card-add" data-add-to-cart="<?= (int) $product['id'] ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>
            </svg>
            Add to cart
        </button>
    </div>
</article>
