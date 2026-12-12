# Urban Jungle Plant Shop

A responsive full-stack plant shop built for **CET214 – Web Programming (Fall 2026/2027)**.
Customers browse and filter plants by light, care difficulty and price, build a session cart,
and check out as a guest. Administrators sign in to manage the catalog (create, edit,
deactivate/reactivate) and review orders.

Built with **HTML, CSS, Bootstrap 5, Tailwind CSS, vanilla JavaScript, PHP 8 and MySQL**.
For the full specification see the original PRD in `docs/` or the summary below.

## Features (P0 baseline)

- **Catalog** — active products only, with product cards showing image, price, light and care.
- **Filters** — light requirement, care difficulty, inclusive min/max price, keyword search;
  filters combine, are reflected in the URL, and can be cleared individually or all at once.
- **Product detail** — large image, care attributes, quantity picker, related plants.
- **Session cart** — PHP-session source of truth, Bootstrap offcanvas, JavaScript add/update/remove
  with optimistic UI refresh from the server response. Quantities capped at 10.
- **Checkout** — guest checkout with client + server validation, CSRF-protected POST, final summary,
  transactional order + `order_items` insert, unique human-readable reference (`UJ-YYMMDD-XXXXXX`),
  cart cleared only after commit, post/redirect/get confirmation.
- **Admin** — password-hash sign-in, session regeneration, route protection, product CRUD
  (deactivation instead of destructive deletion), order list and status updates.
- **Responsive + accessible** — tested at 360 / 768 / 1280 px, keyboard-accessible controls,
  labels, focus states, empty/error/success states, reduced-motion support.

## Requirements

- PHP 8.1+ with `pdo_mysql`
- MySQL 8.0+ (or MariaDB 10.4+)
- Node.js only if you want to rebuild the Tailwind stylesheet (compiled CSS is committed)

## Quick start

```bash
# 1. Create the schema (drops and recreates the app tables)
mysql -u root -p < database/schema.sql

# 2. Seed the catalog + default administrator
php database/seed.php

# 3. Serve the project root (router blocks source/docs downloads)
php -S 127.0.0.1:8000 router.php
```

Open <http://127.0.0.1:8000/>.

Configure the database with environment variables when the defaults do not fit:

```bash
DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=urban_jungle DB_USER=root DB_PASS=secret \
  php -S 127.0.0.1:8000
```

`DB_SOCKET` can be set instead of host/port. See `docs/setup.md` for XAMPP/MAMP notes,
custom admin credentials, currency and base-URL configuration.

**Seeded admin:** `admin@urbanjungle.test` / `JungleAdmin#2026` — change it before sharing
(create your own with `ADMIN_EMAIL=... ADMIN_PASSWORD=... php database/seed.php` on an empty database,
or update the hash in MySQL).

## Project structure

```
.
├── router.php                 Dev-server router (blocks source/docs URLs)
├── .htaccess                  Apache hardening for app/, database/, docs/
├── index.php                  Home
├── shop.php                   Catalog + filters
├── product.php                Product detail
├── checkout.php               Checkout form + order creation
├── order-success.php          Confirmation (session-scoped)
├── admin/
│   ├── login.php / logout.php
│   ├── products/              list, create, edit, (de)activate
│   └── orders/                order list + status update (P1)
├── api/                       JSON cart endpoints
├── app/
│   ├── bootstrap.php          Session, libraries, config
│   ├── config/                App + PDO configuration
│   ├── includes/              functions, auth, CSRF, validation,
│   │                          header/footer, cart panel, product card, admin views
│   └── services/              ProductService, CartService, OrderService
├── assets/
│   ├── css/app.css            Brand layer (Bootstrap + Tailwind compatible)
│   ├── css/tailwind.css       Compiled Tailwind (preflight disabled)
│   ├── js/app.js              Cart, filters, checkout UX
│   ├── images/products/       Locally generated SVG illustrations
│   └── vendor/bootstrap/      Bootstrap 5.3.3 (local, offline-friendly)
├── database/
│   ├── schema.sql             Tables, keys, indexes, constraints
│   └── seed.php               Repeatable catalog + admin seed
├── docs/
│   ├── Urban_Jungle_Plant_Shop_PRD.docx   Original course brief / PRD
│   ├── setup.md               Install, configure, run, troubleshoot
│   ├── test-cases.md          Acceptance checklist with expected evidence
│   ├── submission-checklist.md
│   ├── discussion/            Pitch, demo script, code tour, viva Q&A, rubric
│   └── screenshots/           Verified desktop + mobile evidence
└── scripts/
    ├── generate-product-art.js
    ├── package-submission.sh
    └── reset-demo.sh
```

## Discussion and submission

- **Arabic one-file guide:** `docs/PROJECT-GUIDE-AR.html` — a self-contained,
  RTL explanation of the whole project, every file, and how the files connect.
- **Discussion pack:** `docs/discussion/README.md` — pitch, demo script,
  architecture tour, 50 likely questions, rubric evidence, limitations, cheat
  sheet and an optional slide outline.
- **Submission checklist:** `docs/submission-checklist.md`.
- **Reset the demo database:** `./scripts/reset-demo.sh --yes`.
- **Build a clean archive:** `./scripts/package-submission.sh` →
  `dist/urban-jungle-submission.zip`.

The archive excludes `.git`, `node_modules`, `dist`, logs and `.env`, and includes
the schema, seed, docs, screenshots and source.

## Security notes

- PDO prepared statements everywhere; no SQL string interpolation of user input.
- `password_hash` / `password_verify` for admin credentials.
- Session ID regenerated on login; HttpOnly, SameSite=Lax cookies; session destroyed on logout.
- CSRF tokens on checkout, admin writes and all cart mutations (form field or `X-CSRF-Token`).
- Server-side validation and price recalculation; browser-submitted totals are ignored.
- Output escaped with `e()`; image paths restricted to `assets/images/products/*`.
- Errors logged server-side; visitors see a safe message. Set `APP_DEBUG=1` only locally.

## Design system

| Token | Value | Use |
|---|---|---|
| Primary green | `#2F6B4F` | actions, links, active states |
| Deep navy | `#17324D` | headings, footer, admin header |
| Soft background | `#F4F7F5` | page sections, cards |
| Border neutral | `#D9E2DC` | inputs, dividers |
| Warm accent | `#C49A52` | small decorative accents |

Bootstrap owns the grid, navbar, offcanvas, forms and tables. Tailwind utilities style the
product cards and spacing details. Tailwind preflight is disabled so the two frameworks do not
fight over base form styles; `assets/css/app.css` holds the shared brand layer.

## Rebuilding assets

```bash
npm install
npm run css:build          # recompiles assets/css/tailwind.css
node scripts/generate-product-art.js
```

## Coursework disclaimer

This is a university demonstration store. No payment gateway, shipping integration, tax engine
or customer account system is included at P0. Orders are recorded with status `pending` and can be
managed from the admin area. Use fictional customer data when demonstrating.
