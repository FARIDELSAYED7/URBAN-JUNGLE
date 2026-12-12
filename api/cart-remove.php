<?php
/**
 * POST /api/cart-remove.php — remove one product from the session cart.
 * Body: { product_id: int, csrf_token?: string }
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (!is_post()) {
    json_response(['ok' => false, 'message' => 'Use POST to remove an item.'], 405);
}

csrf_api_guard();

$data = request_data();
$productId = isset($data['product_id']) ? (int) $data['product_id'] : 0;

$result = CartService::remove($productId);

json_response([
    'ok'      => $result['ok'],
    'message' => $result['message'],
    'cart'    => CartService::summary(),
], $result['ok'] ? 200 : 422);
