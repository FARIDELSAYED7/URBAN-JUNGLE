<?php
/**
 * Seeder: default administrator + demo catalog.
 *
 * Usage: php database/seed.php
 * Safe to re-run; catalog rows are updated in place by slug and the admin
 * account is left untouched if it already exists.
 */

declare(strict_types=1);

// Seeding is a deployment/CLI task; never allow it to be triggered by a URL.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run this script from the command line.');
}

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';

$adminEmail = (string) env_value('ADMIN_EMAIL', 'admin@urbanjungle.test');
$adminPassword = (string) env_value('ADMIN_PASSWORD', 'JungleAdmin#2026');

$products = [
    [
        'name' => 'Snake Plant',
        'slug' => 'snake-plant',
        'description' => 'Architectural, upright leaves that tolerate low light and irregular watering. One of the most forgiving plants for a first-time owner.',
        'price' => '24.99',
        'light_level' => 'Low',
        'care_level' => 'Easy',
        'image_path' => 'assets/images/products/snake-plant.svg',
    ],
    [
        'name' => 'Golden Pothos',
        'slug' => 'golden-pothos',
        'description' => 'A trailing vine with heart-shaped, gold-splashed leaves. Happy on a shelf or cascading from a hanging pot, and quick to forgive missed waterings.',
        'price' => '18.50',
        'light_level' => 'Medium Indirect',
        'care_level' => 'Easy',
        'image_path' => 'assets/images/products/golden-pothos.svg',
    ],
    [
        'name' => 'Monstera Deliciosa',
        'slug' => 'monstera-deliciosa',
        'description' => 'Bold split leaves and tropical presence. Give it bright indirect light, room to climb, and a little patience while new leaves unfurl.',
        'price' => '42.00',
        'light_level' => 'Bright Indirect',
        'care_level' => 'Moderate',
        'image_path' => 'assets/images/products/monstera-deliciosa.svg',
    ],
    [
        'name' => 'Peace Lily',
        'slug' => 'peace-lily',
        'description' => 'Glossy leaves and calm white blooms. It tells you when it is thirsty by drooping slightly, then perks up after a drink.',
        'price' => '32.00',
        'light_level' => 'Medium Indirect',
        'care_level' => 'Moderate',
        'image_path' => 'assets/images/products/peace-lily.svg',
    ],
    [
        'name' => 'Fiddle Leaf Fig',
        'slug' => 'fiddle-leaf-fig',
        'description' => 'A statement tree with large violin-shaped leaves. It rewards a stable spot with bright light and a consistent watering routine.',
        'price' => '58.00',
        'light_level' => 'Bright Indirect',
        'care_level' => 'Advanced',
        'image_path' => 'assets/images/products/fiddle-leaf-fig.svg',
    ],
    [
        'name' => 'ZZ Plant',
        'slug' => 'zz-plant',
        'description' => 'Waxy, deep-green stems that cope with low light and dry spells. An easy, sculptural plant for desks and shaded corners.',
        'price' => '29.00',
        'light_level' => 'Low',
        'care_level' => 'Easy',
        'image_path' => 'assets/images/products/zz-plant.svg',
    ],
    [
        'name' => 'Spider Plant',
        'slug' => 'spider-plant',
        'description' => 'Cheerful striped leaves and generous baby plantlets. A fast grower that looks lovely in a bright kitchen or bathroom.',
        'price' => '21.00',
        'light_level' => 'Medium Indirect',
        'care_level' => 'Easy',
        'image_path' => 'assets/images/products/spider-plant.svg',
    ],
    [
        'name' => 'Calathea Orbifolia',
        'slug' => 'calathea-orbifolia',
        'description' => 'Round, silver-striped leaves that fold at night. It prefers steady humidity and soft, indirect light — best for a careful plant keeper.',
        'price' => '46.00',
        'light_level' => 'Bright Indirect',
        'care_level' => 'Advanced',
        'image_path' => 'assets/images/products/calathea-orbifolia.svg',
    ],
    [
        'name' => 'Rubber Plant',
        'slug' => 'rubber-plant',
        'description' => 'Thick, glossy burgundy-green leaves on a sturdy upright stem. A reliable indoor tree for a bright room with space to grow.',
        'price' => '36.50',
        'light_level' => 'Bright Indirect',
        'care_level' => 'Moderate',
        'image_path' => 'assets/images/products/rubber-plant.svg',
    ],
    [
        'name' => 'Aloe Vera',
        'slug' => 'aloe-vera',
        'description' => 'A sun-loving succulent with fleshy, gel-filled leaves. Let the soil dry completely between waterings and give it the brightest spot you have.',
        'price' => '16.00',
        'light_level' => 'Bright Indirect',
        'care_level' => 'Easy',
        'image_path' => 'assets/images/products/aloe-vera.svg',
    ],
];

$pdo = db();

$adminStmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$adminStmt->execute([$adminEmail]);

if ($adminStmt->fetch()) {
    echo "Admin already exists: {$adminEmail} (password unchanged)\n";
} else {
    $insert = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)');
    $insert->execute([
        'Store Administrator',
        $adminEmail,
        password_hash($adminPassword, PASSWORD_DEFAULT),
        'admin',
    ]);
    echo "Created admin: {$adminEmail} / {$adminPassword}\n";
}

$productStmt = $pdo->prepare('INSERT INTO products
    (name, slug, description, price, light_level, care_level, image_path, is_active)
    VALUES (:name, :slug, :description, :price, :light_level, :care_level, :image_path, 1)
    ON DUPLICATE KEY UPDATE
        name = VALUES(name),
        description = VALUES(description),
        price = VALUES(price),
        light_level = VALUES(light_level),
        care_level = VALUES(care_level),
        image_path = VALUES(image_path)');

foreach ($products as $product) {
    $productStmt->execute($product);
}

$total = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$active = (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_active = 1')->fetchColumn();

echo "Seed complete: {$total} products ({$active} active).\n";
echo "Storefront admin sign-in: /admin/login.php\n";
