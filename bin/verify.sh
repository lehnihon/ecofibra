#!/usr/bin/env bash
set -uo pipefail
cd "$(dirname "$0")/.."

if [ -f .env ]; then
  set -a
  # shellcheck disable=SC1091
  . ./.env
  set +a
fi
WP_URL="http://localhost:${WP_PORT:-8080}"

wpc() { docker compose run --rm -T wpcli "$@" 2>/dev/null; }

pass=0
fail=0
ok() { echo "  [ok]  $1"; pass=$((pass + 1)); }
no() { echo "  [!!]  $1"; fail=$((fail + 1)); }

echo "=============================================="
echo " Verificação — Ecofibra WordPress"
echo "=============================================="

if wpc core is-installed >/dev/null 2>&1; then ok "WordPress instalado"; else no "WordPress não instalado"; fi

THEME=$(wpc theme list --status=active --field=name | tail -1)
if [ "$THEME" = "ecofibra" ]; then ok "Tema 'ecofibra' ativo"; else no "Tema ativo: ${THEME:-nenhum}"; fi

LANGS=$(wpc eval 'echo count(PLL()->model->get_languages_list());' | tail -1)
if [ "$LANGS" = "3" ]; then ok "3 idiomas configurados (PT/EN/ES)"; else no "Idiomas: ${LANGS:-0}"; fi

FRONT=$(wpc option get page_on_front | tail -1)
if [ -n "$FRONT" ] && [ "$FRONT" -gt 0 ] 2>/dev/null; then ok "Página inicial definida (ID $FRONT)"; else no "Página inicial não definida"; fi

BLOCKCOUNT=$(wpc eval 'function eco_cb($b){$n=0;foreach($b as $x){if(!empty($x["blockName"]))$n++;if(!empty($x["innerBlocks"]))$n+=eco_cb($x["innerBlocks"]);}return $n;} echo eco_cb(parse_blocks(get_post(get_option("page_on_front"))->post_content));' | tail -1)
if [ "${BLOCKCOUNT:-0}" -gt 50 ] 2>/dev/null; then ok "Home editável — $BLOCKCOUNT blocos Gutenberg"; else no "Blocos na home: ${BLOCKCOUNT:-0}"; fi

FREEFORM=$(wpc eval '$c=get_post(get_option("page_on_front"))->post_content;$b=parse_blocks($c);$n=0;foreach($b as $x){if(empty($x["blockName"])&&trim($x["innerHTML"])!=="")$n++;}echo $n;' | tail -1)
if [ "${FREEFORM:-1}" = "0" ]; then ok "Sem 'blocão' HTML — conteúdo 100% em blocos"; else no "Blocos livres/monolíticos: $FREEFORM"; fi

POSTS=$(wpc post list --post_type=post --post_status=publish --format=count | tail -1)
if [ "${POSTS:-0}" -ge 9 ] 2>/dev/null; then ok "Posts publicados: $POSTS"; else no "Posts publicados: ${POSTS:-0}"; fi

MENUS=$(wpc eval '$o=get_option("polylang");echo isset($o["nav_menus"])?1:0;' | tail -1)
if [ "$MENUS" = "1" ]; then ok "Menus atribuídos por idioma"; else no "Menus por idioma ausentes"; fi

for u in / /en/ /es/ /noticias/ /en/news/ /es/noticias-es/; do
  code=$(curl -s -o /dev/null -w '%{http_code}' "${WP_URL}${u}")
  if [ "$code" = "200" ]; then ok "HTTP 200  ${u}"; else no "HTTP ${code}  ${u}"; fi
done

HOME_HTML=$(curl -s "${WP_URL}/")
EN_HTML=$(curl -s "${WP_URL}/en/")
ES_HTML=$(curl -s "${WP_URL}/es/")

if [[ "$EN_HTML" == *"FRP poles and crossarms"* ]]; then ok "Home EN traduzida"; else no "Home EN sem tradução"; fi
if [[ "$ES_HTML" == *"Postes y crucetas"* ]]; then ok "Home ES traduzida"; else no "Home ES sem tradução"; fi
if [[ "$HOME_HTML" == *'hreflang="en"'* ]]; then ok "Tags hreflang presentes"; else no "hreflang ausente"; fi

echo "----------------------------------------------"
echo " Resultado: ${pass} ok / ${fail} falha(s)"
echo "----------------------------------------------"
[ "$fail" -eq 0 ]
