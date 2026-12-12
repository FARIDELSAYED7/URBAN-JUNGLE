<?php
/**
 * GET  /api/cart-summary.php — current cart snapshot
 * POST /api/cart-summary.php — not supported
 */

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    json_response(['ok' => false, 'message' => 'Use GET for the cart summary.'], 405);
}

json_response([
    'ok'   => true,
    'cart' => CartService::summary(),
]);
