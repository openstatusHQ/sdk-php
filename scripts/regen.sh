#!/usr/bin/env bash
set -euo pipefail

# Pinned Buf-generated PHP archive for buf.build/openstatus/api.
# To upgrade: change this line, run `composer regen`, commit the result.
readonly BUF_PHP_VERSION="v35.0-7d7b7047611f.1"

URL="https://buf.build/gen/archive/openstatus/api/protocolbuffers/php/${BUF_PHP_VERSION}.zip"

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

curl -fsSL "$URL" -o "$TMP/openstatus-buf.zip"
unzip -q "$TMP/openstatus-buf.zip" -d "$TMP"

rm -rf "$ROOT/src/Gen"
mkdir -p "$ROOT/src/Gen"
mv "$TMP/api_php/Openstatus" "$ROOT/src/Gen/Openstatus"
mv "$TMP/api_php/GPBMetadata" "$ROOT/src/Gen/GPBMetadata"

echo "${BUF_PHP_VERSION}" > "$ROOT/src/Gen/VERSION"

echo "Regenerated src/Gen from ${BUF_PHP_VERSION}"
