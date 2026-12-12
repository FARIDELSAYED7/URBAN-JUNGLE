# 05 — Rubric evidence map

Weights are from the CET214 brief. This maps them to concrete files, actions and
artefacts you can show. It is evidence, not a claim about marks.

## Summary

| Rubric area | Weight | Strongest evidence |
|---|---|---|
| HTML structure | 15% | Semantic landmarks, accessible forms, admin tables, valid nesting |
| CSS design and responsiveness | 20% | Bootstrap grid + Tailwind cards, brand tokens, 360/768/1280 screenshots |
| JavaScript interactivity | 20% | Live cart, offcanvas refresh, filters, validation, toasts |
| PHP/MySQL back end | 25% | Prepared statements, session cart, CRUD, transaction, snapshots |
| Usability and presentation | 10% | Care information, empty/error/success states, clear checkout |
| Documentation and code quality | 10% | README, setup, test cases, PRD, screenshots, structure |

## HTML structure — 15%

**Show:** the home page and checkout while pointing at landmarks; open the admin
product form.

Evidence:

- `header.php` uses `<header>`, `<nav>`, `<main id="main-content">`, `<footer>`;
  the skip link targets `main`.
- Product cards use `<article>`, `<h3>`, list content and real buttons/links.
- Filters use `<fieldset>` + `<legend>` for light and care groups.
- Checkout fields have explicit `<label for>`, `autocomplete`, `required`,
  `inputmode`, and connected feedback text.
- Admin data is a real `<table>` with `<thead>`, `<th scope="col">`, and captions
  via headings.
- One `<h1>` per page; heading order is logical.
- No layout tables, no div-only buttons.

**Phrase:** “The markup is semantic first: landmarks, labelled controls and
tables for tabular admin data. The offcanvas and toasts are Bootstrap components
but keep their ARIA attributes.”

## CSS design and responsiveness — 20%

**Show:** resize the home page and catalog; open mobile screenshots.

Evidence:

- Brand tokens in `:root` (`assets/css/app.css`): green `#2F6B4F`, navy `#17324D`,
  soft background `#F4F7F5`, border `#D9E2DC`, warm accent `#C49A52`.
- Bootstrap grid: `container`, `row`, `col-*`; responsive card columns
  `col-sm-6 col-xl-4`.
- Tailwind utilities on cards and spacing; compiled output committed.
- Navbar/offcanvas/form controls from Bootstrap with scoped custom styling.
- Breakpoints: hero stacks, filters full width, cart remains visible, footer
  columns collapse.
- Screenshots: `docs/screenshots/mobile-home.png`,
  `mobile-shop-filtered.png`, `desktop-cart.png`.
- Reduced-motion media query and visible focus styles.

**Phrase:** “I used Bootstrap for layout and components, Tailwind for card
utilities and the visual rhythm, and a small token layer for the brand. I tested
at 360, 768 and 1280 px and fixed a real conflict where Tailwind's collapse
utility hid the Bootstrap navbar.”

## JavaScript interactivity — 20%

**Show:** add to cart without reload, change quantity, remove, filter auto-submit.

Evidence (`assets/js/app.js`):

- `fetch` JSON calls with CSRF header and credential handling.
- Badge, offcanvas items, subtotal and empty state re-render from the server
  response (`renderCart`, line 164).
- Quantity steppers and number input validation, capped at 10.
- Removal and empty-cart transition; checkout button hidden when empty.
- Request sequencing prevents stale responses overwriting newer ones.
- Filter auto-submit, reversed-range guidance, clear behavior.
- Checkout client validation with field focus and error summary.
- Toasts with “View cart”, `aria-live` regions, disabled/busy states on add.

**Phrase:** “JavaScript improves the experience but does not own the truth. Every
response contains the server's recalculated cart, and the UI renders that.”

## PHP/MySQL back end — 25%

**Show:** checkout → DB rows; admin CRUD; a 419 CSRF response.

Evidence:

- PDO prepared statements in every service; no input concatenated into SQL.
- `CartService`: session storage, validation, reconciliation, server totals.
- `OrderService`: transaction, `FOR UPDATE`, order + items, rollback, unique
  reference, cart clear after commit.
- `ProductService`: catalog filters/search, admin list, create/update/soft delete.
- `auth.php`: bcrypt verification, session regeneration, route protection.
- `csrf.php`: session token, form + header, `hash_equals`, 419.
- `validation.php`: product and checkout rules, enum whitelists, price and path
  validation, filter normalization.
- Schema: 4 tables, PKs, FKs, unique keys, indexes, checks, snapshots.
- Admin order list and status update (P1).
- Seed script reproducible; schema drops/recreates cleanly.

**Phrase:** “The server is the source of truth. It recalculates prices from MySQL,
writes the order and items in one transaction, and only clears the cart after
commit.”

## Usability and presentation — 10%

**Show:** empty cart, no-results state, invalid checkout, order confirmation.

Evidence:

- Care level and light labels on every card; plain-language descriptions.
- Empty catalog explains what to do and offers reset.
- Empty cart explains the state and links to the shop.
- Validation errors are field-level plus a summary; values are preserved.
- Success includes a copyable reference and next-step guidance.
- Admin flashes confirm create/edit/deactivate.
- Destructive deactivation asks for confirmation; reactivation is available.
- Consistent currency, dates and status labels.
- Privacy note on checkout; no real payment implied.

**Phrase:** “I treated empty, error and success states as part of the product, not
as afterthoughts — they are where users actually get stuck.”

## Documentation and code quality — 10%

**Show:** README, setup, test cases, discussion pack, folder structure.

Evidence:

- `README.md`: features, requirements, quick start, structure, security, tokens.
- `docs/setup.md`: XAMPP/MAMP, env vars, admin reset, troubleshooting, reset.
- `docs/test-cases.md`: AT-01…AT-12, security matrix, SQL invariants, definition
  of done.
- `docs/screenshots/`: verified desktop/mobile evidence.
- Original PRD retained in `docs/`.
- Services separated from views; shared includes; comments around security and
  transaction boundaries.
- Reproducible schema/seed; generated art script; packaging/reset scripts.
- Naming is consistent (`cart-add.php`, `validate_*`, `ProductService`).

**Phrase:** “A new person can install, seed, run and test it from the docs without
reading every file.”

## Mapping to the demo

| Demo moment | Rubric areas |
|---|---|
| Home and responsive resize | HTML, CSS, usability |
| Filter combination and clear | HTML forms, CSS, JavaScript, PHP/MySQL |
| Add/update/remove cart | JavaScript, PHP session, usability |
| Invalid then valid checkout | HTML forms, JavaScript, PHP validation, MySQL transaction |
| Confirmation + DB query | PHP/MySQL, usability, documentation (evidence) |
| Admin login + CRUD | HTML tables/forms, PHP auth/SQL, usability |
| CSRF and tampering checks | PHP/MySQL security, documentation |

## What to say if asked “where is the 25% back end?”

Open `OrderService.php` and narrate the transaction, then open the `orders` and
`order_items` tables. That single flow demonstrates PDO, validation, session,
pricing, transactions, foreign keys, snapshots and PRG.
