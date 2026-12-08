<?php
/**
 * Footer.
 *
 * @package Ecofibra
 */
?>
</main>

<footer class="site-footer">
	<div class="container site-footer-inner">
		<div class="footer-grid">
			<div class="footer-brand">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-white.png' ) ); ?>" alt="Ecofibra" class="footer-logo" width="1019" height="268">
				<p><?php echo esc_html( ecofibra_t( 'footer_desc' ) ); ?></p>

				<div class="footer-address">
					<span class="footer-label"><?php echo esc_html( ecofibra_t( 'factory' ) ); ?></span>
					<p>Pedro Rafael da Rocha, 99 – B — Campo do Capão<br>Mandirituba – PR · 83806-212</p>
				</div>
				<div class="footer-address">
					<span class="footer-label"><?php echo esc_html( ecofibra_t( 'office' ) ); ?></span>
					<p>Rua Padre Anchieta, 2454, cj. 906<br>Curitiba – PR · 80730-001</p>
				</div>
			</div>

			<div>
				<h3 class="footer-heading"><?php echo esc_html( ecofibra_t( 'navigation' ) ); ?></h3>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer_nav',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				) );
				?>
			</div>

			<div>
				<h3 class="footer-heading"><?php echo esc_html( ecofibra_t( 'contact' ) ); ?></h3>
				<ul class="footer-menu">
					<li><a class="footer-link" href="tel:+554136261531">+55 41 3626-1531</a></li>
					<li><a class="footer-link" href="<?php echo esc_url( ecofibra_contact_url() ); ?>"><?php echo esc_html( ecofibra_t( 'request' ) ); ?></a></li>
					<li><a class="footer-link" href="https://www.linkedin.com/company/ecofibracompositos/" target="_blank" rel="noopener">LinkedIn</a></li>
					<li><a class="footer-link" href="https://www.instagram.com/ecofibra.compositos/" target="_blank" rel="noopener">Instagram</a></li>
				</ul>
			</div>

			<div>
				<h3 class="footer-heading"><?php echo esc_html( ecofibra_t( 'governance' ) ); ?></h3>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer_legal',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => false,
					'depth'          => 1,
				) );
				?>
			</div>
		</div>

		<div class="footer-bottom">
			<span>® Ecofibra <?php echo esc_html( gmdate( 'Y' ) ); ?> — <?php echo esc_html( ecofibra_t( 'rights' ) ); ?></span>
			<span class="footer-mono"><?php echo esc_html( ecofibra_t( 'prfv' ) ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
