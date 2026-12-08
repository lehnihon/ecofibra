<?php
/**
 * Blog listing (posts page).
 *
 * @package Ecofibra
 */
get_header();
?>
<section class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php echo esc_html( ecofibra_t( 'news' ) ); ?></p>
		<h1 class="h1 page-title"><?php echo esc_html( ecofibra_t( 'news' ) ); ?></h1>
	</div>
</section>

<div class="container page-blog">
	<?php if ( have_posts() ) : ?>
		<div class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>
		<div class="pagination">
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?>
		</div>
	<?php else : ?>
		<p><?php echo esc_html( ecofibra_t( 'no_posts' ) ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
