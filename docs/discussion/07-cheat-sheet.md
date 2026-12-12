# 07 — One-page cheat sheet

## Start / reset

```bash
# start (from the project root)
DB_USER=root DB_PASS=yourpass php -S 127.0.0.1:8000 router.php

# wipe and reseed the demo database
DB_USER=root DB_PASS=yourpass ./scripts/reset-demo.sh --yes

# build the submission zip
./scripts/package-submission.sh
```

If using the temporary local instance from the build session:
`DB_SOCKET=/private/var/folders/87/gqwvjgnn24sd2x4vhpxrkffh0000gn/T/opencode/uj-mysql.sock`
and port `8123`; do **not** use those temp paths on another machine.

## URLs

| Purpose | URL |
|---|---|
| Store | `/` |
| Catalog | `/shop.php` |
| Product | `/product.php?slug=monstera-deliciosa` |
| Checkout | `/checkout.php` |
| Admin | `/admin/login.php` |
| Orders | `/admin/orders/index.php` |

## Login and data

- Admin: `admin@urbanjungle.test` / `JungleAdmin#2026`
- 10 plants, 4 tables, 3 light levels, 3 care levels.
- Demo cart: Aloe Vera $16 → quantity 2 = **$32.00**.
- Order reference: `UJ-YYMMDD-XXXXXX`.

## Expected demo results (clean seed)

| Action | Result |
|---|---|
| Catalog | 10 plants |
| Light = Low | 2 plants (Snake Plant, ZZ Plant) |
| Light = Bright Indirect + Care = Moderate + 30–40 | 1 plant (Rubber Plant) |
| Search `monstera` | 1 result |
| Min 100 / max 10 | swapped with a notice, no server error |
| Add Aloe, then + | badge 2, subtotal $32.00 |
| Remove item | empty state, checkout hidden |
| Empty checkout submit | field errors, no DB write |
| Valid checkout | confirmation, cart 0, one order + items |
| Admin deactivate | hidden from storefront, API add returns 422 |
| Signed-out admin URL | redirect to login |

## Key files

| Topic | File |
|---|---|
| Session, headers, bootstrap | `app/bootstrap.php` |
| PDO | `app/config/database.php` |
| Cart | `app/services/CartService.php` |
| Order transaction | `app/services/OrderService.php` |
| Catalog/CRUD | `app/services/ProductService.php` |
| Validation | `app/includes/validation.php` |
| Auth | `app/includes/auth.php` |
| CSRF | `app/includes/csrf.php` |
| JS cart | `assets/js/app.js` |
| Schema | `database/schema.sql` |
| Brand CSS | `assets/css/app.css` |
| Discussion pack | `docs/discussion/` |

## Three sentences to say

1. “The server owns the cart, prices and order; JavaScript only renders what PHP
   returns.”
2. “Checkout revalidates the cart, locks the product rows, and writes the order
   and its items in one transaction.”
3. “Admin routes are protected by a password-hash session, and every write is
   POST-only with CSRF validation.”

## Security one-liners

- **SQL injection:** PDO prepared statements, no input concatenated into SQL.
- **XSS:** `e()` on output; `textContent` in the JS cart.
- **CSRF:** session token, form field + `X-CSRF-Token`, `hash_equals`, 419.
- **Passwords:** `password_hash` / `password_verify`; no plain text.
- **Session:** HttpOnly, SameSite=Lax, regenerate on login, destroy on logout.
- **Authz:** `require_admin()` on every admin page and endpoint.
- **Prices:** recalculated from MySQL inside the transaction; submitted totals
  ignored.
- **Deletion:** soft delete, so order history keeps valid references.
- **Errors:** logged server-side; safe messages to visitors.

## Numbers

- 38 PHP files; ~3,000 lines across PHP/JS/CSS/SQL.
- 4 tables: `users`, `products`, `orders`, `order_items`.
- Cart max: 10 per line.
- 3 acceptance-test layers: manual, scripted browser, SQL invariants.
- Rubric: HTML 15, CSS 20, JS 20, PHP/MySQL 25, usability 10, docs 10.

## Likely traps

| Trap | Correct answer |
|---|---|
| “Is the cart in JavaScript?” | No — PHP session; JS renders the response |
| “Does Bootstrap do everything?” | Bootstrap layout/components + Tailwind cards/utilities |
| “Why not just delete products?” | Orders reference them; soft delete preserves history |
| “Can the user change the price?” | No; server re-reads MySQL at checkout |
| “Do you have tests?” | Manual + scripted acceptance + SQL invariants; no PHPUnit yet |
| “Is it production ready?” | No; coursework scope with production-minded controls |
| “What is the biggest weakness?” | No automated regression suite; no login rate limiting |

## If the demo breaks

1. Breathe. Say what should happen.
2. Check MySQL / credentials.
3. `./scripts/reset-demo.sh --yes`.
4. Restart `php -S`.
5. If it still fails, use `docs/screenshots/` and the SQL rows.
