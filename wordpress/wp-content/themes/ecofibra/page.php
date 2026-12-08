<?php
/**
 * Default page template.
 *
 * @package Ecofibra
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="page-hero">
		<div class="container">
			<p class="eyebrow">Ecofibra</p>
			<h1 class="h1 page-title"><?php the_title(); ?></h1>
		</div>
	</section>

	<div class="container page-content entry-content">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
