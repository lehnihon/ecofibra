<?php
/**
 * Menu customisation.
 *
 * @package Ecofibra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {
	$location = isset( $args->theme_location ) ? $args->theme_location : '';
	if ( 'primary' === $location ) {
		$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] : '' ) . ' nav-link' );
	} elseif ( 'footer_nav' === $location || 'footer_legal' === $location ) {
		$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] : '' ) . ' footer-link' );
	}
	return $atts;
}, 10, 3 );
