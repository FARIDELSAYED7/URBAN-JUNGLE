<?php
/**
 * Product catalog queries and administrator CRUD operations.
 */

declare(strict_types=1);

final class ProductService
{
    /** Public catalog query with optional, combinable filters. */
    public static function catalog(array $filters): array
    {
        $sql = 'SELECT id, name, slug, description, price, light_level, care_level, image_path, is_active
                FROM products
                WHERE is_active = 1';
        $params = [];

        if (!empty($filters['light'])) {
            $sql .= ' AND light_level = ?';
            $params[] = $filters['light'];
        }

        if (!empty($filters['care'])) {
            $sql .= ' AND care_level = ?';
            $params[] = $filters['care'];
        }

        if (!empty($filters['min_price'])) {
            $sql .= ' AND price >= ?';
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= ' AND price <= ?';
            $params[] = $filters['max_price'];
        }

        if (!empty($filters['q'])) {
            $sql .= ' AND (name LIKE ? OR description LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ' ORDER BY name ASC';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function featured(int $limit = 3): array
    {
        $stmt = db()->prepare('SELECT id, name, slug, description, price, light_level, care_level, image_path
                               FROM products
                               WHERE is_active = 1
                               ORDER BY created_at DESC, id DESC
                               LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findActive(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function findActiveBySlug(string $slug): ?array
    {
        $stmt = db()->prepare('SELECT * FROM products WHERE slug = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function related(int $excludeId, int $limit = 3): array
    {
        $stmt = db()->prepare('SELECT id, name, slug, description, price, light_level, care_level, image_path
                               FROM products
                               WHERE is_active = 1 AND id <> ?
                               ORDER BY care_level ASC, price ASC
                               LIMIT ?');
        $stmt->bindValue(1, $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Administrator list (active + inactive). */
    public static function all(): array
    {
        return db()->query('SELECT * FROM products ORDER BY is_active DESC, name ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $data): int
    {
        $stmt = db()->prepare('INSERT INTO products
            (name, slug, description, price, light_level, care_level, image_path, is_active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['price'],
            $data['light_level'],
            $data['care_level'],
            $data['image_path'],
            $data['is_active'],
        ]);

        return (int) db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = db()->prepare('UPDATE products
            SET name = ?, slug = ?, description = ?, price = ?, light_level = ?, care_level = ?, image_path = ?, is_active = ?
            WHERE id = ?');
        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['price'],
            $data['light_level'],
            $data['care_level'],
            $data['image_path'],
            $data['is_active'],
            $id,
        ]);
    }

    public static function setActive(int $id, bool $active): void
    {
        $stmt = db()->prepare('UPDATE products SET is_active = ? WHERE id = ?');
        $stmt->execute([$active ? 1 : 0, $id]);
    }

    public static function counts(): array
    {
        $row = db()->query('SELECT COUNT(*) AS total, SUM(is_active = 1) AS active FROM products')->fetch();
        return [
            'total'  => (int) ($row['total'] ?? 0),
            'active' => (int) ($row['active'] ?? 0),
        ];
    }

    /** Distinct catalog values actually used, for filter labels. */
    public static function priceBounds(): array
    {
        $row = db()->query('SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM products WHERE is_active = 1')->fetch();
        return [
            'min' => (float) ($row['min_price'] ?? 0),
            'max' => (float) ($row['max_price'] ?? 0),
        ];
    }
}
