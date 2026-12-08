<?php
/**
 * 404.
 *
 * @package Ecofibra
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<p class="eyebrow">Ecofibra</p>
		<h1 class="h1 page-title">404 — <?php esc_html_e( 'Página não encontrada', 'ecofibra' ); ?></h1>
	</div>
</section>
<div class="container page-content entry-content">
	<p><?php esc_html_e( 'O conteúdo que você procura não está disponível.', 'ecofibra' ); ?></p>
	<p><a class="btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Voltar ao início', 'ecofibra' ); ?></a></p>
</div>
<?php
get_footer();
