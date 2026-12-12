# 02 — Demo script

## Pre-flight (15 minutes before)

1. Start MySQL.
2. Reset to a clean, seeded database:
   ```bash
   DB_USER=root DB_PASS=... ./scripts/reset-demo.sh --yes
   ```
   (or `mysql … < database/schema.sql && php database/seed.php`)
3. Start the app:
   ```bash
   DB_USER=root DB_PASS=... php -S 127.0.0.1:8000 router.php
   ```
4. Open two browser windows:
   - Window A: `http://127.0.0.1:8000/` (store)
   - Window B: `http://127.0.0.1:8000/admin/login.php` (admin)
5. Sign in to Window B once to confirm `admin@urbanjungle.test` /
   `JungleAdmin#2026` works, then sign out so you can demo the login.
6. Confirm `http://127.0.0.1:8000/shop.php` shows **10 plants**.
7. Have `docs/screenshots/` open as a fallback if the projector or database fails.
8. Close other tabs and notifications. Do not use real customer data.

> The current local session may be running on `http://127.0.0.1:8123` with a
> temporary MySQL socket. For the discussion, use whatever URL and credentials
> are written on your own run sheet.

## Segment 1 — Home (45 seconds)

Open `/`.

Say: “This is the storefront. The hero explains the value in one line, the
featured row comes from MySQL, and the cart is always visible — including on
mobile.”

Point out:
- Featured plants are the three newest active rows.
- Care information is part of the brand, not hidden in a tab.
- Resize to ~390 px or use device mode: navigation collapses, cart stays visible,
  no horizontal scrolling.

## Segment 2 — Catalog and filters (2 minutes)

Open `/shop.php`.

1. Point at the count: **10 plants available**.
2. Choose **Light requirement → Low**.
   - Expected: **2 plants** — Snake Plant and ZZ Plant.
   - URL now contains `?light=Low` (state is shareable/bookmarkable).
3. Add **Care difficulty → Easy**.
   - Still 2, because both low-light plants are easy.
4. Add **Price range 30–40**.
   - Expected: **1 plant** — Rubber Plant ($36.50).
   - This proves filters combine as an intersection.
5. Clear all (or click a filter chip's ×).
   - Expected: back to 10.
6. Optional: type `monstera` in Search → 1 result.
7. Optional: enter min 100 / max 10 → the server notices the reversed range,
   swaps it, and explains what happened instead of erroring.

Say: “Filtering is a normal GET form, so it works without JavaScript. The
JavaScript layer adds auto-submit and range guidance. Every query uses prepared
statements and only returns active products.”

## Segment 3 — Cart (2 minutes)

From the unfiltered catalog, click **Add to cart** on Aloe Vera ($16.00).

- Badge changes to 1, toast confirms, no page reload.
- Open the cart offcanvas.
- Click **+** → quantity 2, line total $32.00, subtotal $32.00.
- Type `1` in the quantity box or click **−** → totals recalculate.
- Click the item's **×** → empty-cart state, checkout hidden.
- Add a different plant, then refresh the page: the cart survives because it is in
  the PHP session, not local JavaScript state.

Say: “The badge and totals are rendered from the JSON summary returned by PHP.
JavaScript never calculates the authoritative price. The server rejects zero,
negative, non-integer or excessive quantities, and caps a line at 10.”

## Segment 4 — Checkout (2.5 minutes)

With one plant in the cart, open the cart and click **Continue to checkout**.

1. Submit the empty form.
   - Expected: inline field errors and a summary alert; the browser focuses the
     first invalid field. Nothing is written.
2. Enter valid sample data:
   - Name: `Ada Green`
   - Email: `ada@example.com`
   - Phone: `07700 900456`
   - Address: `9 Willow Court, Bath BA1 2CD`
3. Point out the order summary is server-priced (plant, quantity, unit price,
   subtotal, free delivery, total).
4. Click **Place order**.
   - Expected: redirect (POST → redirect → GET) to `/order-success.php`.
   - Reference such as `UJ-261212-195ADD`.
   - Cart badge is 0.
5. Open a terminal and show the rows:
   ```sql
   SELECT order_number, customer_name, total, status FROM orders;
   SELECT product_name_snapshot, unit_price, quantity, line_total FROM order_items;
   ```
   The line total and order total match. `unit_price` is the purchase-time price.

Say: “Checkout revalidates the cart, re-reads prices with `SELECT … FOR UPDATE`,
and inserts the order plus its items in a transaction. The cart is cleared only
after the commit. A refreshed confirmation page reads the order via the session,
not an arbitrary id, so visitors cannot browse other people's orders.”

## Segment 5 — Administration (2 minutes)

Open `/admin/products/index.php` while signed out.

- Expected: redirect to `/admin/login.php` with a friendly message. Hiding links
  is not the protection; the server checks the session.

Sign in with the seeded admin.

- Show the stats: 10 total, 10 active, 0 inactive.
- Edit **Snake Plant** → change price from 24.99 to 26.99 → save.
- Open the storefront and filter Low: the new price is visible.
- Deactivate Snake Plant.
  - Expected: hidden from the catalog and not orderable (direct API call returns
    422).
- Reactivate it from the table, or leave it inactive and reset later.
- Open **Orders**: the order from the demo is listed; change its status to
  `confirmed`.

Say: “Products are soft-deleted because order history references them. Every
admin write is POST-only and CSRF-protected.”

## Segment 6 — Security and architecture close (2 minutes)

Pick two of these, depending on time:

**CSRF rejection**
```bash
curl -i -X POST http://127.0.0.1:8000/api/cart-add.php \
  -H 'Content-Type: application/json' \
  -d '{"product_id":1,"quantity":1}'
```
Expected: HTTP 419 and a JSON message; the cart is unchanged.

**Price tampering**
Submit checkout with extra `total=0.01` or edit the visible total in dev tools.
Expected: the stored order total still equals the server-calculated total.

**Session regeneration**
Sign in, then inspect the session cookie before/after. The value changes.

**SQL injection / XSS (verbal)**
All queries use prepared statements; all output is escaped with `e()`. Product
image paths are whitelisted to `assets/images/products/*`.

Close with the one-paragraph summary in `README.md`.

## Recovery playbook

| Problem | Fix |
|---|---|
| “Store temporarily unavailable” | MySQL is down or credentials are wrong; start MySQL and check env vars |
| 500 / blank page | Run with `APP_DEBUG=1` locally; read the PHP log |
| Admin password unknown | `./scripts/reset-demo.sh --yes` recreates the seeded admin |
| Cart is polluted from rehearsal | Remove items, use a private window, or reset the DB/session |
| Deactivated the wrong plant | Reactivate from the admin table, or edit its Active checkbox |
| Projector/browser fails | Show `docs/screenshots/` and the DB rows in a terminal |
| Port already in use | Stop the old process or use `php -S 127.0.0.1:8001 router.php` |

## Demo rules

- Do not edit `.env`, config or SQL live unless the discussion asks for it.
- Do not use real names, emails or addresses.
- Narrate the **server-side** behaviour while clicking; that is what earns the
  back-end marks.
- If something fails, say what should happen, reset the demo, and move on. A
  clean recovery is better than silent debugging.
