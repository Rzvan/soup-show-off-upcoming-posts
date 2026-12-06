<?php
/** SOUP shortcode. @package SOUP */
defined( 'ABSPATH' ) || exit;
function soup_shortcode( $atts ) {
	$defaults = soup_defaults();
	$defaults['number'] = $defaults['soup_number'];
	unset( $defaults['soup_number'] );
	$atts = shortcode_atts( $defaults, $atts, 'soup_upcoming_posts' );
	$atts['soup_number'] = $atts['number'];
	$s = soup_normalize( $atts );
	$posts = soup_get_posts( $s );
	if ( ! $posts && 'on' === $s['hide_empty'] ) { return ''; }
	ob_start();
	echo '<div class="soup-shortcode">';
	if ( '' !== $s['title'] ) { echo '<h2 class="soup-title">' . esc_html( $s['title'] ) . '</h2>'; }
	soup_render_posts( $posts, $s );
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'soup_upcoming_posts', 'soup_shortcode' );
