<?php
/**
 * Front page — renders editable block content.
 *
 * @package Ecofibra
 */
get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
