<?php
/**
 * Create a product.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_admin();

$errors = [];
$product = [
    'name'        => '',
    'slug'        => '',
    'description' => '',
    'price'       => '',
    'light_level' => '',
    'care_level'  => '',
    'image_path'  => DEFAULT_PRODUCT_IMAGE,
    'is_active'   => 1,
];

if (is_post()) {
    csrf_guard();
    [$data, $errors] = validate_product_input($_POST);

    if ($errors === []) {
        ProductService::create($data);
        flash('success', '“' . $data['name'] . '” was added to the catalog.');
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

$pageTitle = 'Add plant';
$activeAdminNav = 'products';

include __DIR__ . '/../../app/includes/admin-header.php';
?>

<div class="mb-4">
    <h1 class="admin-title">Add a plant</h1>
    <p class="admin-subtitle">Active products appear in the storefront immediately after saving.</p>
</div>

<div class="row g-4">
    <div class="col-lg-9">
        <?php
        $formAction = url('/admin/products/create.php');
        $submitLabel = 'Create product';
        require __DIR__ . '/../../app/includes/admin-product-form.php';
        ?>
    </div>
    <div class="col-lg-3">
        <aside class="admin-card small text-muted">
            <h2 class="h6 text-uppercase mb-2" style="letter-spacing:.08em">Field notes</h2>
            <p class="mb-2"><strong>Light</strong> must match one of: <?= e(implode(', ', LIGHT_LEVELS)) ?>.</p>
            <p class="mb-2"><strong>Care</strong> must match one of: <?= e(implode(', ', CARE_LEVELS)) ?>.</p>
            <p class="mb-0">Prices are stored as decimals and recalculated on the server at checkout.</p>
        </aside>
    </div>
</div>

<?php include __DIR__ . '/../../app/includes/admin-footer.php'; ?>
