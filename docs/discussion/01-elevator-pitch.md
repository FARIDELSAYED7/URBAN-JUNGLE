# 01 — Elevator pitch

## 30 seconds

> Urban Jungle is a responsive full-stack plant shop. Visitors compare houseplants
> by light requirement, care difficulty and price, then build a cart and check out
> as guests. PHP and MySQL own the cart, prices and orders; JavaScript keeps the
> cart interface instant. Administrators can manage the catalog and orders behind
> a protected login. It was built for CET214 using PHP, MySQL, Bootstrap, Tailwind
> and vanilla JavaScript.

## 90 seconds

> The problem is that buying a houseplant online is usually just a photo and a
> price. Beginners do not know whether a plant suits their light or how hard it is
> to keep alive. Urban Jungle makes care information part of the shopping
> experience: every card shows light and difficulty, and the catalog can be
> filtered by both, plus a price range.
>
> The flow is browse → filter → product detail → cart → checkout → confirmation.
> The cart lives in the PHP session, not in JavaScript, and every price is
> recalculated on the server from MySQL. Checkout validates the customer details,
> re-checks that the plants are still active, and writes the order and its line
> items inside one database transaction. If anything fails, it rolls back and the
> cart is not cleared.
>
> The admin area is protected by a password-hash login and a server-side role
> check on every route and endpoint. Products are deactivated rather than deleted,
> so historical orders keep valid references. Orders can be reviewed and their
> status changed.
>
> On the front end I used Bootstrap for layout, offcanvas and forms, Tailwind for
> the product-card utilities and custom brand styling, and plain JavaScript for
> the cart, filters and validation feedback. The result is a small but complete
> e-commerce slice that demonstrates the full stack rather than a mocked UI.

## Who it is for

| User | Need | What the app gives them |
|---|---|---|
| New plant owner | “Will this survive my room?” | Light + difficulty labels, plain-language care notes |
| Busy plant lover | “Find X under £Y” | Combined filters and a clear price range |
| Store administrator | “Keep the catalog accurate” | Protected CRUD, soft delete, order list |

## Scope in one line

**P0 delivered:** catalog, three filters, product detail, session cart, guest
checkout, transactional order persistence, admin auth, product CRUD, responsive
and accessible UI, documentation and test evidence.

**P1 delivered as well:** keyword search, admin order list, order status updates,
reactivation, flash/toast feedback.

**Deliberately excluded:** card payments, email delivery, courier integration,
customer accounts, image uploads, stock reservation, tax and shipping rules.
These are stated in the PRD as out of scope or optional.

## If asked “why this project?”

- It naturally exercises every rubric area: markup, responsive CSS, JavaScript,
  PHP/MySQL and documentation.
- The domain gives meaningful filters and a real reason for care metadata, not
  arbitrary form fields.
- The transaction boundary at checkout is a genuine back-end problem to explain.
- The scope is small enough to finish well and large enough to demonstrate a
  complete flow.
