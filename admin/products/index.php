<?php
/**
 * Administrator product list.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

require_admin();

$products = ProductService::all();
$counts = ProductService::counts();
$inactiveCount = $counts['total'] - $counts['active'];

$pageTitle = 'Products';
$activeAdminNav = 'products';

include __DIR__ . '/../../app/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
    <div>
        <h1 class="admin-title">Plant catalog</h1>
        <p class="admin-subtitle">Create, edit and deactivate products. Inactive plants are hidden from the storefront and cannot be ordered.</p>
    </div>
    <a class="btn btn-jungle" href="<?= e(url('/admin/products/create.php')) ?>">+ Add plant</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span>Total products</span>
            <strong><?= (int) $counts['total'] ?></strong>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span>Active</span>
            <strong><?= (int) $counts['active'] ?></strong>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span>Inactive</span>
            <strong><?= (int) $inactiveCount ?></strong>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span>Admin</span>
            <strong class="fs-6 mt-2"><?= e(current_admin()['full_name'] ?? 'Administrator') ?></strong>
        </div>
    </div>
</div>

<div class="admin-card">
    <?php if ($products === []): ?>
        <div class="empty-state my-2">
            <h2 class="h4">No products yet</h2>
            <p>Add your first plant to start building the catalog.</p>
            <a class="btn btn-jungle" href="<?= e(url('/admin/products/create.php')) ?>">Add plant</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Plant</th>
                        <th scope="col">Price</th>
                        <th scope="col">Light</th>
                        <th scope="col">Care</th>
                        <th scope="col">Status</th>
                        <th scope="col">Updated</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img class="admin-product-thumb" src="<?= e(product_image($product['image_path'])) ?>" alt="" width="46" height="46" loading="lazy">
                                    <div>
                                        <div class="fw-semibold" style="color:var(--uj-navy)"><?= e($product['name']) ?></div>
                                        <div class="text-muted small">/<?= e($product['slug']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-semibold"><?= e(money($product['price'])) ?></td>
                            <td class="text-nowrap"><?= e($product['light_level']) ?></td>
                            <td><span class="care-pill care-pill--<?= e(strtolower($product['care_level'])) ?>"><?= e($product['care_level']) ?></span></td>
                            <td>
                                <?php if ((int) $product['is_active'] === 1): ?>
                                    <span class="badge text-bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small text-nowrap"><?= e(date('j M Y', strtotime((string) $product['updated_at']))) ?></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-jungle py-1 px-3"
                                   href="<?= e(url('/admin/products/edit.php?id=' . (int) $product['id'])) ?>">Edit</a>

                                <?php if ((int) $product['is_active'] === 1): ?>
                                    <form method="post" action="<?= e(url('/admin/products/deactivate.php')) ?>" class="d-inline"
                                          onsubmit="return confirm('Deactivate this plant? It will be hidden from the storefront.');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary py-1 px-3">Deactivate</button>
                                    </form>
                                <?php else: ?>
                                    <form method="post" action="<?= e(url('/admin/products/activate.php')) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-success py-1 px-3">Reactivate</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../app/includes/admin-footer.php'; ?>
