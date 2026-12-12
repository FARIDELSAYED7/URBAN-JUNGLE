# 04 — Likely questions and answers

Answers are written to be spoken. File references are there so you can open the
code if asked to prove a point.

## Product and scope

### 1. What is Urban Jungle in one sentence?
A responsive full-stack plant shop where visitors filter plants by light, care
difficulty and price, buy through a session cart and guest checkout, and
administrators manage the catalog and orders.

### 2. Who is it for?
Two users: a visitor/guest customer who wants a suitable plant without plant-care
knowledge, and a store administrator who needs safe catalog maintenance. The PRD
also defines an optional registered customer as P1.

### 3. What did you actually implement?
All P0: catalog, three combinable filters, product detail, session cart,
checkout, transactional order persistence, admin auth, product CRUD, responsive
UI, validation and documentation. I also added P1 search, an admin order list and
order status updates.

### 4. Why is there no payment?
The brief asks for checkout, not a payment provider. The PRD records this as
assumption A-01: create an order, take no money. Adding Stripe would add secrets,
webhooks and reconciliation without improving the coursework's core learning
outcomes.

### 5. Why these three filters?
They are the brief's requirements and they map to a real buying decision: “Will it
survive my light?”, “Can I keep it alive?”, “Can I afford it?”. They also combine
cleanly as SQL conditions.

### 6. What is out of scope?
Card payments, email delivery, courier APIs, customer accounts, image upload,
stock reservation, tax/shipping rules, coupons and multi-vendor support. These are
listed in the PRD as out of scope or P1/P2.

### 7. How did you decide what to leave out?
I finished and tested the P0 flow first, then added P1 only where it strengthened
the demonstration: search reuses the catalog query; order management reuses the
existing order table. Image upload and accounts would each add a new subsystem
and security surface, so they remained future work.

## Architecture

### 8. Walk me through a request.
`index.php`/`shop.php` include `app/bootstrap.php`, which loads config, starts the
session, sets security headers and loads helpers/services. The page normalises
input, calls a service, renders the shared header, view and footer. Cart actions
are separate JSON endpoints; checkout calls `OrderService` inside a transaction.
More detail is in `03-architecture-and-code-tour.md`.

### 9. Why do you have service classes in a small project?
To keep pages thin and rules in one place. `CartService` owns quantity rules and
totals, `OrderService` owns the transaction, `ProductService` owns catalog and CRUD
queries. Without them the same SQL and rules would be duplicated across pages and
API endpoints.

### 10. Why no framework?
The brief specifies plain PHP/MySQL and front-end libraries. A framework would
hide the session, SQL and transaction behaviour I need to demonstrate. The
service/includes split gives some structure without the overhead.

### 11. Why is the cart in the session instead of the database?
It is an explicit course requirement. It also avoids an abandoned-cart table and
keeps the demo simple. The trade-off is that it is tied to one browser session and
does not follow a customer across devices.

### 12. Why a separate `order_items` table?
One order has many products and quantities. A normalized line table preserves
each product, quantity and purchase-time price. A single JSON column or a text
field would be harder to query, validate and report on.

### 13. Why snapshot the product name and price?
If an admin renames a plant or changes its price, historical orders must not
change. `order_items` stores `product_name_snapshot`, `unit_price` and
`line_total` at purchase time.

### 14. Why soft delete instead of `DELETE FROM products`?
Orders reference products. Hard deletion would break history or require cascading
deletes. `is_active = 0` hides the plant from the storefront and new carts while
keeping old orders valid. Reactivation is possible from the admin list.

### 15. Why `DECIMAL` and integer cents?
`FLOAT` cannot represent 0.10 exactly. Prices are `DECIMAL(10,2)` in MySQL; PHP
converts to integer cents for line/subtotal arithmetic and formats only for
display. The browser never supplies an authoritative total.

### 16. Where would this architecture break at scale?
At tens of thousands of products I would add pagination, indexed/full-text
search, cached catalog queries and possibly a database-backed cart. The current
`LIKE '%term%'` search and unpaginated grid are fine for a 10-item coursework
catalog but not for a large store.

## Front end

### 17. How did you divide work between Bootstrap and Tailwind?
Bootstrap owns the grid, navbar, offcanvas, forms, buttons and tables. Tailwind
utilities handle product-card layout, spacing, type scale and badges. Shared brand
tokens and component refinements live in `assets/css/app.css`.

### 18. Did the two frameworks conflict?
Yes. Tailwind's `.collapse` utility (`visibility: collapse`) hid the Bootstrap
navbar, and its `.container` utility would override Bootstrap's container widths.
I disabled Tailwind preflight and blocklisted those two utilities in
`tailwind.config.js`, then re-tested. This is a good example of why integration
testing after adding a second framework matters.

### 19. Do the filters require JavaScript?
No. They are a GET form; selecting values and submitting works with JavaScript
disabled. JavaScript adds automatic submission on change and price-range
guidance. The cart itself does require JavaScript because the brief asks for
dynamic updates, but the server remains authoritative.

### 20. How does JavaScript keep the cart in sync?
Every mutation calls a PHP endpoint that returns the full recalculated cart as
JSON. `renderCart()` rebuilds the badge, item list, subtotal and empty state from
that response. A sequence counter ignores out-of-order responses.

### 21. How does the offcanvas work?
It is a Bootstrap offcanvas instance opened by the header cart button. It is
rendered server-side on page load, then updated by JavaScript after each API
response, so it works immediately and stays current.

### 22. How did you make it responsive?
Bootstrap's grid plus custom breakpoints: the hero stacks, the filter panel
becomes full width, cards go 1 → 2 → 3 columns, and the header keeps the cart
visible while links collapse. I tested at 360, 768 and 1280 px and checked
`scrollWidth` for horizontal overflow.

### 23. What did you do for accessibility?
Semantic landmarks, a skip link, labelled inputs, fieldsets/legends for filter
groups, visible focus rings, `aria-live` for cart/feedback, keyboard-accessible
controls, alt text, and `prefers-reduced-motion` support. The offcanvas is
Bootstrap's, which handles focus trapping and Escape.

### 24. Why SVG product images?
They are small, sharp at any size, work offline, and avoid licensing issues. A
Node script regenerates them consistently. Real product photography would be a
drop-in replacement via `image_path`.

## Security

### 25. How do you prevent SQL injection?
Every user value goes through PDO prepared statements with bound parameters; I do
not concatenate input into SQL. The only dynamically built fragment is a list of
`?` placeholders whose count comes from the number of cart ids, not from input.
PDO emulation is disabled, so MySQL prepares natively.

### 26. How do you prevent XSS?
All server output goes through `e()` (`htmlspecialchars` with `ENT_QUOTES`). The
JavaScript cart renderer uses `textContent` for names, not HTML strings. There are
no user-authored HTML fields rendered raw.

### 27. How does CSRF protection work?
A random token is stored in the session. Forms include it as a hidden field; JSON
requests send it in `X-CSRF-Token`. The server compares with `hash_equals` and
returns HTTP 419 on failure. Checkout, admin writes and all cart mutations are
protected.

### 28. How are admin passwords stored?
With PHP `password_hash()` (bcrypt by default) at seed time and
`password_verify()` at login. The database never stores plain text. Login errors
are generic so they do not reveal whether an email exists.

### 29. How is the session secured?
HttpOnly and SameSite=Lax cookies, `Secure` when HTTPS is detected, session ID
regenerated after login, and the session destroyed on logout. The cart and admin
identity are server-side; the browser only holds the session ID.

### 30. How do you stop a visitor opening admin pages?
Every admin page calls `require_admin()`; every admin write also verifies the
session on the server. Unauthenticated browsers are redirected to login; JSON
callers would get 403. Hiding the link is not the control.

### 31. What if someone edits the total in developer tools?
Checkout never reads a submitted total. `OrderService` re-reads prices from MySQL
inside the transaction and recomputes line totals and the order total. I tested
this by posting `total=0.01`; the stored order was still 24.99.

### 32. Can a visitor view someone else's order confirmation?
No. `order-success.php` reads `last_order_id` from the visitor's own session and
does not accept an order id in the URL. There is no public order lookup at P0.

### 33. How do you stop path traversal or a bad image path?
Admin image paths must match
`^assets/images/products/[A-Za-z0-9._-]+$`; otherwise validation rejects them.
Display also falls back to a placeholder if the path is unsafe or missing. File
upload is not enabled at P0.

### 34. What about brute-force login attempts?
There is a small delay (`usleep(250000)`) and a generic error, but no proper rate
limiting or lockout. That is an honest limitation; production would add per-IP and
per-account throttling, logging and possibly MFA.

### 35. What happens on an unexpected error?
Exceptions are caught at the boundary, logged with `error_log`, and the visitor
sees a safe message. `APP_DEBUG` is off by default so SQL, file paths and stack
traces are not exposed. HTTP 419 is used for expired CSRF tokens.

## Data and reliability

### 36. Why a transaction at checkout?
An order and its line items must be all-or-nothing. `beginTransaction`, inserts
and `commit` are wrapped in `try/catch`; any `Throwable` triggers `rollBack()`.
This prevents an order with missing lines or partial totals.

### 37. What if two customers buy the last item at once?
The checkout selects the product rows `FOR UPDATE`, so the second transaction
waits for the first to commit. At P0 there is no stock count, so this mainly
protects price/active-state consistency. Real stock would need a quantity column
and a decrement inside the same transaction.

### 38. How do you prevent a duplicate order from double-clicking?
The write uses POST/Redirect/GET and clears the cart only after a successful
commit. A refresh reloads the confirmation rather than resubmitting. A true
idempotency key would be the next step for unreliable networks.

### 39. What if a product is deactivated while it is in a cart?
`CartService::summary()` re-checks `is_active`, removes unavailable lines and
returns a notice. Checkout also revalidates inside the transaction and blocks with
a message if anything is unavailable.

### 40. What if the price changes while it is in the cart?
The cart summary and checkout always read the current database price, so the
customer sees the updated amount before submitting. The order uses the price read
inside the locking transaction.

### 41. What are the order status rules?
The schema allows `pending`, `confirmed`, `fulfilled`, `cancelled`. Admins can set
any of these from the order list; the PRD's suggested transitions are not enforced
by a state machine. Enforcing allowed transitions would be a small future
improvement.

### 42. What happens if the database is down?
The PDO factory catches the connection failure, logs it and returns a safe 500
message (“temporarily unavailable”). The app does not claim an order was placed.

### 43. What happens when the session expires?
The cart is empty, so checkout shows the empty-cart state and links back to the
shop. An expired CSRF token returns 419 with a refresh message. There is no
“merge my old cart” behaviour.

## Testing and course

### 44. How did you test it?
Manual acceptance scenarios AT-01…AT-12, plus scripted browser checks for filters,
cart mutations, checkout and admin login. I also ran security cases: missing
CSRF, session regeneration, tampered totals, inactive product add, XSS payload and
path traversal. Database invariants check order totals against line totals and
orphan rows. The checklist is in `docs/test-cases.md`.

### 45. Where is the evidence?
`docs/screenshots/` contains desktop and mobile captures of the home page,
filtered catalog, cart, checkout, confirmation, admin products and admin orders.
`docs/test-cases.md` maps each acceptance ID to a pass condition.

### 46. Do you have automated tests?
Not a PHPUnit suite. I used scripted headless-browser acceptance runs and SQL
invariant queries during development. A proper next step is PHPUnit for services
and validation, plus a repeatable browser test for the critical path.

### 47. Which rubric area is strongest?
Back-end functionality: prepared statements, session cart, server-authoritative
totals and the checkout transaction. The weakest would be the absence of
automated tests and the simplicity of admin authorization (one role, no audit
log).

### 48. What would you do with another week?
Add image uploads with MIME/size validation, customer accounts and order history,
email confirmations, login rate limiting, order-status transition rules, and a
PHPUnit/integration test suite. I would also add pagination before growing the
catalog.

### 49. What did you learn?
How quickly front-end and back-end assumptions diverge: the UI must never own
prices, and two CSS frameworks need deliberate isolation. I also learned to test
the unhappy paths — expired CSRF, inactive products, reversed ranges, duplicate
submits — because those are where the design either holds or falls apart.

### 50. Why should this be considered maintainable?
Consistent folder structure, one responsibility per service, shared helpers,
configuration via environment variables, commented security-sensitive sections,
reproducible schema/seed scripts, and documentation that lets someone else run
and test it. The trade-off is a small amount of extra structure for a small app.
