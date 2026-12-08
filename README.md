# Ecofibra — Site institucional multilíngue (WordPress + Docker)

Site institucional da **Ecofibra Indústria e Comércio de Compósitos** (PRFV / fibra de vidro), construído sobre **WordPress** com **tema próprio editável via Gutenberg**, ambiente **Docker** reproduzível e conteúdo **multilíngue (PT / EN / ES)**.

- **Site local:** http://localhost:8080
- **Admin:** http://localhost:8080/wp-admin
- **Idiomas:** PT em `/` · EN em `/en/` · ES em `/es/`
- **Referência visual (a “ideia” aprovada):** `design-reference/index.html`
- **Site atual (referência para a próxima fase):** https://ecofibracompositos.com.br/
- **Repositório:** git@github.com:lehnihon/ecofibra.git

---

## Status atual

- Ambiente **WordPress + MariaDB** completo via Docker, com tema `ecofibra`, Polylang e seed de conteúdo.
- Home, Empresa, Contato e Política de Privacidade em **PT/EN/ES**.
- **9 posts publicados** (3 temas × 3 idiomas), com categoria, imagem destacada e traduções ligadas.
- Home **100% em blocos Gutenberg** (editável), com paridade visual verificada contra `design-reference/`.
- **Próxima fase:** aguardar o retorno do cliente sobre o layout inicial e, em seguida, evoluir/construir o novo site com base no site atual (https://ecofibracompositos.com.br/), incluindo as 8 páginas de segmento em 3 idiomas.

---

## Stack

| Camada | Tecnologia |
|---|---|
| CMS | WordPress (PHP 8.2 / Apache) |
| Banco | MariaDB 10.11 |
| CLI | WP-CLI (`wordpress:cli`) |
| Tema | Tema clássico próprio `ecofibra` + blocos Gutenberg |
| Idiomas | Polylang (PT padrão, EN, ES) |
| Ambiente | Docker Compose (porta `8080`) |
| Front | CSS próprio (sem Tailwind CDN) + JS leve |

---

## Requisitos

- **Docker Desktop em execução** (o daemon precisa estar ativo).
- (Opcional) Chrome/Chromium para verificação visual por screenshot.
- (Opcional) Node 20+ para scripts auxiliares de captura/diff.
- Acesso SSH ao GitHub para `git push` (o remoto é `git@github.com:...`).

---

## Como rodar

```bash
cp .env.example .env     # se ainda não existir
make setup               # sobe db+wordpress, instala, ativa tema/Polylang e roda o seed
make verify              # checagens automáticas de aceite
```

Acesse **http://localhost:8080**. Credenciais padrão (definidas em `.env`, **altere em produção**):

- Usuário: `admin`
- Senha: `admin123`

### Comandos

| Comando | O que faz |
|---|---|
| `make setup` | Sobe os containers, instala o WordPress se necessário, ativa tema, instala/ativa Polylang, define permalinks e roda o seed. |
| `make verify` | Roda as checagens automáticas (tema, idiomas, front page, blocos, posts, menus, HTTP, hreflang). |
| `make seed` | Re-executa o seed (**idempotente**, mas **sobrescreve o conteúdo das páginas/posts seedados**). |
| `make logs` | Logs dos containers. |
| `make down` | Para os containers (mantém volumes). |
| `make reset` | `docker compose down -v` — **apaga banco e core do WP** (use com cuidado). |
| `make ps` | Status dos containers. |
| `make wp ARGS="..."` | Executa WP-CLI (ex.: `make wp ARGS="post list --post_type=page"`). |
| `make shell` | Shell no container WP-CLI. |

> **Atenção:** depois que o cliente começar a editar conteúdo pelo WordPress, **não rode `make seed` nem `make setup`** no ambiente com conteúdo real — o seed atualiza as páginas existentes e pode sobrescrever as edições. Use o seed apenas em desenvolvimento.

---

## Estrutura do repositório

```text
.
├── docker-compose.yml          # db + wordpress + wpcli
├── .env.example                # variáveis (copiar para .env)
├── Makefile                    # atalhos (setup, seed, verify, ...)
├── docker/php/uploads.ini      # limites de upload (64M)
├── bin/
│   ├── setup.sh                # bootstrap completo
│   ├── seed.sh                 # executa o seed
│   └── verify.sh               # checagens automáticas
├── design-reference/           # LAYOUT/IDEIA aprovada (HTML/CSS/JS estático)
├── seed/
│   ├── seed.php                # cria idiomas, mídia, páginas, posts, menus
│   ├── i18n.php                # textos traduzidos (PT/EN/ES)
│   └── media/                  # imagens, catálogo PDF, logos
└── wordpress/wp-content/themes/ecofibra/
    ├── style.css               # cabeçalho do tema
    ├── theme.json              # tokens de editor (cores, tipografia, layout)
    ├── functions.php           # assets, fontes, shortcode do vídeo, helpers, Polylang
    ├── header.php / footer.php # header transparente→sólido, menus, switcher
    ├── front-page.php          # renderiza o conteúdo editável da Home
    ├── page.php / home.php / single.php / archive.php / 404.php / index.php
    ├── inc/
    │   ├── nav.php             # classes dos menus
    │   └── blocks-content/     # markup Gutenberg com tokens (home/empresa/contato)
    ├── template-parts/card-post.php
    └── assets/
        ├── css/styles.css      # design system + camada WordPress
        ├── js/main.js          # header, menu, vídeo, reveal
        ├── img/                # logos
        └── video/              # hero.mp4 + poster
```

---

## Como funciona o tema

- **Tema clássico** (não é FSE): a Home é uma **página editável**; `front-page.php` apenas executa `the_content()`.
- **Header/footer** são gerenciados pelo tema (não editáveis no editor, conforme definido); **menus e logo** são editáveis em *Aparência*.
- **Header dinâmico:** transparente sobre o hero e sólido após o scroll — **somente na Home** (`data-overlay` + JS). Em páginas internas, já começa sólido.
- **Vídeo do hero:** shortcode `[ecofibra_hero_video]` que usa o arquivo **do tema** (`assets/video/hero.mp4`), sempre **mudo** (`autoplay muted loop playsinline`). Em telas pequenas / `prefers-reduced-motion` / `save-data`, mostra o poster.
- **Fontes:** Archivo + IBM Plex Sans/Mono carregadas via Google Fonts em `functions.php` (recomenda-se self-host em produção).
- **`wpautop` desativado** para não corromper o HTML dos blocos.
- **Menus:** locais registrados `primary`, `footer_nav`, `footer_legal` (um conjunto por idioma).

### Editar conteúdo (cliente)

- **Home:** *Páginas → Início → Editar* (blocos Gutenberg: Grupos, Colunas, Imagens, Títulos, Parágrafos, Botões, Shortcode do vídeo).
- **Empresa / Contato / Política de Privacidade:** *Páginas → [página] → Editar*.
- **Blog:** *Posts* (listagem em *Páginas → Notícias*).
- **Menus:** *Aparência → Menus* (selecione o idioma no seletor do Polylang).
- **Adicionar nova página:** *Páginas → Adicionar nova* → escolha o idioma → publique → adicione ao menu do idioma.

---

## Multilíngue (Polylang)

Configuração aplicada (crítica para URLs limpas):

- `default_lang = pt`
- `force_lang = 1` (idioma em diretório: `/en/`, `/es/`)
- `hide_default = true` (PT na raiz)
- **`redirect_lang = true`** (front page em `/en/` e `/es/`, e **não** `/en/home-en/`)
- `browser = false`, `media_support = true`

Páginas e posts têm idioma e traduções ligadas; menus são atribuídos por idioma; `hreflang` é gerado pelo Polylang.

---

## Seed, tokens e traduções

O conteúdo inicial é gerado por `seed/seed.php`, que:

1. Cria os idiomas no Polylang e aplica as opções.
2. Importa mídia de `seed/media` de forma **idempotente** (marcador `_eco_seed_key`).
3. Cria categorias por idioma.
4. Cria **9 posts** (temas: `postes`, `jec`, `cidades`) com traduções ligadas e imagem destacada.
5. Cria páginas (Início, Empresa, Contato, Notícias, Privacidade) em 3 idiomas.
6. Define front page e página de posts.
7. Cria menus por idioma e atribui aos locais.
8. Ajusta permalinks e limpa cache do Polylang.

Os textos das páginas iniciais ficam em `wordpress/wp-content/themes/ecofibra/inc/blocks-content/*.html` com tokens:

| Token | Uso |
|---|---|
| `{{T:chave}}` | texto traduzido (`seed/i18n.php`) |
| `{{URL:midia}}` / `{{ID:midia}}` | URL/ID do anexo importado |
| `{{POST_URL:topico}}` | permalink do post no idioma |
| `{{BLOG_URL}}` | permalink da página de posts no idioma |
| `{{CONTACT_URL}}` | permalink da página de contato no idioma |

---

## Design system (resumo)

- **Cores:** verde `#068042`, verde escuro `#04562D`, verde claro `#E6F3EB`, dourado `#EFAC1D`, tinta `#0F172A`, linha `#E2E8F0`, névoa `#F8FAFC`, branco.
- **Tipografia:** `Archivo` (títulos, peso 700/800, line-height ~1.05, letter-spacing negativo), `IBM Plex Sans` (corpo), `IBM Plex Mono` (eyebrows, números, micro-labels).
- **Regras anti-“site de IA”:** sem gradientes, sem sombras difusas, raio 0–6px, divisórias de 1px, uso parcimonioso da cor primária (CTAs/focos), muito espaço negativo, numeração editorial.
- **Layout:** container `1240px`, seções 96–128px, grids com hairlines.

A fonte de verdade visual é `design-reference/index.html` + `design-reference/assets/css/styles.css`. O tema deve reproduzir esse resultado.

---

## Verificação

```bash
make verify
```

Checa, entre outros:

- WordPress instalado e tema `ecofibra` ativo
- 3 idiomas (PT/EN/ES)
- Front page definida
- **Home editável** (contagem de blocos) e **sem “blocão” HTML**
- Posts publicados
- Menus por idioma
- HTTP 200 em `/`, `/en/`, `/es/`, `/noticias/`, `/en/news/`, `/es/noticias-es/`
- Home EN/ES traduzidas e `hreflang` presente

**Paridade visual** é verificada por screenshots (desktop 1440 e mobile 390) comparando a Home do WordPress com `design-reference/`.

---

## Manutenção / Troubleshooting

- **Vídeo não aparece:** confirme que `wordpress/wp-content/themes/ecofibra/assets/video/hero.mp4` existe e responde 200/206. O shortcode usa o **arquivo do tema**, não a biblioteca de mídia.
- **`/en/` redireciona para `/en/home-en/`:** a opção `redirect_lang` do Polylang precisa estar **true** (ver seção Multilíngue).
- **Primeiro item de grids desalinhado:** o WordPress injeta `margin-block-start: 24px` em todo filho (exceto o primeiro) de containers `.is-layout-flow`. O `styles.css` já neutraliza isso nos grids; **não remova** esse bloco de regras.
- **Aviso de `.htaccess` ao rodar WP-CLI:** inofensivo; o arquivo já contém as regras de rewrite e os permalinks funcionam.
- **Uploads grandes:** `docker/php/uploads.ini` eleva para 64 MB (vídeo, PDF).
- **Segredos:** `.env` não é versionado. Em produção, altere `WP_ADMIN_PASSWORD`, senhas do banco e `WP_DEBUG`.
- **`make reset`** apaga banco e core; o bind `wordpress/wp-content` (tema/mídia) permanece. Rode `make setup` depois.

---

## Próximos passos

1. **Aguardar o retorno do cliente** sobre o layout inicial (`design-reference/`).
2. **Construir/evoluir o site** com base no site atual (https://ecofibracompositos.com.br/), mantendo o workflow: **layout aprovado → implementação no WordPress → verificação**.
3. Criar as **8 páginas de segmento** (Distribuição, Transmissão, Iluminação pública/privada/rodovias, Telecom, Indústria, Aplicações especiais) em PT/EN/ES.
4. Substituir placeholders (cases/clientes/logos, links de privacidade/ética), revisar textos e dados reais (certificações, cases com métricas).
5. Considerar self-host das fontes e otimização de mídia.

---

## Créditos

- Fotos de banco: Pexels (licença livre).
- Vídeo institucional: Ecofibra.
- Logos, endereços e dados institucionais: Ecofibra.

> Convenções de trabalho para agentes de IA e desenvolvedores: ver **[AGENTS.md](./AGENTS.md)**.
