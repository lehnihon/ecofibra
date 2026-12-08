#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."

if [ ! -f .env ]; then cp .env.example .env; fi
set -a
# shellcheck disable=SC1091
. ./.env
set +a

WP_PORT="${WP_PORT:-8080}"
WP_URL="http://localhost:${WP_PORT}"

echo "==> Subindo containers (db + wordpress)"
docker compose up -d db wordpress

echo "==> Aguardando WordPress e banco de dados"
ok=0
for i in $(seq 1 80); do
  if docker compose run --rm -T wpcli db check >/dev/null 2>&1; then
    ok=1
    echo "    banco pronto (${i})"
    break
  fi
  sleep 3
done
if [ "$ok" -ne 1 ]; then
  echo "ERRO: banco não respondeu a tempo"; docker compose logs --tail=50 wordpress; exit 1
fi

echo "==> Instalando WordPress (se necessário)"
if ! docker compose run --rm -T wpcli core is-installed >/dev/null 2>&1; then
  docker compose run --rm -T wpcli core install \
    --url="${WP_URL}" \
    --title="Ecofibra" \
    --admin_user="${WP_ADMIN_USER:-admin}" \
    --admin_password="${WP_ADMIN_PASSWORD:-admin123}" \
    --admin_email="${WP_ADMIN_EMAIL:-admin@ecofibra.local}" \
    --skip-email
fi

echo "==> Ativando tema e plugin de idiomas"
docker compose run --rm -T wpcli theme activate ecofibra
if docker compose run --rm -T wpcli plugin is-installed polylang >/dev/null 2>&1; then
  docker compose run --rm -T wpcli plugin activate polylang
else
  docker compose run --rm -T wpcli plugin install polylang --activate
fi

echo "==> Permalinks"
docker compose run --rm -T wpcli rewrite structure '/%postname%/' --hard || true

echo "==> Seed de conteúdo"
docker compose run --rm -T wpcli eval-file /seed/seed.php

echo "==> Flush final"
docker compose run --rm -T wpcli rewrite flush --hard || true

echo "----------------------------------------------------------------"
echo "WordPress: ${WP_URL}"
echo "Admin:     ${WP_URL}/wp-admin"
echo "Usuário:   ${WP_ADMIN_USER:-admin} / ${WP_ADMIN_PASSWORD:-admin123}"
echo "----------------------------------------------------------------"
