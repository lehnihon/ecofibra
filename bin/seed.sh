#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
echo "==> Rodando seed (páginas, posts, menus, mídia, traduções)"
docker compose run --rm -T wpcli eval-file /seed/seed.php
