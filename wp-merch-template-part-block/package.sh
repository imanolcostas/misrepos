#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PLUGIN_DIR_NAME="wp-merch-template-part-block"
OUT_ZIP="${ROOT_DIR}/${PLUGIN_DIR_NAME}.zip"

rm -f "$OUT_ZIP"

(
  cd "$ROOT_DIR/.."
  zip -r "$OUT_ZIP" "$PLUGIN_DIR_NAME" \
    -x "${PLUGIN_DIR_NAME}/.git/*" \
       "${PLUGIN_DIR_NAME}/node_modules/*" \
       "${PLUGIN_DIR_NAME}/*.zip"
)

echo "ZIP generado: $OUT_ZIP"
