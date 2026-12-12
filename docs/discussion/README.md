# Project discussion pack — Urban Jungle

Everything needed to present, demonstrate and defend the project. Read
`07-cheat-sheet.md` last, just before the discussion.

> **Arabic one-file guide:** [`../PROJECT-GUIDE-AR.html`](../PROJECT-GUIDE-AR.html)
> — شرح عربي كامل للمشروع وكل ملف وعلاقاته، في صفحة واحدة قابلة للطباعة.

## Recommended 12-minute plan

| Time | Section | Open this |
|---|---|---|
| 0:00–1:00 | What it is and who it is for | `01-elevator-pitch.md` |
| 1:00–2:00 | Home page + responsive layout | store `/` |
| 2:00–4:00 | Catalog filters (single, combined, clear) | `/shop.php` |
| 4:00–6:00 | Cart: add, change quantity, remove, persists | open the offcanvas |
| 6:00–8:30 | Checkout validation → order → confirmation → MySQL row | `/checkout.php` |
| 8:30–10:30 | Admin sign-in, create/edit/deactivate, unauthorized block | `/admin/login.php` |
| 10:30–12:00 | Architecture + security highlights, questions | `03-…`, `04-…` |

If you only have **5 minutes**: home (20s) → combined filters (40s) → add to cart
and change quantity (60s) → checkout + DB row (120s) → admin deactivate (60s) →
one security sentence (20s).

## Files in this pack

| File | Use |
|---|---|
| `01-elevator-pitch.md` | 30-second and 90-second spoken introductions |
| `02-demo-script.md` | Exact click path, expected results, reset and recovery |
| `03-architecture-and-code-tour.md` | How the app works, file map, key code references |
| `04-viva-questions.md` | 50 likely questions with concise answers |
| `05-rubric-evidence.md` | CET214 rubric weights mapped to files and demo moments |
| `06-limitations-and-next-steps.md` | Honest gaps, trade-offs and future work |
| `07-cheat-sheet.md` | One-page printable revision sheet |
| `08-slide-outline.md` | Optional 10-slide presentation structure |

Supporting evidence: `../test-cases.md`, `../screenshots/`, `../setup.md`.

## Project facts to remember

- **Stack:** HTML5, CSS3, Bootstrap 5.3.3, Tailwind 3.4, vanilla JavaScript,
  PHP 8.1+ (tested on 8.6), MySQL 8+ (tested on 9.6), PDO.
- **Size:** 38 PHP files; about 3,000 lines across PHP, JS, CSS and SQL.
- **Catalog:** 10 seeded plants covering 3 light levels, 3 care levels and 3 price bands.
- **Database:** 4 tables — `users`, `products`, `orders`, `order_items`.
- **Money:** stored as `DECIMAL(10,2)`, computed in integer cents on the server.
- **Orders:** one row in `orders`, one row per line in `order_items`, written in a transaction.
- **Reference format:** `UJ-YYMMDD-XXXXXX` (e.g. `UJ-261212-195ADD`).
- **Cart:** PHP session, max 10 per line, server recalculates every total.
- **Auth:** one admin role, bcrypt hashes, session ID regenerated on login.
- **Demo URLs:** store `http://127.0.0.1:8123/`, admin `/admin/login.php`.
- **Demo admin:** `admin@urbanjungle.test` / `JungleAdmin#2026` (change before publishing).

## The one paragraph to memorise

> Urban Jungle is a full-stack plant shop built with PHP, MySQL, Bootstrap and
> Tailwind. Customers filter plants by light, care difficulty and price, add them
> to a session cart, and check out as guests. The server owns the cart and every
> price, writes the order and its line items in one transaction, and returns a
> human-readable reference. Administrators sign in to manage the catalog and
> orders. I focused on the full browse-to-order flow, server-side validation,
> prepared statements, CSRF protection and a responsive, accessible interface.
