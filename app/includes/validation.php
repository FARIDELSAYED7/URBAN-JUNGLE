<?php
/**
 * Server-side validation helpers.
 */

declare(strict_types=1);

/**
 * Validate product form fields.
 *
 * @return array{0: array<string,mixed>, 1: array<string,string>} [clean values, errors]
 */
function validate_product_input(array $input, ?int $ignoreId = null): array
{
    $errors = [];

    $name = input_string($input, 'name');
    if ($name === '') {
        $errors['name'] = 'A product name is required.';
    } elseif (mb_strlen($name) > 120) {
        $errors['name'] = 'The name must be 120 characters or fewer.';
    }

    $description = input_string($input, 'description');
    if ($description === '') {
        $errors['description'] = 'A short description is required.';
    } elseif (mb_strlen($description) > 2000) {
        $errors['description'] = 'The description must be 2000 characters or fewer.';
    }

    $priceRaw = input_string($input, 'price');
    $price = null;
    if ($priceRaw === '' || !preg_match('/^\d{1,7}(\.\d{1,2})?$/', $priceRaw)) {
        $errors['price'] = 'Enter a price such as 24.99 (two decimals maximum).';
    } elseif ((float) $priceRaw <= 0) {
        $errors['price'] = 'The price must be greater than zero.';
    } else {
        $price = number_format((float) $priceRaw, 2, '.', '');
    }

    $light = input_string($input, 'light_level');
    if (!in_array($light, LIGHT_LEVELS, true)) {
        $errors['light_level'] = 'Choose a valid light requirement.';
    }

    $care = input_string($input, 'care_level');
    if (!in_array($care, CARE_LEVELS, true)) {
        $errors['care_level'] = 'Choose a valid care difficulty.';
    }

    $image = input_string($input, 'image_path', DEFAULT_PRODUCT_IMAGE);
    if ($image === '') {
        $image = DEFAULT_PRODUCT_IMAGE;
    }
    if (!preg_match('#^assets/images/products/[A-Za-z0-9._-]+$#', $image)) {
        $errors['image_path'] = 'Use a safe image path such as assets/images/products/monstera.svg.';
    }

    $slug = input_string($input, 'slug');
    $slug = product_slug($slug !== '' ? $slug : $name);
    $stmt = db()->prepare('SELECT id FROM products WHERE slug = ? AND id <> ? LIMIT 1');
    $stmt->execute([$slug, $ignoreId ?? 0]);
    if ($stmt->fetch()) {
        $errors['slug'] = 'Another plant already uses that slug. Choose a different one.';
    }

    $isActive = isset($input['is_active']) && (string) $input['is_active'] === '1' ? 1 : 0;

    return [[
        'name'        => $name,
        'slug'        => $slug,
        'description' => $description,
        'price'       => $price,
        'light_level' => $light,
        'care_level'  => $care,
        'image_path'  => $image,
        'is_active'   => $isActive,
    ], $errors];
}

/**
 * Validate checkout customer fields.
 *
 * @return array{0: array<string,string>, 1: array<string,string>}
 */
function validate_checkout_input(array $input): array
{
    $errors = [];

    $name = input_string($input, 'customer_name');
    if ($name === '') {
        $errors['customer_name'] = 'Enter the name for this order.';
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors['customer_name'] = 'The name must be between 2 and 100 characters.';
    }

    $email = input_string($input, 'email');
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    } elseif (mb_strlen($email) > 190) {
        $errors['email'] = 'The email address is too long.';
    }

    $phone = input_string($input, 'phone');
    if ($phone === '') {
        $errors['phone'] = 'Enter a contact phone number.';
    } elseif (!preg_match('/^[0-9+()\-.\s]{7,25}$/', $phone)) {
        $errors['phone'] = 'Enter a valid phone number (7–25 digits or + ( ) - characters).';
    }

    $address = input_string($input, 'address');
    if ($address === '') {
        $errors['address'] = 'Enter the delivery address.';
    } elseif (mb_strlen($address) < 5 || mb_strlen($address) > 255) {
        $errors['address'] = 'The delivery address must be between 5 and 255 characters.';
    }

    $notes = input_string($input, 'notes');
    if (mb_strlen($notes) > 500) {
        $errors['notes'] = 'Delivery notes must be 500 characters or fewer.';
    }

    return [[
        'customer_name' => $name,
        'email'         => mb_strtolower($email),
        'phone'         => $phone,
        'address'       => $address,
        'notes'         => $notes,
    ], $errors];
}

/** Normalise catalog filter input from the query string. */
function catalog_filters(array $query): array
{
    $light = input_string($query, 'light');
    $care = input_string($query, 'care');
    $min = input_string($query, 'min_price');
    $max = input_string($query, 'max_price');
    $search = input_string($query, 'q');

    $filters = [
        'light'     => in_array($light, LIGHT_LEVELS, true) ? $light : '',
        'care'      => in_array($care, CARE_LEVELS, true) ? $care : '',
        'min_price' => '',
        'max_price' => '',
        'q'         => mb_substr($search, 0, 80),
        'notices'   => [],
    ];

    foreach (['min_price' => 'min', 'max_price' => 'max'] as $key => $label) {
        $value = $key === 'min_price' ? $min : $max;
        if ($value === '') {
            continue;
        }
        if (!preg_match('/^\d{1,7}(\.\d{1,2})?$/', $value)) {
            $filters['notices'][] = 'The ' . $label . ' price filter was not a valid amount and has been ignored.';
            continue;
        }
        $filters[$key] = number_format((float) $value, 2, '.', '');
    }

    if ($filters['min_price'] !== '' && $filters['max_price'] !== '' && (float) $filters['min_price'] > (float) $filters['max_price']) {
        [$filters['min_price'], $filters['max_price']] = [$filters['max_price'], $filters['min_price']];
        $filters['notices'][] = 'The price range was reversed, so we swapped the minimum and maximum.';
    }

    return $filters;
}
