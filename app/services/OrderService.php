<?php
/**
 * Checkout order creation and administrator order queries.
 */

declare(strict_types=1);

final class OrderService
{
    /**
     * Persist the session cart as one order plus its line items.
     *
     * Prices are re-read from MySQL inside the transaction; any unavailable
     * product aborts the checkout so a partial or stale order is never stored.
     *
     * @throws DomainException when the cart is empty or has become unavailable
     */
    public static function create(array $customer): array
    {
        $cart = CartService::raw();
        if ($cart === []) {
            throw new DomainException('Your cart is empty. Add a plant before checking out.');
        }

        $pdo = db();
        $pdo->beginTransaction();

        try {
            $ids = array_keys($cart);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare('SELECT id, name, price, is_active
                                   FROM products
                                   WHERE id IN (' . $placeholders . ')
                                   FOR UPDATE');
            $stmt->execute($ids);

            $products = [];
            foreach ($stmt->fetchAll() as $row) {
                $products[(int) $row['id']] = $row;
            }

            $items = [];
            $subtotalCents = 0;

            foreach ($cart as $id => $quantity) {
                $product = $products[$id] ?? null;
                if ($product === null || (int) $product['is_active'] !== 1) {
                    throw new DomainException('A plant in your cart is no longer available. Please review your cart.');
                }

                $quantity = max(1, min((int) $quantity, MAX_CART_QUANTITY));
                $unitCents = to_cents($product['price']);
                $lineCents = $unitCents * $quantity;
                $subtotalCents += $lineCents;

                $items[] = [
                    'product_id'   => (int) $product['id'],
                    'product_name' => $product['name'],
                    'unit_cents'   => $unitCents,
                    'quantity'     => $quantity,
                    'line_cents'   => $lineCents,
                ];
            }

            $orderNumber = self::uniqueOrderNumber($pdo);
            $totalDecimal = cents_to_decimal($subtotalCents);

            $orderStmt = $pdo->prepare('INSERT INTO orders
                (order_number, user_id, customer_name, email, phone, address, notes, subtotal, total, status)
                VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?)');
            $orderStmt->execute([
                $orderNumber,
                $customer['customer_name'],
                $customer['email'],
                $customer['phone'],
                $customer['address'],
                $customer['notes'] !== '' ? $customer['notes'] : null,
                $totalDecimal,
                $totalDecimal,
                'pending',
            ]);

            $orderId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items
                (order_id, product_id, product_name_snapshot, unit_price, quantity, line_total)
                VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($items as $item) {
                $itemStmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['product_name'],
                    cents_to_decimal($item['unit_cents']),
                    $item['quantity'],
                    cents_to_decimal($item['line_cents']),
                ]);
            }

            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($exception instanceof DomainException) {
                throw $exception;
            }

            error_log('Order creation failed: ' . $exception->getMessage());
            throw new RuntimeException('We could not place your order just now. Please try again.', 0, $exception);
        }

        CartService::clear();

        return [
            'id'           => $orderId,
            'order_number' => $orderNumber,
            'total_cents'  => $subtotalCents,
            'total'        => $totalDecimal,
        ];
    }

    private static function uniqueOrderNumber(PDO $pdo): string
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $candidate = 'UJ-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $stmt = $pdo->prepare('SELECT id FROM orders WHERE order_number = ? LIMIT 1');
            $stmt->execute([$candidate]);
            if (!$stmt->fetch()) {
                return $candidate;
            }
        }

        throw new RuntimeException('Could not allocate an order reference.');
    }

    /** Order with line items, used for the confirmation page. */
    public static function findWithItems(int $orderId): ?array
    {
        $stmt = db()->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();

        if ($order === false) {
            return null;
        }

        $itemStmt = db()->prepare('SELECT oi.*, p.image_path, p.slug
                                   FROM order_items oi
                                   LEFT JOIN products p ON p.id = oi.product_id
                                   WHERE oi.order_id = ?
                                   ORDER BY oi.id ASC');
        $itemStmt->execute([$orderId]);
        $order['items'] = $itemStmt->fetchAll();

        return $order;
    }

    /** Administrator order list (P1). */
    public static function recent(int $limit = 50): array
    {
        $stmt = db()->prepare('SELECT * FROM orders ORDER BY created_at DESC, id DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $orderId, string $status): bool
    {
        if (!in_array($status, ORDER_STATUSES, true)) {
            return false;
        }

        $exists = db()->prepare('SELECT id FROM orders WHERE id = ? LIMIT 1');
        $exists->execute([$orderId]);
        if (!$exists->fetch()) {
            return false;
        }

        $stmt = db()->prepare('UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
        $stmt->execute([$status, $orderId]);
        return true;
    }
}
