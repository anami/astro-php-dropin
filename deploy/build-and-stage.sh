#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
OUT="$ROOT/dist-deploy"

rm -rf "$OUT"
mkdir -p "$OUT"

npm --prefix "$ROOT/frontend" run build

cp -R "$ROOT/frontend/dist/." "$OUT/"
mkdir -p "$OUT/api"
cp -R "$ROOT/backend/api/." "$OUT/api/"

echo "Deploy folder ready at $OUT"