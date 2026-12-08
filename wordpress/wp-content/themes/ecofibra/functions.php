<?php
/**
 * Ecofibra theme functions.
 *
 * @package Ecofibra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ECOFIBRA_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function ecofibra_setup() {
	load_theme_textdomain( 'ecofibra', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 300,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_editor_style( 'assets/css/styles.css' );

	register_nav_menus( array(
		'primary'      => __( 'Menu principal', 'ecofibra' ),
		'footer_nav'   => __( 'Rodapé — Navegação', 'ecofibra' ),
		'footer_legal' => __( 'Rodapé — Governança', 'ecofibra' ),
	) );
}
add_action( 'after_setup_theme', 'ecofibra_setup' );

/**
 * Assets.
 */
function ecofibra_assets() {
	$uri = get_template_directory_uri();
	$dir = get_template_directory();

	wp_enqueue_style( 'ecofibra-base', get_stylesheet_uri(), array(), ECOFIBRA_VERSION );
	wp_enqueue_style( 'ecofibra-main', $uri . '/assets/css/styles.css', array( 'ecofibra-base' ), filemtime( $dir . '/assets/css/styles.css' ) );
	wp_enqueue_script( 'ecofibra-main', $uri . '/assets/js/main.js', array(), filemtime( $dir . '/assets/js/main.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'ecofibra_assets' );

/**
 * Web fonts (Archivo + IBM Plex Sans/Mono).
 * For production, consider self-hosting these files in assets/fonts.
 */
function ecofibra_fonts() {
	wp_enqueue_style(
		'ecofibra-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'ecofibra_fonts', 5 );

add_filter( 'wp_resource_hints', function ( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}, 10, 2 );

/**
 * Block content is hand-authored — avoid wpautop mangling.
 */
remove_filter( 'the_content', 'wpautop' );

require get_template_directory() . '/inc/nav.php';

/**
 * Hero background video shortcode (theme asset, always muted).
 */
function ecofibra_hero_video_shortcode() {
	$video   = get_theme_file_uri( 'assets/video/hero.mp4' );
	$poster  = get_theme_file_uri( 'assets/video/hero-poster.jpg' );
	return '<video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="' . esc_url( $poster ) . '"><source src="' . esc_url( $video ) . '" type="video/mp4"></video>';
}
add_shortcode( 'ecofibra_hero_video', 'ecofibra_hero_video_shortcode' );

/**
 * Current language slug.
 */
function ecofibra_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language();
		if ( $lang ) {
			return $lang;
		}
	}
	return 'pt';
}

/**
 * Translate small theme UI strings.
 */
function ecofibra_t( $key ) {
	$lang = ecofibra_lang();
	$map  = array(
		'contact'     => array( 'pt' => 'Contato', 'en' => 'Contact', 'es' => 'Contacto' ),
		'skip'        => array( 'pt' => 'Ir para o conteúdo', 'en' => 'Skip to content', 'es' => 'Ir al contenido' ),
		'nav'         => array( 'pt' => 'Navegação', 'en' => 'Navigation', 'es' => 'Navegación' ),
		'navigation'  => array( 'pt' => 'Navegação', 'en' => 'Navigation', 'es' => 'Navegación' ),
		'governance'  => array( 'pt' => 'Governança', 'en' => 'Governance', 'es' => 'Gobernanza' ),
		'factory'     => array( 'pt' => 'Fábrica', 'en' => 'Factory', 'es' => 'Fábrica' ),
		'office'      => array( 'pt' => 'Escritório', 'en' => 'Office', 'es' => 'Oficina' ),
		'rights'      => array( 'pt' => 'Todos os direitos reservados.', 'en' => 'All rights reserved.', 'es' => 'Todos los derechos reservados.' ),
		'prfv'        => array( 'pt' => 'PRFV · Filament winding & Pultrusão', 'en' => 'FRP · Filament winding & Pultrusion', 'es' => 'FRP · Filament winding y Pultrusión' ),
		'request'     => array( 'pt' => 'Solicitar orçamento', 'en' => 'Request a quote', 'es' => 'Solicitar presupuesto' ),
		'read'        => array( 'pt' => 'Ler artigo', 'en' => 'Read article', 'es' => 'Leer artículo' ),
		'news'        => array( 'pt' => 'Notícias', 'en' => 'News', 'es' => 'Noticias' ),
		'no_posts'    => array( 'pt' => 'Nenhum conteúdo encontrado.', 'en' => 'No content found.', 'es' => 'No se encontró contenido.' ),
		'footer_desc' => array(
			'pt' => 'Compósitos de fibra de vidro para infraestrutura de energia, iluminação e telecomunicações.',
			'en' => 'Glass-fiber composites for energy, lighting and telecommunications infrastructure.',
			'es' => 'Compuestos de fibra de vidrio para infraestructura de energía, iluminación y telecomunicaciones.',
		),
	);
	if ( ! isset( $map[ $key ] ) ) {
		return '';
	}
	return isset( $map[ $key ][ $lang ] ) ? $map[ $key ][ $lang ] : $map[ $key ]['pt'];
}

/**
 * Language switcher.
 */
function ecofibra_language_switcher() {
	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
		if ( ! empty( $langs ) ) {
			echo '<div class="lang-group" role="group" aria-label="' . esc_attr__( 'Selecionar idioma', 'ecofibra' ) . '">';
			$first = true;
			foreach ( $langs as $lang ) {
				if ( ! $first ) {
					echo '<span class="lang-sep" aria-hidden="true">|</span>';
				}
				$first   = false;
				$current = ! empty( $lang['current_lang'] );
				printf(
					'<a class="lang-btn%1$s" href="%2$s" hreflang="%3$s"%4$s>%5$s</a>',
					$current ? ' is-current' : '',
					esc_url( $lang['url'] ),
					esc_attr( $lang['locale'] ),
					$current ? ' aria-current="true"' : '',
					esc_html( strtoupper( $lang['slug'] ) )
				);
			}
			echo '</div>';
			return;
		}
	}
	echo '<div class="lang-group" role="group" aria-label="Idioma"><a class="lang-btn is-current" href="#">PT</a><span class="lang-sep">|</span><a class="lang-btn" href="#">EN</a><span class="lang-sep">|</span><a class="lang-btn" href="#">ES</a></div>';
}

/**
 * Contact page URL (translated when available).
 */
function ecofibra_contact_url() {
	$page = get_page_by_path( 'contato' );
	if ( $page ) {
		$id = $page->ID;
		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $id );
			if ( $translated ) {
				$id = $translated;
			}
		}
		return get_permalink( $id );
	}
	return home_url( '/#contato' );
}

/**
 * Body classes.
 */
add_filter( 'body_class', function ( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
} );
