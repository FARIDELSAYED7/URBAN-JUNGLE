#!/usr/bin/env bash
#
# Reset the Urban Jungle demo database and reseed it.
#
# Usage:
#   ./scripts/reset-demo.sh          # asks for confirmation
#   ./scripts/reset-demo.sh --yes   # no prompt (use before a demo)
#
# Connection settings are read from the same environment variables as the app:
#   DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, DB_SOCKET
#
# WARNING: this drops and recreates the four application tables.

set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

ASSUME_YES=0
for arg in "$@"; do
    case "$arg" in
        -y|--yes) ASSUME_YES=1 ;;
        -h|--help)
            sed -n '2,18p' "$0" | sed 's/^# \{0,1\}//'
            exit 0
            ;;
        *)
            echo "Unknown option: $arg" >&2
            exit 2
            ;;
    esac
done

if [[ "$ASSUME_YES" -ne 1 ]]; then
    echo "This will DROP products, orders, order items and users in"
    echo "database '${DB_NAME:-urban_jungle}' and reseed the demo catalog."
    read -r -p "Continue? [y/N] " answer
    case "$answer" in
        y|Y|yes|YES) ;;
        *) echo "Cancelled."; exit 1 ;;
    esac
fi

MYSQL=(mysql --default-character-set=utf8mb4 -u "${DB_USER:-root}")
if [[ -n "${DB_PASS:-}" ]]; then
    MYSQL+=("-p${DB_PASS}")
fi
if [[ -n "${DB_SOCKET:-}" ]]; then
    MYSQL+=("--socket=${DB_SOCKET}")
else
    MYSQL+=("-h" "${DB_HOST:-127.0.0.1}" "-P" "${DB_PORT:-3306}")
fi

echo "→ Recreating schema…"
"${MYSQL[@]}" < database/schema.sql

echo "→ Seeding catalog and administrator…"
php database/seed.php

echo
echo "Demo database ready:"
"${MYSQL[@]}" -N -e "USE \`${DB_NAME:-urban_jungle}\`;
    SELECT CONCAT('  products: ', COUNT(*)) FROM products;
    SELECT CONCAT('  active:   ', COUNT(*)) FROM products WHERE is_active = 1;
    SELECT CONCAT('  orders:   ', COUNT(*)) FROM orders;
    SELECT CONCAT('  admins:   ', COUNT(*)) FROM users WHERE role = 'admin';"

echo
echo "Start the app with:"
echo "  php -S 127.0.0.1:8000 router.php"
