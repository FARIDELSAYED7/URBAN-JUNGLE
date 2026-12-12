<?php
/**
 * Edit an existing product.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_admin();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$id = $id === false ? 0 : (int) $id;

$product = $id > 0 ? ProductService::find($id) : null;

if ($product === null) {
    flash('error', 'That product could not be found.');
    redirect('/admin/products/index.php');
}

$errors = [];

if (is_post()) {
    csrf_guard();
    [$data, $errors] = validate_product_input($_POST, $id);

    if ($errors === []) {
        ProductService::update($id, $data);
        flash('success', 'Changes to “' . $data['name'] . '” were saved.');
        redirect('/admin/products/index.php');
    }

    $product = array_merge($product, [
        'name'        => input_string($_POST, 'name'),
        'slug'        => input_string($_POST, 'slug'),
        'description' => input_string($_POST, 'description'),
        'price'       => input_string($_POST, 'price'),
        'light_level' => input_string($_POST, 'light_level'),
        'care_level'  => input_string($_POST, 'care_level'),
        'image_path'  => input_string($_POST, 'image_path', DEFAULT_PRODUCT_IMAGE),
        'is_active'   => isset($_POST['is_active']) ? 1 : 0,
    ]);
}

$pageTitle = 'Edit ' . $product['name'];
$activeAdminNav = 'products';

include __DIR__ . '/../../app/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
    <div>
        <h1 class="admin-title">Edit plant</h1>
        <p class="admin-subtitle">Changes appear in the storefront as soon as they are saved.</p>
    </div>
    <a class="btn btn-soft" href="<?= e(url('/product.php?slug=' . urlencode((string) $product['slug']))) ?>" target="_blank" rel="noopener">
        View in store ↗
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-9">
        <?php
        $formAction = url('/admin/products/edit.php?id=' . $id);
        $submitLabel = 'Save changes';
        require __DIR__ . '/../../app/includes/admin-product-form.php';
        ?>
    </div>
    <div class="col-lg-3">
        <aside class="admin-card small">
            <h2 class="h6 text-uppercase text-muted mb-2" style="letter-spacing:.08em">Product record</h2>
            <dl class="mb-3">
                <dt class="text-muted fw-normal">ID</dt>
                <dd>#<?= (int) $product['id'] ?></dd>
                <dt class="text-muted fw-normal">Created</dt>
                <dd><?= e(date('j M Y', strtotime((string) $product['created_at']))) ?></dd>
                <dt class="text-muted fw-normal">Last updated</dt>
                <dd class="mb-0"><?= e(date('j M Y, H:i', strtotime((string) $product['updated_at']))) ?></dd>
            </dl>

            <?php if ((int) $product['is_active'] === 1): ?>
                <form method="post" action="<?= e(url('/admin/products/deactivate.php')) ?>"
                      onsubmit="return confirm('Deactivate this plant? It will be hidden from the storefront.');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Deactivate product</button>
                </form>
            <?php else: ?>
                <form method="post" action="<?= e(url('/admin/products/activate.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-success w-100">Reactivate product</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>
</div>

<?php include __DIR__ . '/../../app/includes/admin-footer.php'; ?>
