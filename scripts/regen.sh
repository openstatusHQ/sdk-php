#!/usr/bin/env bash
set -euo pipefail

# BSR commit the vendored code was generated from. The archive is fetched by
# label, so this is the only marker cron can diff to detect schema movement.
readonly BUF_SCHEMA_COMMIT="7d7b7047611f"

URL="https://buf.build/gen/archive/openstatus/api/protocolbuffers/php/main.zip"

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

curl -fsSL "$URL" -o "$TMP/openstatus-buf.zip"
unzip -q "$TMP/openstatus-buf.zip" -d "$TMP"

rm -rf "$ROOT/src/Gen"
mkdir -p "$ROOT/src/Gen"
mv "$TMP/api_php/Openstatus" "$ROOT/src/Gen/Openstatus"
mv "$TMP/api_php/GPBMetadata" "$ROOT/src/Gen/GPBMetadata"

echo "${BUF_SCHEMA_COMMIT}" > "$ROOT/src/Gen/VERSION"

echo "Regenerated src/Gen from ${BUF_SCHEMA_COMMIT}"
