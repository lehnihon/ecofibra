<?php
/**
 * Post card.
 *
 * @package Ecofibra
 */
$ecofibra_cats = get_the_category_list( ', ' );
?>
<article <?php post_class( 'post-card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="post-link">
		<span class="post-media">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
			<?php endif; ?>
		</span>
		<span class="post-body">
			<span class="post-meta"><?php echo esc_html( wp_strip_all_tags( $ecofibra_cats ) ); ?> · <?php echo esc_html( get_the_date( 'M Y' ) ); ?></span>
			<span class="post-title"><?php the_title(); ?></span>
			<span class="post-more"><?php echo esc_html( ecofibra_t( 'read' ) ); ?> →</span>
		</span>
	</a>
</article>
