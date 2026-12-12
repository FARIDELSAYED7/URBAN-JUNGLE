# Setup guide

Urban Jungle is a plain PHP application — no framework, no Composer dependencies. All you need is
PHP with PDO MySQL and a MySQL server.

## 1. Requirements

| Component | Version | Notes |
|---|---|---|
| PHP | 8.1+ | extensions: `pdo_mysql`, `mbstring`, `session` |
| MySQL | 8.0+ | MariaDB 10.4+ also works |
| Web server | any | PHP built-in server is fine for coursework |
| Node.js | 18+ | optional, only to rebuild Tailwind CSS |

Verify PHP:

```bash
php -v
php -m | grep -i pdo_mysql
```

## 2. Create the database

The schema script creates the `urban_jungle` database if needed and recreates the four tables.

```bash
mysql -u root -p < database/schema.sql
```

If your MySQL account cannot create databases, create one manually and remove the
`CREATE DATABASE` / `USE` lines, then import into that database.

Tables created:

- `users` — administrators (and future customers); bcrypt password hashes
- `products` — catalog with care attributes, soft-delete flag, price
- `orders` — guest orders with copied contact details and totals
- `order_items` — purchase-time name/price snapshots per line

## 3. Seed demo data and the administrator

```bash
php database/seed.php
```

The seeder is safe to re-run:

- products are inserted or updated by slug (10 plants covering every filter value)
- the admin account is left untouched if it already exists

Override the defaults:

```bash
ADMIN_EMAIL=owner@example.com ADMIN_PASSWORD='choose-a-strong-one' php database/seed.php
```

To change an existing admin password, generate a new hash and update the row:

```bash
php -r "echo password_hash('NewPassword#1', PASSWORD_DEFAULT), PHP_EOL;"
mysql -u root -p urban_jungle \
  -e "UPDATE users SET password_hash='<paste-hash>' WHERE email='admin@urbanjungle.test';"
```

## 4. Configure the connection

Defaults:

| Setting | Default |
|---|---|
| `DB_HOST` | `127.0.0.1` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `urban_jungle` |
| `DB_USER` | `root` |
| `DB_PASS` | (empty) |

Set environment variables in the shell or in your web server config:

```bash
export DB_USER=urban_user
export DB_PASS='app-password'
export DB_NAME=urban_jungle
```

Use `DB_SOCKET=/path/to/mysql.sock` to connect over a Unix socket instead of host/port.

Optional app settings:

| Variable | Default | Meaning |
|---|---|---|
| `APP_BASE_URL` | `''` | Set when the app is served from a subfolder, e.g. `/urban-jungle` |
| `APP_CURRENCY` | `$` | Currency symbol used in views |
| `APP_MAX_CART_QTY` | `10` | Maximum quantity per cart line |
| `APP_DEBUG` | `0` | `1` shows PHP errors — local only, never in a submission demo |

## 5. Run the application

From the project root:

```bash
php -S 127.0.0.1:8000 router.php
```

Open <http://127.0.0.1:8000/>. The document root is the project root; `router.php`
prevents visitors downloading `app/`, `database/`, `docs/` or the README while still
serving pages and static assets normally.

### XAMPP / MAMP

1. Copy the whole project folder into `htdocs` (XAMPP) or `htdocs` (MAMP).
2. Start Apache and MySQL.
3. Import `database/schema.sql` with phpMyAdmin, then run `php database/seed.php`
   (or browse to the file once from the CLI).
4. Visit `http://localhost/urban-jungle/` and set `APP_BASE_URL=/urban-jungle` if links
   are generated without the folder prefix. The app auto-detects nothing — set it explicitly
   when running from a subdirectory.

> Apache users: the project has no `.htaccess`; all links are explicit `.php` routes, so
> `mod_rewrite` is not needed.

## 6. First-run checklist

- [ ] Home page loads with three featured plants
- [ ] `/shop.php` lists 10 plants and filters work
- [ ] Adding a plant updates the cart badge and offcanvas
- [ ] Checkout accepts the form and shows an order reference
- [ ] `SELECT * FROM orders;` shows the new order and `order_items` its lines
- [ ] `/admin/login.php` accepts the seeded credentials
- [ ] Creating/editing/deactivating a plant changes the catalog
- [ ] Signed-out access to `/admin/products/index.php` redirects to sign-in
- [ ] `curl` to `/api/cart-add.php` without a CSRF token returns 419

## 7. Rebuilding front-end assets

```bash
npm install
npm run css:build     # or: npm run css:watch
node scripts/generate-product-art.js
```

Bootstrap 5.3.3 is vendored under `assets/vendor/bootstrap/` so the site works offline.
Tailwind's preflight is disabled in `tailwind.config.js` to avoid overriding Bootstrap form styles.

## 8. Troubleshooting

| Symptom | Likely cause | Fix |
|---|---|---|
| “The store is temporarily unavailable.” | DB connection failed | Check env vars and that MySQL is running; see PHP error log |
| Blank page / HTTP 500 | PHP error | Set `APP_DEBUG=1` locally and check the log |
| Cart badge does not update | API blocked or CSRF stale | Check browser console/network; refresh the page |
| Filters return nothing unexpectedly | SQL seed data missing | Re-run `php database/seed.php` |
| Styling looks broken | `assets/css/tailwind.css` missing | Run `npm run css:build` |
| Images 404 | Project served from a subfolder | Set `APP_BASE_URL` correctly |
| 419 on checkout | Session expired | Refresh the page and resubmit |

## 9. Data reset

To start from a clean slate:

```bash
mysql -u root -p < database/schema.sql
php database/seed.php
```
