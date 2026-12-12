<?php
/**
 * Shared administrator product form. Expects:
 *   $product     array of current values
 *   $errors      array of field => message
 *   $formAction  absolute action URL
 *   $submitLabel string
 */

$imageFiles = glob(__DIR__ . '/../../assets/images/products/*.svg') ?: [];
sort($imageFiles);
$imageOptions = array_map(
    static fn (string $file): string => 'assets/images/products/' . basename($file),
    $imageFiles
);
$currentImage = (string) ($product['image_path'] ?? DEFAULT_PRODUCT_IMAGE);
if (!preg_match('#^assets/images/products/[A-Za-z0-9._-]+$#', $currentImage)) {
    $currentImage = DEFAULT_PRODUCT_IMAGE;
}
?>
<form method="post" action="<?= e($formAction) ?>" class="admin-card" novalidate>
    <?= csrf_field() ?>

    <?php if ($errors !== []): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1 small">
                <?php foreach ($errors as $message): ?>
                    <li><?= e($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="name">Plant name</label>
            <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                   id="name" name="name" maxlength="120" required value="<?= e($product['name'] ?? '') ?>">
            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="price">Price (<?= e(CURRENCY_SYMBOL) ?>)</label>
            <input type="number" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                   id="price" name="price" min="0.01" step="0.01" required value="<?= e($product['price'] ?? '') ?>">
            <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= e($errors['price']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="slug">URL slug <span class="text-muted fw-normal">(optional)</span></label>
            <input type="text" class="form-control <?= isset($errors['slug']) ? 'is-invalid' : '' ?>"
                   id="slug" name="slug" maxlength="140" value="<?= e($product['slug'] ?? '') ?>"
                   placeholder="generated from the name">
            <?php if (isset($errors['slug'])): ?>
                <div class="invalid-feedback"><?= e($errors['slug']) ?></div>
            <?php else: ?>
                <div class="form-text">Leave blank to generate from the name.</div>
            <?php endif; ?>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="light_level">Light requirement</label>
            <select class="form-select <?= isset($errors['light_level']) ? 'is-invalid' : '' ?>" id="light_level" name="light_level" required>
                <option value="">Choose…</option>
                <?php foreach (LIGHT_LEVELS as $level): ?>
                    <option value="<?= e($level) ?>" <?= ($product['light_level'] ?? '') === $level ? 'selected' : '' ?>>
                        <?= e($level) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['light_level'])): ?><div class="invalid-feedback"><?= e($errors['light_level']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="care_level">Care difficulty</label>
            <select class="form-select <?= isset($errors['care_level']) ? 'is-invalid' : '' ?>" id="care_level" name="care_level" required>
                <option value="">Choose…</option>
                <?php foreach (CARE_LEVELS as $level): ?>
                    <option value="<?= e($level) ?>" <?= ($product['care_level'] ?? '') === $level ? 'selected' : '' ?>>
                        <?= e($level) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['care_level'])): ?><div class="invalid-feedback"><?= e($errors['care_level']) ?></div><?php endif; ?>
        </div>

        <div class="col-12">
            <label class="form-label" for="description">Description</label>
            <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                      id="description" name="description" rows="4" maxlength="2000" required><?= e($product['description'] ?? '') ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <div class="invalid-feedback"><?= e($errors['description']) ?></div>
            <?php else: ?>
                <div class="form-text">Shown on the product card and detail page. Keep it to two or three helpful sentences.</div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <label class="form-label" for="image_path">Image path</label>
            <div class="d-flex align-items-center gap-3">
                <img src="<?= e(product_image($currentImage)) ?>" alt="" width="56" height="56"
                     class="admin-product-thumb" id="imagePreview">
                <input type="text" class="form-control <?= isset($errors['image_path']) ? 'is-invalid' : '' ?>"
                       id="image_path" name="image_path" list="imageOptions" maxlength="255"
                       value="<?= e($currentImage) ?>">
            </div>
            <datalist id="imageOptions">
                <?php foreach ($imageOptions as $option): ?>
                    <option value="<?= e($option) ?>"></option>
                <?php endforeach; ?>
            </datalist>
            <?php if (isset($errors['image_path'])): ?>
                <div class="invalid-feedback d-block"><?= e($errors['image_path']) ?></div>
            <?php else: ?>
                <div class="form-text">Use a local asset path, e.g. <?= e(DEFAULT_PRODUCT_IMAGE) ?>.</div>
            <?php endif; ?>
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                    <?= (int) ($product['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_active">
                    Active in the storefront
                </label>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 flex-wrap mt-4 pt-3 border-top">
        <button type="submit" class="btn btn-jungle"><?= e($submitLabel ?? 'Save product') ?></button>
        <a class="btn btn-soft" href="<?= e(url('/admin/products/index.php')) ?>">Cancel</a>
    </div>
</form>

<script>
(function () {
    var input = document.getElementById('image_path');
    var preview = document.getElementById('imagePreview');
    var fallback = <?= json_encode(url(DEFAULT_PRODUCT_IMAGE)) ?>;

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', function () {
        var value = input.value.trim();
        preview.src = /^assets\/images\/products\/[A-Za-z0-9._-]+$/.test(value)
            ? <?= json_encode(BASE_URL . '/') ?> + value
            : fallback;
    });
})();
</script>
