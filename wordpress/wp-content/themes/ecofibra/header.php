<?php
/**
 * Header.
 *
 * @package Ecofibra
 */
$ecofibra_is_home = is_front_page();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	$ecofibra_favicon_dir = get_template_directory() . '/assets/img/icons/';
	$ecofibra_favicon_uri = get_theme_file_uri( 'assets/img/icons/' );
	$ecofibra_favicon_ver = file_exists( $ecofibra_favicon_dir . 'favicon.ico' ) ? filemtime( $ecofibra_favicon_dir . 'favicon.ico' ) : ECOFIBRA_VERSION;
	?>
	<link rel="icon" href="<?php echo esc_url( $ecofibra_favicon_uri . 'favicon.ico?ver=' . $ecofibra_favicon_ver ); ?>" sizes="any">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $ecofibra_favicon_uri . 'favicon-32x32.png?ver=' . $ecofibra_favicon_ver ); ?>">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $ecofibra_favicon_uri . 'favicon-16x16.png?ver=' . $ecofibra_favicon_ver ); ?>">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $ecofibra_favicon_uri . 'apple-touch-icon.png?ver=' . $ecofibra_favicon_ver ); ?>">
	<link rel="manifest" href="<?php echo esc_url( $ecofibra_favicon_uri . 'site.webmanifest' ); ?>">
	<meta name="theme-color" content="#0F172A">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php echo esc_html( ecofibra_t( 'skip' ) ); ?></a>

<header id="site-header" class="site-header<?php echo $ecofibra_is_home ? ' is-overlay' : ''; ?>" data-overlay="<?php echo $ecofibra_is_home ? 'true' : 'false'; ?>">
	<div class="container header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-white.png' ) ); ?>" alt="Ecofibra" class="logo-light" width="1019" height="268">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-color.png' ) ); ?>" alt="Ecofibra" class="logo-dark" width="273" height="98">
		</a>

		<nav class="primary-nav" aria-label="<?php echo esc_attr( ecofibra_t( 'nav' ) ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'primary-menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			) );
			?>
		</nav>

		<div class="header-actions">
			<?php ecofibra_language_switcher(); ?>
			<a href="<?php echo esc_url( ecofibra_contact_url() ); ?>" class="btn-primary header-cta"><?php echo esc_html( ecofibra_t( 'contact' ) ); ?></a>
			<button id="menu-toggle" type="button" class="menu-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="Menu">
				<span class="menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
			</button>
		</div>
	</div>

	<div id="mobile-menu" class="mobile-menu" hidden>
		<nav class="container" aria-label="<?php echo esc_attr( ecofibra_t( 'nav' ) ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'mobile-menu-list',
				'fallback_cb'    => false,
				'depth'          => 1,
			) );
			?>
			<div class="mobile-menu-foot">
				<?php ecofibra_language_switcher(); ?>
				<a href="<?php echo esc_url( ecofibra_contact_url() ); ?>" class="btn-primary"><?php echo esc_html( ecofibra_t( 'contact' ) ); ?></a>
			</div>
		</nav>
	</div>
</header>

<main id="main" class="<?php echo $ecofibra_is_home ? 'home-main' : 'page-main'; ?>">
