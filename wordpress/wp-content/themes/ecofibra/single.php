<?php
/**
 * Single post.
 *
 * @package Ecofibra
 */
get_header();

while ( have_posts() ) :
	the_post();
	$ecofibra_cats = get_the_category_list( ', ' );
	?>
	<article <?php post_class( 'article' ); ?>>
		<header class="article-hero">
			<div class="container">
				<?php if ( $ecofibra_cats ) : ?>
					<p class="eyebrow"><?php echo wp_kses_post( wp_strip_all_tags( $ecofibra_cats, true ) ); ?></p>
				<?php endif; ?>
				<h1 class="h1 article-title"><?php the_title(); ?></h1>
				<p class="article-meta"><?php echo esc_html( get_the_date() ); ?></p>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container">
				<figure class="article-cover"><?php the_post_thumbnail( 'large' ); ?></figure>
			</div>
		<?php endif; ?>

		<div class="container">
			<div class="article-body entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
