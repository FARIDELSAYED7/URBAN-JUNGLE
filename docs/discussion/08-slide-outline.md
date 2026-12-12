# 08 — Slide outline (optional)

If the discussion requires slides, use this 10-slide structure. Each slide should
carry three bullets or less; the detail stays in your voice.

## 1. Title

**Urban Jungle Plant Shop**  
CET214 Web Programming · Full-stack e-commerce coursework  
Your name / student number / date

Speaker note: “A complete browse-to-order flow built with PHP, MySQL, Bootstrap,
Tailwind and vanilla JavaScript.”

## 2. The problem

- Buying plants online rarely explains whether a plant suits your light or skill.
- Beginners need care information *before* they buy.
- Administrators need safe catalog maintenance, not direct SQL edits.

Speaker note: introduce the two users and the care-first idea.

## 3. Scope

- **P0:** catalog + 3 filters, product detail, session cart, guest checkout,
  transactional orders, admin auth + product CRUD.
- **P1 added:** search, order list, order status, reactivation.
- **Out:** payments, email, accounts, uploads, stock.

Speaker note: say what you deliberately did not build and why.

## 4. Architecture

```
Browser (HTML/CSS/JS)
   │ fetch / form POST
   ▼
PHP pages + JSON API  ──  services (Product/Cart/Order)
   │                         │
   └──────── PDO ────────────┘
              │
           MySQL (4 tables)
```

- Thin pages + services + shared includes.
- Session cart and admin identity on the server.
- Bootstrap = layout/components; Tailwind = cards/utilities.

## 5. Data model

```
users 1 ──< orders 1 ──< order_items >── 1 products
```

- Snapshot name/price in `order_items`.
- FKs + checks + indexes.
- Soft delete keeps history valid.

Speaker note: emphasise why order lines exist and why products are not deleted.

## 6. Cart flow

- `POST /api/cart-add.php` → CSRF check → validate active product/quantity.
- PHP session stores `product_id => quantity`.
- `CartService::summary()` re-reads MySQL and recomputes totals.
- JSON returns the full cart; JS renders it.
- Badge, offcanvas, totals and empty state stay consistent.

Speaker note: the browser never owns a price.

## 7. Checkout transaction

1. Validate CSRF + customer fields.
2. Reconcile cart with current product state.
3. `BEGIN` → `SELECT … FOR UPDATE`.
4. Insert `orders` + one `order_items` per line.
5. `COMMIT` → clear cart → redirect → confirmation.

If anything fails: `ROLLBACK`, safe error, cart preserved.

Speaker note: this is the strongest back-end moment — slow down here.

## 8. Security

- Prepared statements everywhere; PDO emulation off.
- `password_hash` / `password_verify`; session ID regenerated.
- CSRF token on checkout, admin writes, cart mutations (419 on failure).
- Escaped output + `textContent` in JS.
- `require_admin()` on every protected page/endpoint.
- Server-priced orders; inactive products blocked.
- Soft delete; path whitelist; safe error messages.

Speaker note: pick two controls and show them live rather than reading the list.

## 9. Responsive and tested

- Tested at 360 / 768 / 1280 px.
- Screenshots: home, filtered catalog, cart, checkout, confirmation, admin.
- Acceptance AT-01…AT-12 + security cases + SQL invariants.
- Found and fixed a real Bootstrap/Tailwind `.collapse` conflict.

Speaker note: mention the conflict as evidence of integration testing.

## 10. Limits and close

- No automated PHPUnit suite yet; no login rate limiting; no payment/email.
- Next: tests, throttling, uploads, accounts, stock, pagination.
- What I learned: one source of truth for prices; test unhappy paths.

Close: “The result is a small but complete e-commerce slice where the server owns
the cart, the prices and the permissions.”

## Five-slide version

1. Problem + users + scope
2. Architecture + data model
3. Demo flow (cart → checkout transaction)
4. Security + responsive evidence
5. Limits + lessons

## Visual style (if building the deck)

- Background `#F4F7F5`, headings `#17324D`, accents `#2F6B4F`.
- Serif display type for titles, sans for body.
- One screenshot per flow slide; no walls of text.
- Use the actual order reference and totals from your rehearsal.
