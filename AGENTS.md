# AGENTS.md — Guia de evolução do projeto Ecofibra

Este arquivo orienta **agentes de IA e desenvolvedores** que forem evoluir este projeto. Leia antes de qualquer alteração.

---

## 1. Princípio de ouro: layout primeiro, WordPress depois

**Não implemente layout direto no WordPress.** O fluxo obrigatório é:

1. **Fase 1 — Ideia/Layout (estática)**
   - Criar/ajustar um protótipo **HTML + CSS + JS** em `design-reference/` (ou em uma subpasta datada, ex.: `design-reference/2026-xx-tema/`).
   - Usar **conteúdo real** (PT, com traduções quando possível), responsivo (desktop/mobile), seguindo o design system.
   - Gerar screenshots e obter **aprovação** (cliente/design).
2. **Fase 2 — WordPress**
   - Portar o layout aprovado para o tema `ecofibra` (blocos/patterns + CSS), preservando o visual.
   - Atualizar `seed/i18n.php` e `inc/blocks-content/*.html`.
   - Rodar o seed e **verificar paridade visual** (screenshots WP × `design-reference`).
3. **Fase 3 — Verificação**
   - `make verify` + screenshots + checagem multilíngue + editabilidade.
   - Só então commitar/publicar.

> Regra: **`design-reference/` é o contrato visual.** O WordPress tem que ficar equivalente a ele. Nunca “invente” seções no WP que não existam na ideia aprovada (a menos que aprovado antes no layout).

### Fase atual do projeto
- O **layout inicial** já está em `design-reference/` e foi implementado no WordPress.
- **Aguardando retorno do cliente** sobre esse layout.
- Depois: evoluir/construir o novo site com base no site atual: **https://ecofibracompositos.com.br/** (incluindo as 8 páginas de segmento em PT/EN/ES).

---

## 2. Stack e ambiente

- WordPress (PHP 8.2/Apache) + MariaDB 10.11 + WP-CLI via Docker.
- Porta **8080**. Site: `http://localhost:8080` · Admin: `/wp-admin`.
- **Docker Desktop precisa estar rodando** (senão o daemon falha).
- Credenciais dev padrão: `admin` / `admin123` (definidas em `.env`; nunca commitar `.env`).
- Idioma padrão: **PT na raiz**, **EN em `/en/`**, **ES em `/es/`**.

### Comandos essenciais
```bash
make setup     # bootstrap completo (up + install + tema + Polylang + seed)
make verify    # checagens automáticas de aceite
make seed      # re-executa o seed (CUIDADO: sobrescreve conteúdo seedado)
make logs      # logs
make wp ARGS="post list --post_type=page"
make down      # para (mantém volumes)
make reset     # down -v (apaga banco e core) — cuidado
```

---

## 3. Mapa do repositório

```text
docker-compose.yml              # db + wordpress + wpcli (volumes: db_data, wp_data)
.env.example                    # vars (copiar para .env; .env é ignorado no git)
docker/php/uploads.ini          # upload_max_filesize 64M
bin/setup.sh seed.sh verify.sh  # automação
design-reference/               # CONTRATO VISUAL (HTML/CSS/JS estático)
seed/
  seed.php                      # cria idiomas, mídia, páginas, posts, menus
  i18n.php                      # textos PT/EN/ES
  media/                        # imagens, catálogo PDF, logos
wordpress/wp-content/themes/ecofibra/
  front-page.php                # only the_content() da Home
  page.php home.php single.php archive.php 404.php index.php
  header.php footer.php
  functions.php                 # assets, fontes, shortcode vídeo, helpers, i18n helpers
  theme.json                    # tokens do editor
  inc/nav.php
  inc/blocks-content/           # markup Gutenberg com tokens (home/empresa/contato)
  template-parts/card-post.php
  assets/css/styles.css         # design system + camada WordPress
  assets/js/main.js             # header scroll, menu, vídeo, reveal
  assets/img/ video/
```

---

## 4. Arquitetura e decisões (não mude sem necessidade)

- **Tema clássico + Gutenberg** (não FSE, não Elementor). Motivo: header/footer controlados no código e páginas editáveis por blocos nativos.
- **Header/footer NÃO são editáveis no editor** (decisão do cliente). Menus e logo são editáveis em *Aparência*.
- **`front-page.php` só chama `the_content()`** — jamais coloque o layout fixo ali (quebraria a edição).
- **Sem Tailwind CDN.** O CSS é próprio, em `assets/css/styles.css`.
- **Fontes** carregadas via Google Fonts em `functions.php` (Archivo + IBM Plex). Produção: preferir self-host.
- **`remove_filter('the_content','wpautop')`** é intencional (blocos à mão). Não reative.
- **Vídeo do hero** é shortcode `[ecofibra_hero_video]` usando **asset do tema**, sempre mudo.
- **Polylang** é a solução de i18n (não reimplemente i18n).

### Polylang — opções críticas
```
default_lang = pt
force_lang   = 1     # /en/ /es/
hide_default = true  # PT na raiz
redirect_lang = true # front page em /en/ /es/ (sem slug)
browser = false
media_support = true
```
Se `redirect_lang` ficar `false`, `/en/` redireciona para `/en/home-en/` e a Home perde o layout correto. **Verifique isso** ao mexer em idiomas.

---

## 5. Design system e regras anti-“site de IA”

- Cores: `--eco #068042`, `--eco-dark #04562D`, `--eco-soft #E6F3EB`, `--gold #EFAC1D`, `--ink #0F172A`, `--line #E2E8F0`, `--mist #F8FAFC`.
- Tipografia: **Archivo** (display, 700/800, lh ~1.05, ls negativo), **IBM Plex Sans** (corpo), **IBM Plex Mono** (eyebrows/números).
- **Proibido:** gradientes (texto/fundo/botão), drop-shadows difusas/coloridas.
- **Permitido/preferido:** cores sólidas, bordas 1px, hairlines, `border-radius` 0–6px, muito espaço negativo, numeração editorial (01/02/03).
- Cor primária só em CTAs/focos; dourado < 5%.
- Seções com 96–128px de respiro (`.section`).
- Container 1240px (`.container`).
- Toda alteração visual deve ser validada por screenshot contra `design-reference/`.

---

## 6. Multilíngue (obrigatório em páginas e posts)

- Todo conteúdo novo deve ter **idioma definido** e, quando aplicável, **traduções ligadas** (PT/EN/ES).
- Menus: locais `primary`, `footer_nav`, `footer_legal`, **um menu por idioma**.
- Slugs: use slugs limpos por idioma (ex.: `empresa`, `company`, `empresa-es`; `noticias`, `news`, `noticias-es`).
- SEO: o Polylang gera `hreflang`; não remova.
- Ao criar páginas novas: criar em PT, criar traduções EN/ES, adicionar cada uma ao menu do idioma correspondente.
- Textos da interface do tema (não conteúdo de página): helper `ecofibra_t()` em `functions.php`.

---

## 7. Conteúdo inicial, seed e tokens

- Templates de bloco: `inc/blocks-content/{home,empresa,contato}.html`.
- Textos: `seed/i18n.php` (`pt`/`en`/`es`).
- Tokens: `{{T:chave}}`, `{{URL:midia}}`, `{{ID:midia}}`, `{{POST_URL:topico}}`, `{{BLOG_URL}}`, `{{CONTACT_URL}}`.
- Mídia de `seed/media` é importada de forma idempotente via meta `_eco_seed_key`.
- O seed cria posts (temas `postes`, `jec`, `cidades`), páginas, menus e define front page/posts page.

> **CRÍTICO:** o seed **atualiza** páginas/posts existentes (identificados por `_eco_seed_key`). Depois que o cliente editar no WP, **não rode `make seed`/`make setup`** nesse ambiente, ou as edições serão sobrescritas. Para evoluir o conteúdo inicial, altere os templates/`i18n.php` e rode o seed **só em desenvolvimento**.

### Como adicionar/editar uma seção da Home
1. (Fase 1) Ajuste o layout em `design-reference/` e aprove.
2. Edite `inc/blocks-content/home.html` mantendo classes/estrutura.
3. Adicione/ajuste textos em `seed/i18n.php` (3 idiomas).
4. Rode `make seed` em dev e verifique `make verify` + screenshots.
5. Se o ambiente já tem conteúdo do cliente, **não re-seed**: replique a mudança manualmente no WP ou crie um script de migração pontual.

### Como adicionar uma nova página (cliente)
- *Páginas → Adicionar nova* → idioma → publicar → adicionar ao menu do idioma.
- Header/footer são automáticos (tema). Conteúdo em blocos Gutenberg.

---

## 8. WordPress: armadilhas conhecidas (já tratadas)

1. **`.is-layout-flow` gap de 24px:** o WP injeta `margin-block-start:24px` em todo filho (exceto o primeiro) de grupos. Isso desalinhava o 1º item dos grids. O `styles.css` já tem um bloco “Fix: WordPress applies a 24px block gap…” — **não remova**. Ao criar novos grids, adicione os itens à lista de neutralização.
2. **`wpautop`:** removido; não reative (corromperia o HTML dos blocos).
3. **Vídeo:** precisa estar em `themes/ecofibra/assets/video/hero.mp4` (200/206). O poster em `assets/video/hero-poster.jpg`.
4. **URLs de idioma:** manter `redirect_lang=true`.
5. **Aviso de `.htaccess` no WP-CLI:** inofensivo; o `.htaccess` já tem as regras e as URLs funcionam.
6. **Uploads:** limite 64M via `docker/php/uploads.ini`.
7. **Cache de CSS/JS:** o tema versiona por `filemtime`, então mudanças são refletidas; se necessário, hard refresh.
8. **Mídia duplicada:** `seed/media` não deve receber as cópias de vídeo/poster (o vídeo canônico é do tema).

---

## 9. Verificação (obrigatória antes de concluir)

### Automática
```bash
make verify
```
Deve passar: WordPress instalado, tema ativo, 3 idiomas, front page, **Home editável (blocos)**, sem “blocão”, posts, menus, HTTP 200 nas 3 línguas, traduções e hreflang.

### Visual (paridade)
- Screenshots headless do WP (1440×900 e 390×844) e comparar com `design-reference/`.
- Conferir: hero, grids **alinhados a partir do 1º item**, imagens carregando, blog, rodapé, e o botão play/pause do vídeo (fundo transparente por padrão, claro no hover).

### Multilíngue
```bash
curl -s -o /dev/null -w "%{http_code}\n" http://localhost:8080/ http://localhost:8080/en/ http://localhost:8080/es/
```
- Verificar strings traduzidas em `/en/` e `/es/`.
- Verificar `hreflang` no HTML.
- Verificar menus por idioma e posts por idioma.

### Editabilidade
- Abrir a Home no Gutenberg e confirmar que os blocos são editáveis (não um `core/html` único).
- Não deve haver páginas com o layout “preso” no template.

---

## 10. Git, segredos e publicação

- Remoto: `git@github.com:lehnihon/ecofibra.git` (branch `main`).
- **Não commitar:** `.env`, `wp-content/uploads/`, `wp-content/plugins/`, temas padrão do WP (`twenty*`), mídias duplicadas pesadas (`seed/media/hero.mp4`, `design-reference/assets/video/hero-source.mp4`, `design-reference/assets/video/hero.mp4`, `design-reference/assets/docs/`).
- O `.gitignore` já cobre isso.
- Commits concisos; não commitar segredos.
- Só faça commit/push quando solicitado.

### Produção (quando for publicar)
- Alterar `WP_HOME`/`WP_SITEURL` para o domínio final e fazer `search-replace` no banco.
- Desligar `WP_DEBUG`/`WP_DEBUG_DISPLAY`, trocar senhas e credenciais.
- Considerar self-host das fontes e cache/CDN.
- Revisar `redirect_lang`, permalinks e `.htaccess` no servidor final.

---

## 11. Backlog / próximos passos

- [ ] Aguardar feedback do cliente sobre o layout inicial.
- [ ] Reconstruir/expandir o novo site com base em https://ecofibracompositos.com.br/.
- [ ] Criar as **8 páginas de segmento** (Distribuição, Transmissão, Iluminação pública/privada/rodovias, Telecom, Indústria, Aplicações especiais) em PT/EN/ES.
- [ ] Substituir placeholders (logos de clientes, cases reais com métricas, links de privacidade/ética/carreiras).
- [ ] Revisar textos e dados reais (certificações, telefone, e-mail, redes).
- [ ] Self-host das fontes e otimização de imagens/vídeo.
- [ ] Opcional: pular a abertura do vídeo (logo) no hero (`video.currentTime`) se o cliente preferir.

---

## 12. Definition of Done (novas tarefas)

Uma tarefa só está concluída quando:
- [ ] Layout aprovado em `design-reference/` (quando aplicável).
- [ ] Implementado no tema/blocos com classes do design system.
- [ ] Conteúdo nos 3 idiomas (PT/EN/ES) e traduções ligadas.
- [ ] Menus/itens ajustados por idioma, se necessário.
- [ ] `make verify` 100% ok.
- [ ] Paridade visual conferida por screenshot (desktop + mobile).
- [ ] Home/páginas continuam editáveis no Gutenberg.
- [ ] Nenhum segredo/arquivo indevido versionado.
- [ ] Commit/push somente quando solicitado.
