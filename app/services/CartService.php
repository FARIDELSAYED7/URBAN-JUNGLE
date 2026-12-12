<?php
/**
 * PHP-session shopping cart.
 *
 * The session is the single source of truth. Every total is derived from the
 * current MySQL price, so values posted by the browser are never trusted.
 */

declare(strict_types=1);

final class CartService
{
    /** @return array<int,int> product_id => quantity */
    public static function raw(): array
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!is_array($cart)) {
            return [];
        }

        $clean = [];
        foreach ($cart as $id => $qty) {
            $id = (int) $id;
            $qty = (int) $qty;
            if ($id > 0 && $qty > 0) {
                $clean[$id] = min($qty, MAX_CART_QUANTITY);
            }
        }

        return $clean;
    }

    private static function save(array $cart): void
    {
        $_SESSION['cart'] = $cart;
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function add(int $productId, int $quantity): array
    {
        if ($productId <= 0) {
            return ['ok' => false, 'message' => 'That plant could not be found.'];
        }
        if ($quantity < 1 || $quantity > MAX_CART_QUANTITY) {
            return ['ok' => false, 'message' => 'Quantity must be between 1 and ' . MAX_CART_QUANTITY . '.'];
        }

        $product = ProductService::findActive($productId);
        if ($product === null) {
            return ['ok' => false, 'message' => 'This plant is currently unavailable and cannot be ordered.'];
        }

        $cart = self::raw();
        $current = $cart[$productId] ?? 0;
        $next = min($current + $quantity, MAX_CART_QUANTITY);
        $cart[$productId] = $next;
        self::save($cart);

        $message = $current > 0 && $next === $current
            ? 'You already have the maximum quantity of ' . MAX_CART_QUANTITY . ' for this plant.'
            : 'Added to your cart.';

        return ['ok' => true, 'message' => $message];
    }

    public static function update(int $productId, int $quantity): array
    {
        $cart = self::raw();

        if (!isset($cart[$productId])) {
            return ['ok' => false, 'message' => 'That plant is not in your cart.'];
        }
        if ($quantity < 1 || $quantity > MAX_CART_QUANTITY) {
            return ['ok' => false, 'message' => 'Quantity must be between 1 and ' . MAX_CART_QUANTITY . '.'];
        }

        $cart[$productId] = $quantity;
        self::save($cart);

        return ['ok' => true, 'message' => 'Cart updated.'];
    }

    public static function remove(int $productId): array
    {
        $cart = self::raw();

        if (!isset($cart[$productId])) {
            return ['ok' => false, 'message' => 'That plant is not in your cart.'];
        }

        unset($cart[$productId]);
        self::save($cart);

        return ['ok' => true, 'message' => 'Item removed from your cart.'];
    }

    /**
     * Build a priced cart snapshot and reconcile unavailable products.
     *
     * @return array{
     *   items: array<int,array<string,mixed>>,
     *   count: int,
     *   subtotal_cents: int,
     *   subtotal: string,
     *   notices: array<int,string>,
     *   empty: bool
     * }
     */
    public static function summary(): array
    {
        $cart = self::raw();
        $notices = [];
        $changed = false;

        if ($cart === []) {
            return self::emptySummary();
        }

        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = db()->prepare('SELECT id, name, slug, price, image_path, light_level, care_level, is_active
                               FROM products WHERE id IN (' . $placeholders . ')');
        $stmt->execute($ids);
        $products = [];
        foreach ($stmt->fetchAll() as $row) {
            $products[(int) $row['id']] = $row;
        }

        $items = [];
        $subtotalCents = 0;
        $count = 0;

        foreach ($cart as $id => $quantity) {
            $product = $products[$id] ?? null;

            if ($product === null || (int) $product['is_active'] !== 1) {
                unset($cart[$id]);
                $changed = true;
                $label = $product['name'] ?? 'A plant in your cart';
                $notices[] = $label . ' is no longer available and was removed from your cart.';
                continue;
            }

            $quantity = max(1, min((int) $quantity, MAX_CART_QUANTITY));
            $unitCents = to_cents($product['price']);
            $lineCents = $unitCents * $quantity;
            $subtotalCents += $lineCents;
            $count += $quantity;

            $items[] = [
                'id'               => (int) $product['id'],
                'name'             => $product['name'],
                'slug'             => $product['slug'],
                'image'            => product_image($product['image_path']),
                'light_level'      => $product['light_level'],
                'care_level'       => $product['care_level'],
                'quantity'         => $quantity,
                'unit_price_cents' => $unitCents,
                'line_total_cents' => $lineCents,
                'unit_price'       => money($unitCents / 100),
                'line_total'       => money($lineCents / 100),
            ];
        }

        if ($changed) {
            self::save($cart);
        }

        if ($items === []) {
            $summary = self::emptySummary();
            $summary['notices'] = $notices;
            return $summary;
        }

        return [
            'items'          => $items,
            'count'          => $count,
            'subtotal_cents' => $subtotalCents,
            'subtotal'       => money($subtotalCents / 100),
            'notices'        => $notices,
            'empty'          => false,
        ];
    }

    private static function emptySummary(): array
    {
        return [
            'items'          => [],
            'count'          => 0,
            'subtotal_cents' => 0,
            'subtotal'       => money(0),
            'notices'        => [],
            'empty'          => true,
        ];
    }
}
