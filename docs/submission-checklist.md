# Submission checklist

Use this before packaging and again before the discussion.

## 1. Code and configuration

- [ ] Latest code runs from a clean checkout/folder.
- [ ] `php -l` passes on every PHP file.
- [ ] `node --check assets/js/app.js` passes.
- [ ] `assets/css/tailwind.css` is present (or `npm run css:build` was run).
- [ ] `assets/vendor/bootstrap/` is present.
- [ ] No real secrets or personal data committed.
- [ ] `.env` (if created) is excluded; config uses environment variables.
- [ ] `node_modules/` is excluded from the archive.
- [ ] Demo administrator password changed, or its disclosure is intentional.

## 2. Database

- [ ] `database/schema.sql` creates all four tables, keys, indexes and checks.
- [ ] `database/seed.php` runs on a fresh database and creates 10 products + admin.
- [ ] A full reset works:
      `./scripts/reset-demo.sh --yes`.
- [ ] `SELECT COUNT(*) FROM products;` → 10.
- [ ] No test orders or test products left in the final demo database
      (or they are clearly labelled).
- [ ] Order totals equal the sum of line totals (query in
      `docs/test-cases.md`).

## 3. Documentation

- [ ] `README.md` matches the current setup and features.
- [ ] `docs/setup.md` covers install, seed, run, XAMPP/MAMP, env vars, reset.
- [ ] `docs/test-cases.md` lists acceptance and security checks.
- [ ] `docs/Urban_Jungle_Plant_Shop_PRD.docx` included.
- [ ] `docs/screenshots/` contains desktop and mobile evidence.
- [ ] `docs/discussion/` pack is included and read.
- [ ] Admin credentials and change instructions are documented.

## 4. Functional sign-off

- [ ] Home, catalog, product detail load with no PHP warnings.
- [ ] 10 active plants; filters combine and clear.
- [ ] Add, change quantity, remove, refresh persistence.
- [ ] Empty cart blocks checkout.
- [ ] Invalid checkout shows field errors; valid checkout creates exactly one
      order and its items.
- [ ] Confirmation shows the reference; cart is cleared.
- [ ] Admin login, create, edit, deactivate, reactivate.
- [ ] Signed-out admin access is blocked.
- [ ] Order list loads and status updates persist.
- [ ] 360 / 768 / 1280 px layouts have no horizontal scroll.

## 5. Security sign-off

- [ ] Cart POST without CSRF → 419.
- [ ] Checkout without CSRF → 419, no order.
- [ ] Checkout with tampered `total` → stored total unchanged.
- [ ] Quantity 0 / 999 → rejected.
- [ ] Inactive product add → 422.
- [ ] `<script>` in a product name is escaped.
- [ ] `../../config/database.php` as an image path is rejected.
- [ ] Session ID changes after login.
- [ ] `/docs/`, `/app/`, `/database/`, `.git` and `.env` are not served
      (`router.php` / `.htaccess`).

## 6. Package

```bash
./scripts/package-submission.sh
```

Expected output: `dist/urban-jungle-submission.zip`.

- [ ] Archive opens and contains `index.php`, `admin/`, `api/`, `app/`,
      `assets/`, `database/`, `docs/`, `scripts/`, `router.php`, README.
- [ ] Archive excludes `.git/`, `node_modules/`, `dist/`, logs and `.env`.
- [ ] Unzip to a new folder, follow `docs/setup.md`, and run the app once more.
- [ ] Name the file with your student number/name if the course requires it, e.g.
      `urban-jungle-CET214-<student>.zip`.

## 7. Discussion readiness

- [ ] Read `docs/discussion/07-cheat-sheet.md`.
- [ ] Rehearse the 5-minute and 12-minute routes in
      `docs/discussion/02-demo-script.md`.
- [ ] Reset the database before the session.
- [ ] Have two browser windows ready (store and admin).
- [ ] Have a terminal ready for the DB query and CSRF check.
- [ ] Keep `docs/screenshots/` open as a fallback.
- [ ] Prepare one honest limitation and one next step to mention.

## Final reminder

The strongest demonstration is not a feature list. It is the story:
**browse → filter → cart → checkout → transaction → confirmation → admin**, with
the server owning every price and every permission.
