<?php
/**
 * Storefront footer plus the shared cart offcanvas, toast area and JS config.
 * Mirrors header.php.
 */
?>
</main>

<footer class="site-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="footer-brand" href="<?= e(url('/index.php')) ?>">
                    <span class="brand-icon brand-icon--light" aria-hidden="true">
                        <svg viewBox="0 0 32 32" focusable="false">
                            <path d="M16 27c0-7 2-12 9-16-1 9-3 13-9 16Z" fill="#A9C2B3"/>
                            <path d="M16 27C16 18 13 11 5 7c1 10 4 16 11 20Z" fill="#7BA28E"/>
                            <path d="M16 28v-9" stroke="#F4F7F5" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    Urban Jungle
                </a>
                <p class="footer-copy mt-3">
                    A calm, helpful plant shop for people who want their home to feel a little more alive.
                    We match every plant with clear care notes, so you know what it needs before it arrives.
                </p>
            </div>
            <div class="col-6 col-lg-3">
                <h2 class="footer-heading">Explore</h2>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/shop.php')) ?>">All plants</a></li>
                    <li><a href="<?= e(url('/shop.php?care=Easy')) ?>">Easy-care plants</a></li>
                    <li><a href="<?= e(url('/shop.php?light=Low')) ?>">Low-light plants</a></li>
                    <li><a href="<?= e(url('/index.php#care')) ?>">Care notes</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h2 class="footer-heading">A note on privacy</h2>
                <p class="footer-copy">
                    Checkout asks for a name, email, phone number and delivery address so we can process
                    your order. This is a university coursework store: no payment is taken and no data
                    is shared with third parties.
                </p>
                <a class="footer-admin" href="<?= e(url('/admin/login.php')) ?>">Store administration →</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> Urban Jungle Plant Shop</span>
            <span>CET214 Web Programming · coursework demonstration</span>
        </div>
    </div>
</footer>

<?php include __DIR__ . '/cart-offcanvas.php'; ?>

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastArea" aria-live="polite" aria-atomic="true"></div>

<script type="application/json" id="uj-config">
<?= json_encode([
    'csrfToken'   => csrf_token(),
    'baseUrl'     => BASE_URL,
    'maxQuantity' => MAX_CART_QUANTITY,
    'currency'    => CURRENCY_SYMBOL,
    'endpoints'   => [
        'add'     => url('/api/cart-add.php'),
        'update'  => url('/api/cart-update.php'),
        'remove'  => url('/api/cart-remove.php'),
        'summary' => url('/api/cart-summary.php'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>
<script src="<?= e(asset('assets/vendor/bootstrap/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
