<?php
/**
 * POST /api/cart-update.php — change the quantity of a cart item.
 * Body: { product_id: int, quantity: int, csrf_token?: string }
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (!is_post()) {
    json_response(['ok' => false, 'message' => 'Use POST to update your cart.'], 405);
}

csrf_api_guard();

$data = request_data();
$productId = isset($data['product_id']) ? (int) $data['product_id'] : 0;
$quantity = filter_var($data['quantity'] ?? null, FILTER_VALIDATE_INT);
$quantity = $quantity === false ? 0 : (int) $quantity;

$result = CartService::update($productId, $quantity);

json_response([
    'ok'      => $result['ok'],
    'message' => $result['message'],
    'cart'    => CartService::summary(),
], $result['ok'] ? 200 : 422);
