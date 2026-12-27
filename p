#!/bin/bash
set -euo pipefail

latest_entry=""
IFS= read -r -d '' latest_entry < <(
  find . -maxdepth 1 -type f -name '*.php' -printf '%T@ %f\0' | sort -z -nr
) || true

if [[ -z "$latest_entry" ]]; then
  echo "Error: no .php files found in current directory." >&2
  exit 1
fi

latest="${latest_entry#* }"
printf -v escaped '%q' "$latest"

echo "Testing: $latest"
exec oj t -d tests -c "php $escaped" "$@"
