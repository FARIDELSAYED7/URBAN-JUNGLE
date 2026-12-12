# 03 — Architecture and code tour

## 1. Stack and responsibilities

| Layer | Technology | Responsibility | Why |
|---|---|---|---|
| Markup | Semantic HTML5 | Page structure, forms, tables, navigation | Accessibility and the HTML rubric |
| Layout | Bootstrap 5.3.3 (vendored) | Grid, navbar, offcanvas, forms, tables, buttons | Reliable responsive components, works offline |
| Utilities/theme | Tailwind 3.4 (compiled) | Product-card spacing, typography, colours, shadows | Fast consistent utility styling; brand layer over Bootstrap |
| Behaviour | Vanilla JavaScript | Cart fetch/render, filter auto-submit, validation, toasts | No framework required by the brief; demonstrates the DOM/fetch |
| Server | PHP 8.1+ | Sessions, auth, validation, queries, transactions, CRUD | Course requirement and the core of the back end |
| Database | MySQL 8+ / InnoDB | Products, users, orders, order items | Relational integrity and history |
| Access | PDO | Prepared statements, exceptions, transactions | SQL-injection prevention and clean error handling |

No framework, no Composer, no runtime build step. Bootstrap and the compiled
Tailwind CSS are committed, so the app runs on XAMPP/MAMP or `php -S` directly.

## 2. Directory map

```
index.php, shop.php, product.php          customer pages
checkout.php, order-success.php           checkout flow
admin/                                    protected UI
  login.php, logout.php
  products/{index,create,edit,activate,deactivate}.php
  orders/{index,status}.php
api/                                      JSON cart endpoints
app/
  bootstrap.php                           session + libraries + headers
  config/{config,database}.php            settings + PDO factory
  includes/                               functions, auth, csrf, validation,
                                          header/footer, cart panel, product card,
                                          admin header/footer/form
  services/                               ProductService, CartService, OrderService
assets/
  css/app.css                             brand layer
  css/tailwind.css                        compiled utilities
  js/app.js                               storefront behaviour
  images/products/*.svg                   10 illustrations + placeholder
  vendor/bootstrap/                       Bootstrap CSS + bundle
database/schema.sql, seed.php             reproducible data
scripts/                                  art generator, demo reset, packaging
docs/                                     PRD, setup, tests, discussion pack
router.php, .htaccess                     protect source/docs in dev/Apache
```

The pages are thin controllers: they read input, call a service, and render a
view. Business rules live in `app/services/`; shared view helpers live in
`app/includes/`.

## 3. Request lifecycles

### 3.1 A normal page

```
Browser GET /shop.php?light=Low
  └─ app/bootstrap.php
       ├─ config + PDO factory
       ├─ start session (HttpOnly, SameSite=Lax)
       ├─ security headers
       └─ shared helpers + services
  └─ catalog_filters($_GET)          validate/normalise input
  └─ ProductService::catalog(...)    prepared SELECT, active only
  └─ header.php                      renders nav + server-side cart summary
  └─ shop.php view                   cards + filter UI
  └─ footer.php                      offcanvas + toast shell + app.js
```

### 3.2 Cart mutation

```
JS click "Add to cart"
  └─ fetch POST /api/cart-add.php
       headers: X-CSRF-Token, Content-Type: application/json
       body: {product_id, quantity}
  └─ bootstrap + csrf_api_guard()     419 on missing/stale token
  └─ CartService::add()              validate product active, 1..10
  └─ CartService::summary()          re-read prices, rebuild totals, reconcile
  └─ JSON {ok, message, cart}
  └─ app.js renderCart()             badge, items, subtotal, empty state
```

The response always contains the full cart, so JavaScript never has to guess the
new state. Responses are sequenced so an older reply cannot overwrite a newer one
(`assets/js/app.js:238`).

### 3.3 Checkout

```
POST /checkout.php
  └─ csrf_guard()                       419 on bad token
  └─ validate_checkout_input($_POST)     name, email, phone, address, notes
  └─ CartService::summary()              remove inactive products, add notices
  └─ OrderService::create($customer)
       beginTransaction()
       SELECT ... FOR UPDATE             lock current product rows
       verify exists + is_active
       compute line totals in integer cents
       generate unique UJ-YYMMDD-XXXXXX
       INSERT orders
       INSERT order_items (snapshot name + unit price)
       commit()
       rollback on any failure
  └─ session: last_order_id = order id
  └─ CartService::clear()
  └─ 302 redirect /order-success.php     POST/Redirect/GET
```

If validation or the transaction fails, the cart is **not** cleared and the form
is re-rendered with safe error messages (`checkout.php:22-55`).

### 3.4 Administration

```
POST /admin/products/edit.php?id=3
  └─ require_admin()                 no session → redirect (or 403 for JSON)
  └─ csrf_guard()                    form token, hash_equals
  └─ validate_product_input()        allowed enums, price, slug uniqueness, safe path
  └─ ProductService::update()
  └─ flash + redirect to list        PRG prevents duplicate writes on refresh
```

## 4. Data model

```
users (0..1) ───< orders (1) ───< order_items >─── (1) products
```

| Table | Purpose | Important fields |
|---|---|---|
| `users` | Administrators (role extensible to customers) | `email` unique, `password_hash`, `role` |
| `products` | Catalog | `slug` unique, `price DECIMAL`, `light_level`, `care_level`, `is_active` |
| `orders` | One per checkout | `order_number` unique, nullable `user_id`, copied customer details, `subtotal`, `total`, `status` |
| `order_items` | Purchase-time line snapshot | `product_name_snapshot`, `unit_price`, `quantity`, `line_total` |

Integrity rules:

- Foreign keys: `orders.user_id → users.id` (`SET NULL`), `order_items → orders`
  and `order_items → products` (`RESTRICT`, history is never silently deleted).
- Checks: `price > 0`, `quantity > 0`.
- Indexes: `is_active`, `light_level`, `care_level`, `price`; order `created_at`,
  `status`; `order_items.order_id`.
- Snapshot columns mean later catalog edits never rewrite past orders.
- Soft delete (`is_active = 0`) keeps product references valid.

Full DDL: `database/schema.sql`.

## 5. Key code references

### 5.1 PDO connection — `app/config/database.php:18`

```php
$pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
```

Environment-driven credentials, `utf8mb4`, real prepared statements, exceptions.

### 5.2 Session and security headers — `app/bootstrap.php:24-41`

```php
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $secure,
]);
session_name('urbanjungle_session');
session_start();
```

### 5.3 Cart summary — `app/services/CartService.php:118-205`

- Reads `$_SESSION['cart']` as `product_id => qty`.
- One `SELECT … WHERE id IN (?, ?, …)` for the whole cart.
- Removes missing/inactive products and records notices.
- Uses `to_cents()` and integer arithmetic; formats only at the edge.
- Returns items, count, subtotal in cents and display form, notices, empty flag.

### 5.4 Order transaction — `app/services/OrderService.php:20-121`

```php
$pdo->beginTransaction();
$stmt = $pdo->prepare('SELECT id, name, price, is_active
                       FROM products WHERE id IN (...) FOR UPDATE');
...
$pdo->prepare('INSERT INTO orders (...) VALUES (...)')->execute([...]);
foreach ($items as $item) {
    $itemStmt->execute([...]);   // order_items snapshot
}
$pdo->commit();
// on Throwable: rollBack(), log, safe RuntimeException
```

`FOR UPDATE` locks the selected product rows until commit, so a concurrent price
change or deactivation cannot produce a half-valid order. The submitted order
total is never read; it is derived from the locked rows.

### 5.5 Checkout controller — `checkout.php:22-55`

Validates CSRF, validates fields, reconciles the cart, attempts the service,
stores the new order id in the session, clears the cart only on success, then
redirects. Errors keep the submitted values and the cart.

### 5.6 Authentication — `app/includes/auth.php:36-77`

```php
$stmt = db()->prepare('SELECT id, password_hash FROM users
                       WHERE email = ? AND role = ? LIMIT 1');
...
if ($user === false || !password_verify($password, $user['password_hash'])) {
    return false;          // one generic error; no account enumeration
}
session_regenerate_id(true);
$_SESSION['admin_id'] = (int) $user['id'];
```

`require_admin()` is called by every admin page and write endpoint. Logout clears
the session and cookie.

### 5.7 CSRF — `app/includes/csrf.php:8-58`

- One random token per session (`random_bytes(32)`).
- Hidden field for forms; `X-CSRF-Token` for JSON.
- `hash_equals` comparison, HTTP 419 on failure.
- Applied to checkout, admin writes and all cart mutations.

### 5.8 Validation — `app/includes/validation.php`

- `validate_product_input()` (line 13): required fields, price format and `> 0`,
  enums for light/care, slug uniqueness, image-path whitelist.
- `validate_checkout_input()` (line 86): name length, `FILTER_VALIDATE_EMAIL`,
  phone character/length rule, address length, notes cap.
- `catalog_filters()` (line 133): whitelists enum filters, validates amounts,
  swaps reversed ranges, records human-readable notices.

### 5.9 JavaScript cart — `assets/js/app.js`

| Function | Line | Role |
|---|---|---|
| `renderCart` | 164 | Rebuilds items with DOM APIs (no `innerHTML` for user data) |
| `cartRequest` | 210 | fetch + JSON + CSRF header + error normalisation |
| `mutateCart` | 238 | Sequence guard, toasts, pending state |
| checkout validation | 428 | Field-level validity and focus management |

Product names are inserted with `textContent`, not HTML strings, so the cart
renderer is XSS-safe even before server escaping.

## 6. Design decisions and trade-offs

| Decision | Reason | Trade-off |
|---|---|---|
| Session cart, not DB cart | Explicit course requirement; no abandoned-cart table; simple | Not shared across devices; lost when the session expires |
| Server recalculates everything | Browser values are untrusted | Slightly more queries per cart update |
| Integer cents in PHP | Avoids floating-point drift | Conversion at boundaries |
| Transaction + `FOR UPDATE` | Prevents partial orders and stale prices | Brief row locks; fine at coursework scale |
| Soft delete | Preserves order history and FKs | Catalog table grows; filters must respect `is_active` |
| Snapshot order items | Historical accuracy | Small duplication of name/price |
| Services + thin pages | Testable, readable, avoids copy-paste | A little more structure than a beginner project |
| Bootstrap + Tailwind | Brief requires both | Needs deliberate isolation |
| Vanilla JS | Brief; shows fundamentals | More manual DOM code than React/Vue |
| Guest checkout | PRD assumption; avoids auth blocker | No account order history |
| PRG after writes | Prevents duplicate submits on refresh | Requires session flash + last-order id |

### Bootstrap/Tailwind isolation

Both frameworks style base elements. Three concrete controls:

1. Tailwind `preflight` is disabled (`tailwind.config.js`), so Bootstrap's form
   and typography resets survive.
2. Tailwind's `.collapse` and `.container` utilities are blocklisted because they
   collide with Bootstrap's navbar collapse and grid container.
3. Bootstrap owns components/layout; Tailwind utilities are used mainly for card
   and spacing details; brand tokens live in `assets/css/app.css`.

That conflict was found during visual testing: the navbar disappeared because
Tailwind's `visibility: collapse` overrode Bootstrap. It is a good example to
mention — testing after integration mattered.

## 7. Performance and scale

Current choices are appropriate for a 10-product coursework catalog:

- One query for the catalog; one `IN (...)` query for the whole cart.
- Indexes cover the filter columns and order lookups.
- Images are small local SVGs; no third-party requests.
- Bootstrap/Tailwind are served locally with cache-busting `?v=mtime`.

At larger scale I would add pagination, full-text or indexed search, a compiled
asset pipeline with long-lived cache headers, and possibly move the cart to the
database. Those are documented as future work, not pretended to be done.

## 8. “Show me where…” quick answers

| Question | File |
|---|---|
| Database connection | `app/config/database.php` |
| Session/cookie setup | `app/bootstrap.php` |
| Cart logic and totals | `app/services/CartService.php` |
| Order transaction and reference | `app/services/OrderService.php` |
| Catalog query and filters | `app/services/ProductService.php`, `app/includes/validation.php` |
| Checkout flow | `checkout.php` |
| Admin protection | `app/includes/auth.php`, every `admin/**` page |
| CSRF | `app/includes/csrf.php` |
| Validation | `app/includes/validation.php` |
| Cart UI behaviour | `assets/js/app.js` |
| Schema, keys, indexes | `database/schema.sql` |
| Seed catalog/admin | `database/seed.php` |
| Brand styles | `assets/css/app.css` |
