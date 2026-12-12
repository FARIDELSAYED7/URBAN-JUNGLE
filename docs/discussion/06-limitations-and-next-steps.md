# 06 — Limitations, trade-offs and next steps

Being precise about what is *not* implemented is part of a good discussion. None
of these break the P0 flow; they are conscious scope decisions.

## Scope limitations

| Area | Current state | Why | Next step |
|---|---|---|---|
| Payments | No gateway; order recorded only | PRD assumption A-01 | Stripe/PayPal with webhooks and reconciliation |
| Email | Confirmation is on-screen only | No mail service in the brief | SMTP/transactional email + retry queue |
| Customer accounts | Guest checkout only; `users` supports roles | Avoid auth as a P0 blocker | Registration, login, order history, password reset |
| Image upload | Admin enters a whitelisted path | P1 in the PRD; avoids file-upload risk | Validated upload: MIME, size, random name, non-executable storage |
| Stock | No stock count or reservation | Not required by the brief | `stock` column + decrement inside checkout transaction |
| Shipping/tax/discounts | Free delivery, no tax, no coupons | Out of scope in the PRD | Rules table, calculator service, tests |
| Pagination | All active products on one page | 10-product catalog | LIMIT/OFFSET or cursor pagination |
| Multi-admin | One seeded admin, one role | Coursework | Roles/permissions, audit log, invitations |
| Currency | One symbol via `APP_CURRENCY` | Single-store demo | Currency/locale per order, stored minor units |
| Search | `LIKE '%term%'` on name/description | P1 bonus | FULLTEXT index or search service |

## Security limitations

| Topic | Current state | Risk / note |
|---|---|---|
| Login throttling | 250 ms delay + generic error | No lockout or per-IP/account rate limit; production needs throttling |
| Session timeout | No idle timeout | Sessions last until browser close/logout; add idle expiry for admin |
| CSP | No Content-Security-Policy | Inline styles/scripts would need nonces or extraction first |
| Secrets | Env vars; demo password documented | Change the seeded password before any real deployment |
| Uploads | Disabled | Avoids an entire class of risks at P0 |
| Audit trail | None | Admin changes are not attributed beyond the single account |
| Order lookup | Session-scoped only | Good for privacy; no customer self-service lookup |
| Idempotency | PRG + cart clear | A network retry could theoretically duplicate on an unreliable link; add an idempotency token |
| Status transitions | Any valid status can be set | PRD suggests a transition graph; enforce it for stricter workflow |
| HTTPS | Cookie `Secure` only when HTTPS detected | Deploy behind TLS; local HTTP is dev-only |

## Technical debt and trade-offs

1. **No automated test suite.** Acceptance was manual plus scripted browser runs.
   The highest-value addition is PHPUnit tests for `OrderService` and validation,
   then a browser test for the critical path.
2. **Front-end assets are committed.** Good for offline coursework, but a real
   deployment should fingerprint and cache them through a build pipeline.
3. **Services are static classes.** Simple and readable here; constructor
   injection would improve unit-testability.
4. **One session cart per browser.** Expected from the brief, but it limits
   cross-device continuity.
5. **No migrations.** `schema.sql` recreates tables; production needs versioned
   migrations and backups.
6. **Minimal logging.** Errors are logged, but there is no structured request or
   audit log.
7. **Search wildcard behaviour.** `%` and `_` in a search term are treated as SQL
   `LIKE` wildcards. This is not injection (the value is bound), but it can widen
   a search unexpectedly.
8. **Single currency/locale.** Fine for the demo; real stores need per-market
   pricing and formatting.

## If asked “is this production ready?”

No, and it is not presented as such. It is a complete coursework implementation
with production-minded controls: prepared statements, password hashing, CSRF,
server-authoritative pricing, transactions and safe error handling. Production
readiness would additionally require TLS, rate limiting, monitored logging,
backups, migrations, automated tests, payment integration, email and a privacy
review.

## Prioritised roadmap

**Next (highest value)**
1. PHPUnit tests for pricing, cart rules, validation and order rollback.
2. Admin login rate limiting and idle timeout.
3. Image upload with strict validation.
4. Customer accounts and order history.
5. Order confirmation email.

**Then**
6. Stock counts and reservation inside the checkout transaction.
7. Enforced status transitions and an audit log.
8. Pagination and indexed search.
9. CSP with nonces, plus an accessibility audit.
10. Deployment: TLS, backups, migrations, monitoring.

## Honest self-assessment

- **Strongest:** the server-authoritative cart and transactional order flow, and
  the willingness to test unhappy paths.
- **Weakest:** no automated regression suite; security is solid for coursework but
  not hardened for public production.
- **Biggest lesson:** front-end and back-end must agree on one source of truth;
  the moment the browser owns a price, the design is wrong.
