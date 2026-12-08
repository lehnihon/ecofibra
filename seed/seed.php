<?php
/**
 * Ecofibra seed: languages, media, pages, posts, menus and translations.
 * Run with: wp eval-file /seed/seed.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$i18n = require __DIR__ . '/i18n.php';
$langs = array( 'pt', 'en', 'es' );
$log = function ( $msg ) {
	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::log( $msg );
	} else {
		echo $msg . "\n";
	}
};

$pll_active = function_exists( 'pll_set_post_language' );
if ( ! $pll_active ) {
	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::warning( 'Polylang não está ativo — seguir sem multilíngue.' );
	}
}

/* ---------------------------------------------------------
 * 1. Languages + Polylang options
 * ------------------------------------------------------- */
if ( $pll_active && function_exists( 'PLL' ) && PLL()->model ) {
	$defs = array(
		'pt' => array( 'name' => 'Português', 'locale' => 'pt_BR', 'flag' => 'br' ),
		'en' => array( 'name' => 'English', 'locale' => 'en_US', 'flag' => 'us' ),
		'es' => array( 'name' => 'Español', 'locale' => 'es_ES', 'flag' => 'es' ),
	);
	$existing = array();
	foreach ( PLL()->model->get_languages_list() as $l ) {
		$existing[] = $l->slug;
	}
	foreach ( $defs as $slug => $d ) {
		if ( ! in_array( $slug, $existing, true ) ) {
			$res = PLL()->model->add_language( array(
				'name'       => $d['name'],
				'slug'       => $slug,
				'locale'     => $d['locale'],
				'rtl'        => 0,
				'term_group' => 0,
				'flag'       => $d['flag'],
			) );
			$log( 'Idioma criado: ' . $slug );
		}
	}
	if ( isset( PLL()->options ) ) {
		$options = PLL()->options;
		$options['default_lang']  = 'pt';
		$options['force_lang']    = 1; // directory /en/ /es/
		$options['hide_default']  = true;
		$options['rewrite']       = true;
		$options['redirect_lang'] = true;
		$options['browser']       = false;
		$options['media_support'] = true;
		if ( method_exists( $options, 'save' ) ) {
			$options->save();
		}
		$log( 'Opções do Polylang configuradas.' );
	}
}

/* ---------------------------------------------------------
 * 2. Media import (idempotent)
 * ------------------------------------------------------- */
$media_files = array(
	'seg-distribuicao'        => 'seg-distribuicao.jpg',
	'seg-transmissao'         => 'seg-transmissao.jpg',
	'seg-iluminacao-publica'  => 'seg-iluminacao-publica.jpg',
	'seg-iluminacao-privada'  => 'seg-iluminacao-privada.jpg',
	'seg-rodovias'            => 'seg-rodovias.jpg',
	'seg-telecom'             => 'seg-telecom.jpg',
	'seg-industria'           => 'seg-industria.jpg',
	'seg-especiais'           => 'seg-especiais.jpg',
	'empresa-fabrica'         => 'empresa-fabrica.jpg',
	'blog-postes'             => 'blog-postes.jpg',
	'blog-jec'                => 'blog-jec.jpg',
	'blog-cidades'            => 'blog-cidades.jpg',
	'catalogo'                => 'catalogo-ecofibra-pt.pdf',
);

$media = array();
foreach ( $media_files as $key => $file ) {
	$path = __DIR__ . '/media/' . $file;
	if ( ! file_exists( $path ) ) {
		$log( 'Mídia ausente: ' . $file );
		$media[ $key ] = array( 'id' => 0, 'url' => '' );
		continue;
	}

	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_eco_seed_key',
		'meta_value'     => $key,
	) );

	if ( $existing ) {
		$id            = (int) $existing[0];
		$media[ $key ] = array( 'id' => $id, 'url' => wp_get_attachment_url( $id ) );
		continue;
	}

	$upload = wp_upload_bits( $file, null, file_get_contents( $path ) );
	if ( ! empty( $upload['error'] ) ) {
		$log( 'Erro ao importar ' . $file . ': ' . $upload['error'] );
		$media[ $key ] = array( 'id' => 0, 'url' => '' );
		continue;
	}

	$filetype = wp_check_filetype( $upload['file'] );
	$id       = wp_insert_attachment( array(
		'post_mime_type' => $filetype['type'],
		'post_title'     => sanitize_file_name( $file ),
		'post_status'    => 'inherit',
	), $upload['file'] );

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$meta = wp_generate_attachment_metadata( $id, $upload['file'] );
	if ( $meta ) {
		wp_update_attachment_metadata( $id, $meta );
	}
	update_post_meta( $id, '_eco_seed_key', $key );

	$media[ $key ] = array( 'id' => $id, 'url' => wp_get_attachment_url( $id ) );
	$log( 'Mídia importada: ' . $file );
}

/* ---------------------------------------------------------
 * 3. Helpers
 * ------------------------------------------------------- */
function eco_tpl( $template, $lang, $i18n, $media, $extra = array() ) {
	$content = file_get_contents( get_template_directory() . '/inc/blocks-content/' . $template );
	foreach ( $i18n[ $lang ] as $k => $v ) {
		$content = str_replace( '{{T:' . $k . '}}', $v, $content );
	}
	foreach ( $media as $k => $m ) {
		$content = str_replace( '{{ID:' . $k . '}}', (string) $m['id'], $content );
		$content = str_replace( '{{URL:' . $k . '}}', (string) $m['url'], $content );
	}
	foreach ( $extra as $k => $v ) {
		$content = str_replace( '{{' . $k . '}}', (string) $v, $content );
	}
	// Safety: drop any unresolved tokens.
	return preg_replace( '/\{\{[^}]+\}\}/', '', $content );
}

function eco_home_url( $lang ) {
	$base = home_url( '/' );
	if ( 'pt' === $lang ) {
		return $base;
	}
	return rtrim( $base, '/' ) . '/' . $lang . '/';
}

function eco_upsert_post( $type, $slug, $title, $content, $lang, $seed_key, $category_id = 0, $thumb_id = 0 ) {
	$existing = get_posts( array(
		'post_type'      => $type,
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_eco_seed_key',
		'meta_value'     => $seed_key,
	) );

	$args = array(
		'post_type'    => $type,
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => $content,
		'post_name'    => $slug,
	);

	if ( $existing ) {
		$args['ID'] = (int) $existing[0];
		$id         = wp_update_post( $args );
	} else {
		$id = wp_insert_post( $args );
		update_post_meta( $id, '_eco_seed_key', $seed_key );
	}

	if ( $category_id ) {
		wp_set_post_categories( $id, array( $category_id ) );
	}
	if ( $thumb_id ) {
		set_post_thumbnail( $id, $thumb_id );
	}
	if ( function_exists( 'pll_set_post_language' ) ) {
		pll_set_post_language( $id, $lang );
	}
	return $id;
}

function eco_sync_translations( $ids ) {
	if ( function_exists( 'pll_save_post_translations' ) ) {
		pll_save_post_translations( $ids );
	}
}

/* Clean WordPress default demo content. */
foreach ( array( 'hello-world' ) as $default_post ) {
	$p = get_page_by_path( $default_post, OBJECT, 'post' );
	if ( $p ) {
		wp_delete_post( $p->ID, true );
	}
}
$default_page = get_page_by_path( 'sample-page', OBJECT, 'page' );
if ( $default_page ) {
	wp_delete_post( $default_page->ID, true );
}
$default_privacy = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
if ( $default_privacy && 'draft' === $default_privacy->post_status ) {
	wp_delete_post( $default_privacy->ID, true );
}

/* ---------------------------------------------------------
 * 4. Categories
 * ------------------------------------------------------- */
$cat_slugs = array(
	'postes'  => array( 'pt' => 'infraestrutura', 'en' => 'infrastructure', 'es' => 'infraestructura' ),
	'jec'     => array( 'pt' => 'eventos', 'en' => 'events', 'es' => 'eventos' ),
	'cidades' => array( 'pt' => 'cidades-inteligentes', 'en' => 'smart-cities', 'es' => 'ciudades-inteligentes' ),
);
$cat_names = array(
	'postes'  => array( 'pt' => 'Infraestrutura', 'en' => 'Infrastructure', 'es' => 'Infraestructura' ),
	'jec'     => array( 'pt' => 'Eventos', 'en' => 'Events', 'es' => 'Eventos' ),
	'cidades' => array( 'pt' => 'Cidades inteligentes', 'en' => 'Smart cities', 'es' => 'Ciudades inteligentes' ),
);
$cat_ids = array();
foreach ( $cat_slugs as $topic => $by_lang ) {
	foreach ( $langs as $lang ) {
		$slug = $by_lang[ $lang ];
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term ) {
			$id = (int) $term->term_id;
		} else {
			$res = wp_insert_term( $cat_names[ $topic ][ $lang ], 'category', array( 'slug' => $slug ) );
			$id  = is_wp_error( $res ) ? 0 : (int) $res['term_id'];
		}
		if ( $id && function_exists( 'pll_set_term_language' ) ) {
			pll_set_term_language( $id, $lang );
		}
		$cat_ids[ $topic ][ $lang ] = $id;
	}
}

/* ---------------------------------------------------------
 * 5. Posts
 * ------------------------------------------------------- */
$posts_data = array(
	'postes' => array(
		'pt' => array(
			'title'      => $i18n['pt']['blog_1_title'],
			'paragraphs' => array(
				'O Brasil convive com milhões de postes de madeira e concreto que já passaram da vida útil. O PRFV (poliéster reforçado com fibra de vidro) surge como alternativa definitiva: mais leve, resistente à corrosão e com instalação simplificada.',
				'Na Ecofibra, os postes são produzidos por filament winding, com controle automatizado de processo. O resultado é uma estrutura de alta rigidez, baixa manutenção e vida útil prolongada, reduzindo o custo total ao longo do ciclo.',
			),
		),
		'en' => array(
			'title'      => $i18n['en']['blog_1_title'],
			'paragraphs' => array(
				'Brazil has millions of wood and concrete poles that have outlived their useful life. FRP (fiberglass-reinforced polyester) emerges as a definitive alternative: lighter, corrosion-resistant and easier to install.',
				'At Ecofibra, poles are produced by filament winding with automated process control. The result is a high-stiffness structure with low maintenance and a long service life, reducing total cost over the life cycle.',
			),
		),
		'es' => array(
			'title'      => $i18n['es']['blog_1_title'],
			'paragraphs' => array(
				'Brasil convive con millones de postes de madera y concreto que ya superaron su vida útil. El PRFV (poliéster reforzado con fibra de vidrio) surge como alternativa definitiva: más ligero, resistente a la corrosión y de instalación simplificada.',
				'En Ecofibra, los postes se producen por filament winding, con control automatizado del proceso. El resultado es una estructura de alta rigidez, bajo mantenimiento y vida útil prolongada, reduciendo el costo total durante el ciclo de vida.',
			),
		),
	),
	'jec' => array(
		'pt' => array(
			'title'      => $i18n['pt']['blog_2_title'],
			'paragraphs' => array(
				'A Ecofibra esteve na JEC World 2024, principal feira mundial de compósitos, em Paris. O evento reuniu fabricantes, engenheiros e pesquisadores de toda a cadeia.',
				'A participação reforça o posicionamento da empresa em tecnologia de PRFV e abre espaço para novas parcerias e projetos especiais.',
			),
		),
		'en' => array(
			'title'      => $i18n['en']['blog_2_title'],
			'paragraphs' => array(
				'Ecofibra attended JEC World 2024, the leading global composites trade fair, in Paris. The event brought together manufacturers, engineers and researchers from across the chain.',
				'The participation reinforces the company\'s position in FRP technology and opens room for new partnerships and special projects.',
			),
		),
		'es' => array(
			'title'      => $i18n['es']['blog_2_title'],
			'paragraphs' => array(
				'Ecofibra estuvo en JEC World 2024, la principal feria mundial de compuestos, en París. El evento reunió a fabricantes, ingenieros e investigadores de toda la cadena.',
				'La participación refuerza el posicionamiento de la empresa en tecnología de PRFV y abre espacio para nuevas alianzas y proyectos especiales.',
			),
		),
	),
	'cidades' => array(
		'pt' => array(
			'title'      => $i18n['pt']['blog_3_title'],
			'paragraphs' => array(
				'Cidades inteligentes exigem infraestrutura confiável e de baixo custo de manutenção. Os postes em PRFV atendem essa demanda com leveza, resistência e integração com sensores e iluminação.',
				'Com fabricação nacional e engenharia própria, a Ecofibra apoia projetos de iluminação pública mais eficientes e duráveis.',
			),
		),
		'en' => array(
			'title'      => $i18n['en']['blog_3_title'],
			'paragraphs' => array(
				'Smart cities demand reliable infrastructure with low maintenance costs. FRP poles meet this demand with lightness, strength and integration with sensors and lighting.',
				'With national manufacturing and in-house engineering, Ecofibra supports more efficient and durable public lighting projects.',
			),
		),
		'es' => array(
			'title'      => $i18n['es']['blog_3_title'],
			'paragraphs' => array(
				'Las ciudades inteligentes exigen infraestructura confiable y de bajo costo de mantenimiento. Los postes en PRFV atienden esta demanda con ligereza, resistencia e integración con sensores e iluminación.',
				'Con fabricación nacional e ingeniería propia, Ecofibra apoya proyectos de iluminación pública más eficientes y duraderos.',
			),
		),
	),
);

$thumb_map = array( 'postes' => 'blog-postes', 'jec' => 'blog-jec', 'cidades' => 'blog-cidades' );
$post_ids  = array();

foreach ( $posts_data as $topic => $by_lang ) {
	$group = array();
	foreach ( $langs as $lang ) {
		$paragraphs = '';
		foreach ( $by_lang[ $lang ]['paragraphs'] as $p ) {
			$paragraphs .= '<!-- wp:paragraph --><p>' . $p . "</p><!-- /wp:paragraph -->\n";
		}
		$group[ $lang ] = eco_upsert_post(
			'post',
			$topic . '-' . $lang,
			$by_lang[ $lang ]['title'],
			$paragraphs,
			$lang,
			'post:' . $topic . ':' . $lang,
			isset( $cat_ids[ $topic ][ $lang ] ) ? $cat_ids[ $topic ][ $lang ] : 0,
			isset( $media[ $thumb_map[ $topic ] ] ) ? $media[ $thumb_map[ $topic ] ]['id'] : 0
		);
	}
	eco_sync_translations( $group );
	$post_ids[ $topic ] = $group;
	$log( 'Posts criados: ' . $topic );
}

/* ---------------------------------------------------------
 * 6. Pages: Notícias, Contato, Empresa, Home, Privacidade
 * ------------------------------------------------------- */
$page_defs = array(
	'noticias' => array( 'pt' => 'noticias', 'en' => 'news', 'es' => 'noticias-es' ),
	'contato'  => array( 'pt' => 'contato', 'en' => 'contact', 'es' => 'contacto' ),
	'empresa'  => array( 'pt' => 'empresa', 'en' => 'company', 'es' => 'empresa-es' ),
	'inicio'   => array( 'pt' => 'inicio', 'en' => 'home-en', 'es' => 'inicio-es' ),
	'privacidade' => array( 'pt' => 'politica-de-privacidade', 'en' => 'privacy-policy', 'es' => 'politica-de-privacidad' ),
);
$page_titles = array(
	'noticias'    => array( 'pt' => 'Notícias', 'en' => 'News', 'es' => 'Noticias' ),
	'contato'     => array( 'pt' => 'Contato', 'en' => 'Contact', 'es' => 'Contacto' ),
	'empresa'     => array( 'pt' => 'Empresa', 'en' => 'Company', 'es' => 'Empresa' ),
	'inicio'      => array( 'pt' => 'Início', 'en' => 'Home', 'es' => 'Inicio' ),
	'privacidade' => array( 'pt' => 'Política de Privacidade', 'en' => 'Privacy Policy', 'es' => 'Política de Privacidad' ),
);

$page_ids = array( 'noticias' => array(), 'contato' => array(), 'empresa' => array(), 'inicio' => array(), 'privacidade' => array() );

// Notícias (posts page) — empty content.
foreach ( $langs as $lang ) {
	$page_ids['noticias'][ $lang ] = eco_upsert_post(
		'page',
		$page_defs['noticias'][ $lang ],
		$page_titles['noticias'][ $lang ],
		'',
		$lang,
		'page:noticias:' . $lang
	);
}
eco_sync_translations( $page_ids['noticias'] );

// Contato.
foreach ( $langs as $lang ) {
	$content = eco_tpl( 'contato.html', $lang, $i18n, $media, array() );
	$page_ids['contato'][ $lang ] = eco_upsert_post(
		'page',
		$page_defs['contato'][ $lang ],
		$page_titles['contato'][ $lang ],
		$content,
		$lang,
		'page:contato:' . $lang
	);
}
eco_sync_translations( $page_ids['contato'] );

// Empresa (uses contact URL).
foreach ( $langs as $lang ) {
	$contact_url = get_permalink( $page_ids['contato'][ $lang ] );
	$content     = eco_tpl( 'empresa.html', $lang, $i18n, $media, array( 'CONTACT_URL' => $contact_url ) );
	$page_ids['empresa'][ $lang ] = eco_upsert_post(
		'page',
		$page_defs['empresa'][ $lang ],
		$page_titles['empresa'][ $lang ],
		$content,
		$lang,
		'page:empresa:' . $lang
	);
}
eco_sync_translations( $page_ids['empresa'] );

// Home (uses post URLs + blog URL).
foreach ( $langs as $lang ) {
	$extra = array(
		'BLOG_URL'       => get_permalink( $page_ids['noticias'][ $lang ] ),
		'POST_URL:postes'  => get_permalink( $post_ids['postes'][ $lang ] ),
		'POST_URL:jec'     => get_permalink( $post_ids['jec'][ $lang ] ),
		'POST_URL:cidades' => get_permalink( $post_ids['cidades'][ $lang ] ),
	);
	$content = eco_tpl( 'home.html', $lang, $i18n, $media, $extra );
	$page_ids['inicio'][ $lang ] = eco_upsert_post(
		'page',
		$page_defs['inicio'][ $lang ],
		$page_titles['inicio'][ $lang ],
		$content,
		$lang,
		'page:inicio:' . $lang
	);
}
eco_sync_translations( $page_ids['inicio'] );

// Privacidade.
$privacy_pt = '<!-- wp:paragraph --><p>Esta página descreve como a Ecofibra trata os dados pessoais coletados em seus canais. Conteúdo ilustrativo para o ambiente de demonstração.</p><!-- /wp:paragraph -->';
$privacy_en = '<!-- wp:paragraph --><p>This page describes how Ecofibra handles personal data collected through its channels. Illustrative content for the demo environment.</p><!-- /wp:paragraph -->';
$privacy_es = '<!-- wp:paragraph --><p>Esta página describe cómo Ecofibra trata los datos personales recopilados en sus canales. Contenido ilustrativo para el entorno de demostración.</p><!-- /wp:paragraph -->';
$privacy_content = array( 'pt' => $privacy_pt, 'en' => $privacy_en, 'es' => $privacy_es );
foreach ( $langs as $lang ) {
	$page_ids['privacidade'][ $lang ] = eco_upsert_post(
		'page',
		$page_defs['privacidade'][ $lang ],
		$page_titles['privacidade'][ $lang ],
		$privacy_content[ $lang ],
		$lang,
		'page:privacidade:' . $lang
	);
}
eco_sync_translations( $page_ids['privacidade'] );

/* ---------------------------------------------------------
 * 7. Static front page + posts page
 * ------------------------------------------------------- */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page_ids['inicio']['pt'] );
update_option( 'page_for_posts', $page_ids['noticias']['pt'] );
if ( function_exists( 'PLL' ) && PLL()->model ) {
	PLL()->model->clean_languages_cache();
}
$log( 'Front page e página de posts configuradas.' );

/* ---------------------------------------------------------
 * 8. Menus per language
 * ------------------------------------------------------- */
$menu_labels = array(
	'primary' => array(
		'pt' => array( 'Segmentos', 'Produtos', 'Notícias', 'Empresa' ),
		'en' => array( 'Segments', 'Products', 'News', 'Company' ),
		'es' => array( 'Segmentos', 'Productos', 'Noticias', 'Empresa' ),
	),
	'footer_nav' => array(
		'pt' => array( 'Empresa', 'Notícias', 'Contato', 'Trabalhe conosco' ),
		'en' => array( 'Company', 'News', 'Contact', 'Careers' ),
		'es' => array( 'Empresa', 'Noticias', 'Contacto', 'Trabaja con nosotros' ),
	),
	'footer_legal' => array(
		'pt' => array( 'Política de Privacidade', 'Certificações', 'Sustentabilidade' ),
		'en' => array( 'Privacy Policy', 'Certifications', 'Sustainability' ),
		'es' => array( 'Política de Privacidad', 'Certificaciones', 'Sostenibilidad' ),
	),
);

$menus_by_lang = array();

foreach ( $langs as $lang ) {
	$home = eco_home_url( $lang );
	$urls = array(
		'primary' => array(
			$home . '#segmentos',
			$home . '#produtos',
			get_permalink( $page_ids['noticias'][ $lang ] ),
			get_permalink( $page_ids['empresa'][ $lang ] ),
		),
		'footer_nav' => array(
			get_permalink( $page_ids['empresa'][ $lang ] ),
			get_permalink( $page_ids['noticias'][ $lang ] ),
			get_permalink( $page_ids['contato'][ $lang ] ),
			get_permalink( $page_ids['contato'][ $lang ] ),
		),
		'footer_legal' => array(
			get_permalink( $page_ids['privacidade'][ $lang ] ),
			get_permalink( $page_ids['empresa'][ $lang ] ),
			get_permalink( $page_ids['empresa'][ $lang ] ),
		),
	);

	foreach ( array( 'primary', 'footer_nav', 'footer_legal' ) as $location ) {
		$name  = 'Ecofibra ' . $location . ' ' . strtoupper( $lang );
		$menu  = wp_get_nav_menu_object( $name );
		$mid   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
		if ( is_wp_error( $mid ) ) {
			continue;
		}
		// Reset items for idempotency.
		$old = wp_get_nav_menu_items( $mid );
		if ( $old ) {
			foreach ( $old as $item ) {
				wp_delete_post( $item->ID, true );
			}
		}
		foreach ( $menu_labels[ $location ][ $lang ] as $i => $label ) {
			wp_update_nav_menu_item( $mid, 0, array(
				'menu-item-title'  => $label,
				'menu-item-url'    => $urls[ $location ][ $i ],
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			) );
		}
		$menus_by_lang[ $lang ][ $location ] = (int) $mid;
	}
}

// Default theme locations (PT).
$mods = get_theme_mod( 'nav_menu_locations', array() );
foreach ( array( 'primary', 'footer_nav', 'footer_legal' ) as $location ) {
	if ( ! empty( $menus_by_lang['pt'][ $location ] ) ) {
		$mods[ $location ] = $menus_by_lang['pt'][ $location ];
	}
}
set_theme_mod( 'nav_menu_locations', $mods );

// Polylang per-language menu locations.
if ( $pll_active && function_exists( 'PLL' ) && isset( PLL()->options ) ) {
	$theme   = get_option( 'stylesheet' );
	$options = PLL()->options;
	$nav     = $options['nav_menus'];
	if ( ! is_array( $nav ) ) {
		$nav = array();
	}
	foreach ( $menus_by_lang as $lang => $locations ) {
		foreach ( $locations as $location => $mid ) {
			$nav[ $theme ][ $location ][ $lang ] = $mid;
		}
	}
	$options['nav_menus'] = $nav;
	if ( method_exists( $options, 'save' ) ) {
		$options->save();
	}
	$log( 'Menus por idioma atribuídos.' );
}

/* ---------------------------------------------------------
 * 9. Finish
 * ------------------------------------------------------- */
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules();
$log( 'SEED CONCLUÍDO.' );
