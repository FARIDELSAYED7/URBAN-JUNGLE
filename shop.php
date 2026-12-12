<?php
/**
 * Catalog with light, care and price filters.
 */

declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$filters = catalog_filters($_GET);
$products = ProductService::catalog($filters);
$activeCount = count($products);

$query = array_filter([
    'light'     => $filters['light'],
    'care'      => $filters['care'],
    'min_price' => $filters['min_price'],
    'max_price' => $filters['max_price'],
    'q'         => $filters['q'],
], static fn ($value) => $value !== '');

$hasFilters = $query !== [];

/** URL for the catalog without one active filter. */
$without = static function (string $key, bool $pair = false) use ($query): string {
    $next = $query;
    unset($next[$key]);
    if ($pair) {
        unset($next['min_price'], $next['max_price']);
    }
    return url('/shop.php' . ($next ? '?' . http_build_query($next) : ''));
};

$pageTitle = 'Shop houseplants';
$pageDescription = 'Filter Urban Jungle houseplants by light requirement, care difficulty and price.';
$activeNav = 'shop';

include __DIR__ . '/app/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('/index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Shop plants</li>
            </ol>
        </nav>
        <span class="eyebrow">The collection</span>
        <h1>Find a plant for your light.</h1>
        <p>Compare every plant by light requirement, care difficulty and price. Filters combine, so you can narrow the collection to what will genuinely thrive in your space.</p>
    </div>
</section>

<div class="container py-4 py-lg-5">
    <?php if ($filters['notices'] !== []): ?>
        <div class="alert alert-warning" role="alert">
            <?php foreach ($filters['notices'] as $notice): ?>
                <div><?= e($notice) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4 g-lg-5">
        <div class="col-lg-3">
            <form class="filter-panel" id="filterForm" method="get" action="<?= e(url('/shop.php')) ?>">
                <div class="filter-panel__head">
                    <h2>Filter plants</h2>
                    <?php if ($hasFilters): ?>
                        <a class="small" href="<?= e(url('/shop.php')) ?>">Clear all</a>
                    <?php endif; ?>
                </div>

                <div class="filter-group">
                    <label class="form-label" for="catalogSearch">Search</label>
                    <input type="search" class="form-control" id="catalogSearch" name="q"
                           value="<?= e($filters['q']) ?>" placeholder="Plant name…" maxlength="80">
                </div>

                <fieldset class="filter-group">
                    <legend class="filter-legend">Light requirement</legend>
                    <label class="filter-option">
                        <input class="form-check-input" type="radio" name="light" value="" data-auto-submit
                            <?= $filters['light'] === '' ? 'checked' : '' ?>>
                        Any light
                    </label>
                    <?php foreach (LIGHT_LEVELS as $level): ?>
                        <label class="filter-option">
                            <input class="form-check-input" type="radio" name="light" value="<?= e($level) ?>" data-auto-submit
                                <?= $filters['light'] === $level ? 'checked' : '' ?>>
                            <?= e($level) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset class="filter-group">
                    <legend class="filter-legend">Care difficulty</legend>
                    <label class="filter-option">
                        <input class="form-check-input" type="radio" name="care" value="" data-auto-submit
                            <?= $filters['care'] === '' ? 'checked' : '' ?>>
                        Any care level
                    </label>
                    <?php foreach (CARE_LEVELS as $level): ?>
                        <label class="filter-option">
                            <input class="form-check-input" type="radio" name="care" value="<?= e($level) ?>" data-auto-submit
                                <?= $filters['care'] === $level ? 'checked' : '' ?>>
                            <?= e($level) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <div class="filter-group">
                    <h3>Price range</h3>
                    <div class="price-range-fields">
                        <div>
                            <label class="visually-hidden" for="minPrice">Minimum price</label>
                            <input type="number" class="form-control" id="minPrice" name="min_price"
                                   min="0" step="0.01" inputmode="decimal" placeholder="<?= e(CURRENCY_SYMBOL) ?> Min"
                                   value="<?= e($filters['min_price']) ?>">
                        </div>
                        <span aria-hidden="true">–</span>
                        <div>
                            <label class="visually-hidden" for="maxPrice">Maximum price</label>
                            <input type="number" class="form-control" id="maxPrice" name="max_price"
                                   min="0" step="0.01" inputmode="decimal" placeholder="<?= e(CURRENCY_SYMBOL) ?> Max"
                                   value="<?= e($filters['max_price']) ?>">
                        </div>
                    </div>
                    <p class="form-text mt-1 mb-0">Inclusive. Leave blank for any price.</p>
                    <p class="text-danger small mt-1 mb-0 d-none" id="priceRangeError" role="alert"></p>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-jungle">Apply filters</button>
                    <?php if ($hasFilters): ?>
                        <a class="btn btn-soft" href="<?= e(url('/shop.php')) ?>">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="col-lg-9">
            <div class="results-toolbar">
                <p class="results-count" aria-live="polite">
                    <strong><?= $activeCount ?></strong> plant<?= $activeCount === 1 ? '' : 's' ?>
                    <?= $hasFilters ? 'match your filters' : 'available' ?>
                </p>
                <?php if ($hasFilters): ?>
                    <div class="active-filters">
                        <?php if ($filters['q'] !== ''): ?>
                            <a class="active-filter" href="<?= e($without('q')) ?>">
                                “<?= e($filters['q']) ?>” <span aria-hidden="true">×</span>
                                <span class="visually-hidden">Remove search filter</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($filters['light'] !== ''): ?>
                            <a class="active-filter" href="<?= e($without('light')) ?>">
                                <?= e($filters['light']) ?> <span aria-hidden="true">×</span>
                                <span class="visually-hidden">Remove light filter</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($filters['care'] !== ''): ?>
                            <a class="active-filter" href="<?= e($without('care')) ?>">
                                <?= e($filters['care']) ?> care <span aria-hidden="true">×</span>
                                <span class="visually-hidden">Remove care filter</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($filters['min_price'] !== '' || $filters['max_price'] !== ''): ?>
                            <a class="active-filter" href="<?= e($without('min_price', true)) ?>">
                                <?= $filters['min_price'] !== '' ? e(money($filters['min_price'])) : 'Any' ?>
                                –
                                <?= $filters['max_price'] !== '' ? e(money($filters['max_price'])) : 'Any' ?>
                                <span aria-hidden="true">×</span>
                                <span class="visually-hidden">Remove price filter</span>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($products === []): ?>
                <div class="empty-state">
                    <span class="empty-state__icon" aria-hidden="true">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/>
                            <path d="m16.5 16.5 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <h2 class="h4">No plants match these filters</h2>
                    <p>Try changing or clearing your filters. Widening the price range or choosing “Any light” usually helps.</p>
                    <a class="btn btn-jungle" href="<?= e(url('/shop.php')) ?>">Clear all filters</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-sm-6 col-xl-4">
                            <?php include __DIR__ . '/app/includes/product-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/app/includes/footer.php'; ?>
