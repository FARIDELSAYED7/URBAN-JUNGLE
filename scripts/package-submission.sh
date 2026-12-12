#!/usr/bin/env bash
#
# Build a clean submission archive without .git, node_modules, dist or secrets.
#
# Usage:
#   ./scripts/package-submission.sh
#   ./scripts/package-submission.sh --name urban-jungle-CET214-12345678
#
# Output:
#   dist/<name>.zip
#   dist/<name>.zip.sha256

set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

NAME="urban-jungle-submission"
while [[ $# -gt 0 ]]; do
    case "$1" in
        --name)
            NAME="${2:-$NAME}"
            shift 2 || true
            ;;
        --name=*)
            NAME="${1#--name=}"
            shift
            ;;
        -h|--help)
            sed -n '2,15p' "$0" | sed 's/^# \{0,1\}//'
            exit 0
            ;;
        *)
            echo "Unknown option: $1" >&2
            exit 2
            ;;
    esac
done

if ! command -v zip >/dev/null 2>&1; then
    echo "zip is required but was not found." >&2
    exit 1
fi

mkdir -p dist
OUT="dist/${NAME}.zip"
rm -f "$OUT" "${OUT}.sha256"

echo "→ Packaging ${NAME}…"
zip -rq "$OUT" . \
    -x "node_modules/*" \
       ".git/*" \
       "dist/*" \
       "*.DS_Store" \
       "*/.DS_Store" \
       "*.log" \
       ".env" \
       "*/.env" \
       "*.zip" \
       "*.sha256"

# Fail loudly if a sensitive or heavy directory slipped in.
if unzip -l "$OUT" | grep -Eq '(^|/)(node_modules|\.git)/'; then
    echo "ERROR: archive contains node_modules or .git." >&2
    rm -f "$OUT"
    exit 1
fi

SIZE="$(du -h "$OUT" | awk '{print $1}')"
FILES="$(unzip -l "$OUT" | awk '/^[[:space:]]*[0-9]+[[:space:]]+[0-9-]+/ {n++} END {print n+0}')"

echo "→ Verifying archive…"
unzip -tq "$OUT" >/dev/null

if command -v shasum >/dev/null 2>&1; then
    shasum -a 256 "$OUT" > "${OUT}.sha256"
fi

echo
echo "Created: $OUT (${SIZE}, ${FILES} files)"
[[ -f "${OUT}.sha256" ]] && echo "Checksum: ${OUT}.sha256"
echo
echo "Next: unzip into a fresh folder, follow docs/setup.md, and run once more."
