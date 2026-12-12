<?php
/**
 * Home / landing page.
 */

declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Houseplants for calmer rooms';
$pageDescription = 'Shop easy-care houseplants with clear light and care notes, delivered from Urban Jungle.';
$activeNav = 'home';
$featured = ProductService::featured(3);
$catalogCounts = ProductService::counts();

include __DIR__ . '/app/includes/header.php';
?>

<section class="hero">
    <div class="container hero__inner">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero__eyebrow">Grown for real homes</span>
                <h1 class="hero__title">Bring a little <em>wild</em> into your everyday.</h1>
                <p class="hero__lead">
                    Houseplants chosen for real rooms and real routines. Every plant comes with
                    plain-language light and care notes, so you can pick one that will actually thrive.
                </p>
                <div class="hero__actions">
                    <a class="btn btn-jungle btn-lg" href="<?= e(url('/shop.php')) ?>">Shop all plants</a>
                    <a class="btn btn-outline-jungle btn-lg" href="<?= e(url('/shop.php?care=Easy')) ?>">Start with easy care</a>
                </div>
                <div class="hero__proof">
                    <div>
                        <strong><?= (int) $catalogCounts['active'] ?></strong>
                        <span>plants in season</span>
                    </div>
                    <div>
                        <strong>3</strong>
                        <span>light levels explained</span>
                    </div>
                    <div>
                        <strong>Free</strong>
                        <span>local delivery over <?= e(money(50)) ?></span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero__visual">
                    <div class="hero-card hero-card--main">
                        <img src="<?= e(url('assets/images/products/monstera-deliciosa.svg')) ?>"
                             alt="A Monstera Deliciosa with broad split leaves in a ceramic pot" width="900" height="900">
                    </div>
                    <div class="hero-card hero-card--note">
                        <p><span class="hero-note-dot" aria-hidden="true"></span><strong>Care made clear</strong>
                            Light, water and difficulty are shown on every plant — no guesswork.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end gap-3 flex-wrap mb-4">
            <div class="section-heading">
                <span class="eyebrow">Fresh from the greenhouse</span>
                <h2>Plants in season</h2>
                <p>A small, considered collection — each one chosen because it settles into a home beautifully.</p>
            </div>
            <a class="btn btn-soft" href="<?= e(url('/shop.php')) ?>">View the full collection</a>
        </div>

        <?php if ($featured === []): ?>
            <div class="empty-state">
                <h2 class="h4">The shelves are being restocked</h2>
                <p>New plants will appear here as soon as they are added to the catalog.</p>
                <a class="btn btn-jungle" href="<?= e(url('/admin/login.php')) ?>">Store sign-in</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($featured as $product): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php include __DIR__ . '/app/includes/product-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section--soft" id="care">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="care-callout h-100">
                    <span class="eyebrow" style="color:#A9C2B3">A gentler way to buy plants</span>
                    <h2 class="mt-2">Care notes before you commit.</h2>
                    <p class="mb-4">
                        A plant is only a good match if it suits your light and your week. We label every
                        listing the same way so you can compare honestly.
                    </p>
                    <ul class="care-list">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Light requirements written as Low, Medium Indirect or Bright Indirect.
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Care difficulty rated Easy, Moderate or Advanced — not marketing copy.
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Filter by all three, plus a price range, to narrow the collection.
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-4 h-100">
                    <div class="col-sm-6">
                        <div class="value-card">
                            <span class="value-card__icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </span>
                            <h3>Matched to your light</h3>
                            <p>Tell us where the plant will live and filter to the light that corner actually receives.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-card">
                            <span class="value-card__icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 21c4-4 7-7.5 7-11a7 7 0 1 0-14 0c0 3.5 3 7 7 11Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 7c-1.5 1.2-2 2.5-2 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </span>
                            <h3>Watering without worry</h3>
                            <p>Each listing explains what the plant needs, so a busy week does not become a plant emergency.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-card">
                            <span class="value-card__icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 7h18v12H3z" stroke="currentColor" stroke-width="1.8"/><path d="M3 11h18M7 4v3M17 4v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                            </span>
                            <h3>Simple, honest checkout</h3>
                            <p>No account needed and no payment taken online. We confirm your order reference instantly.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="value-card">
                            <span class="value-card__icon" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M20 7 9 18l-5-5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <h3>Chosen, not scraped</h3>
                            <p>A compact catalog maintained by the store team, so what you see is genuinely available.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="care-callout text-center">
            <span class="eyebrow" style="color:#A9C2B3">Ready when you are</span>
            <h2 class="mt-2 mb-3">Find the plant that fits your room.</h2>
            <p class="mx-auto mb-4" style="max-width: 34rem;">
                Filter by light, care level and budget in the catalog, then checkout as a guest.
            </p>
            <a class="btn btn-jungle btn-lg" href="<?= e(url('/shop.php')) ?>">Browse the collection</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/app/includes/footer.php'; ?>
