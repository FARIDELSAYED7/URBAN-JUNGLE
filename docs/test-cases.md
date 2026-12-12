# Test cases and acceptance evidence

Run these checks against a freshly seeded database. Record the date, browser and observed result
in the evidence column (screenshots or notes) before submission.

## A. Functional acceptance

| ID | Scenario | Steps | Pass condition | Evidence |
|---|---|---|---|---|
| AT-01 | Open catalog | Visit `/shop.php` | 10 active plants shown with name, price, image, light and care | |
| AT-02 | Filter by light | Choose “Low” | Only Snake Plant and ZZ Plant remain; filter chip appears | |
| AT-03 | Combine filters | Low + Easy + min 20 + max 30 | Only ZZ Plant remains; clearing all resets to 10 | |
| AT-04 | Add to cart | Add Monstera, open cart | Badge = 1, line total = unit price, subtotal matches | |
| AT-05 | Update/remove | Increase qty to 2, remove item | Line total doubles, subtotal updates, item disappears | |
| AT-06 | Checkout validation | Submit empty form, then invalid email/phone | Field-level messages, valid values preserved | |
| AT-07 | Place valid order | Complete checkout | Confirmation with `UJ-…` reference; cart cleared; one order + matching order_items rows | |
| AT-08 | Manipulate browser total | Edit cart total in dev tools before submitting | Stored order total equals server-calculated subtotal | |
| AT-09 | Admin CRUD | Sign in, create plant, edit price, deactivate | Catalog reflects each change; inactive plant hidden | |
| AT-10 | Unauthorized admin access | Sign out, open `/admin/products/index.php` and POST to `create.php` | Redirect to sign-in; no data change | |
| AT-11 | Responsive check | Inspect at 360, 768, 1280 px | No horizontal scroll; cart, filters, checkout and admin usable | |
| AT-12 | Persistence | Reload catalog and confirmation, query MySQL | Products and orders remain; session cart survives reload | |

## B. Security checks

| Check | How | Expected |
|---|---|---|
| SQL injection | Submit `' OR 1=1 --` in search, slug and checkout fields | Treated as literal text; no error or data leak |
| XSS | Create a product named `<script>alert(1)</script>` | Escaped everywhere in storefront and admin |
| CSRF (cart) | `curl -X POST http://127.0.0.1:8000/api/cart-add.php -d 'product_id=1&quantity=1'` | HTTP 419 with JSON error |
| CSRF (checkout) | Remove `csrf_token` with dev tools and submit | HTTP 419 message; no order created |
| Cart tampering | POST a price/total field with checkout; POST quantity 0 or 999 | Price ignored; quantity rejected with a message |
| Inactive product | Deactivate a plant, then POST its id to `cart-add.php` | 422 “currently unavailable”; not added |
| Admin password storage | `SELECT password_hash FROM users;` | bcrypt hash, never plain text |
| Session fixation | Note session cookie, sign in, compare | Cookie value changes after login |
| Error handling | Stop MySQL, load a page | Safe message; no SQL, paths or stack traces |
| Direct endpoint access | `curl` admin product endpoints while signed out | Redirect/403; no data returned |

## C. Database invariants

```sql
-- Order totals equal the sum of their line totals
SELECT o.id, o.total, SUM(oi.line_total) AS lines_total
FROM orders o JOIN order_items oi ON oi.order_id = o.id
GROUP BY o.id HAVING o.total <> lines_total;
-- expected: 0 rows

-- Every order has at least one line
SELECT o.id FROM orders o
LEFT JOIN order_items oi ON oi.order_id = o.id
WHERE oi.id IS NULL;
-- expected: 0 rows

-- No duplicate references
SELECT order_number, COUNT(*) FROM orders GROUP BY order_number HAVING COUNT(*) > 1;
-- expected: 0 rows
```

## D. Responsive / accessibility pass

- Keyboard only: tab through header → filters → cards → cart → checkout → admin form.
- Offcanvas traps focus and closes with `Esc`.
- Visible focus ring on every interactive element.
- Images use meaningful alt text (or empty alt when decorative in the cart).
- Form errors are announced (`aria-live`, connected feedback text).
- No horizontal scrolling at 360 px.
- `prefers-reduced-motion` disables transforms/transitions.

## E. Captured evidence

Screenshots from a verified run are in `docs/screenshots/`:

| File | Shows |
|---|---|
| `mobile-home.png` | 390 px layout, always-visible cart control, stacked hero |
| `mobile-shop-filtered.png` | Combined light + care + price filter on a narrow screen |
| `desktop-cart.png` | Offcanvas with quantity stepper, line total and subtotal |
| `desktop-checkout.png` | Customer form and server-priced order summary |
| `desktop-order-success.png` | Order reference, line items, delivery details |
| `desktop-admin-products.png` | Stats + product table with edit/deactivate actions |
| `desktop-admin-orders.png` | Order list with status control |

## F. Definition of done

- [ ] All AT-01…AT-12 pass
- [ ] Complete browse → filter → cart → checkout → confirmation flow works against MySQL
- [ ] Admin CRUD protected server-side and CSRF-protected
- [ ] Cart recalculated server-side; manipulated totals ignored
- [ ] Bootstrap/Tailwind coexist without broken controls
- [ ] Responsive and accessible states implemented
- [ ] `schema.sql` and `seed.php` reproduce the environment from scratch
- [ ] README/docs updated; screenshots captured
