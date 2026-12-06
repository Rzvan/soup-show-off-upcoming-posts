<?php
/** SOUP shared settings and queries. @package SOUP */
defined( 'ABSPATH' ) || exit;
function soup_defaults() {
	return array(
		'title' => __( 'Upcoming Posts', 'soup-show-off-upcoming-posts' ),
		'soup_number' => 3, 'show_date' => 'off', 'show_rss' => 'off',
		'post_order' => 'date', 'show_newsletter' => 'off', 'newsletter_url' => '',
		'no_results' => __( 'Sorry - nothing planned yet!', 'soup-show-off-upcoming-posts' ),
		'post_type' => 'post', 'category' => '', 'date_format' => '',
		'rss_text' => '', 'newsletter_text' => '', 'show_edit' => 'off', 'hide_empty' => 'off',
	);
}
function soup_post_types() {
	return array_filter( get_post_types( array( 'public' => true ), 'objects' ), function ( $type ) { return 'attachment' !== $type->name && is_post_type_viewable( $type ); } );
}
function soup_normalize( $settings ) {
	$s = wp_parse_args( array_intersect_key( (array) $settings, soup_defaults() ), soup_defaults() );
	foreach ( $s as $key => $value ) {
		if ( ! is_scalar( $value ) ) { $s[ $key ] = soup_defaults()[ $key ]; }
	}
	foreach ( array( 'title', 'no_results', 'date_format', 'rss_text', 'newsletter_text' ) as $key ) {
		$s[ $key ] = sanitize_text_field( (string) $s[ $key ] );
	}
	$s['soup_number'] = max( 1, min( 50, (int) $s['soup_number'] ) );
	$s['post_order'] = 'rand' === $s['post_order'] ? 'rand' : 'date';
	foreach ( array( 'show_date', 'show_rss', 'show_newsletter', 'show_edit', 'hide_empty' ) as $key ) {
		$s[ $key ] = in_array( $s[ $key ], array( 'on', 'yes', 'true', true, 1, '1' ), true ) ? 'on' : 'off';
	}
	$s['newsletter_url'] = esc_url_raw( (string) $s['newsletter_url'], array( 'http', 'https' ) );
	$s['post_type'] = sanitize_key( $s['post_type'] );
	$types = soup_post_types();
	if ( ! isset( $types[ $s['post_type'] ] ) ) { $s['post_type'] = 'post'; }
	$s['category'] = sanitize_title( $s['category'] );
	return $s;
}
function soup_get_posts( $s, $widget = null ) {
	$args = array( 'posts_per_page' => $s['soup_number'], 'post_type' => $s['post_type'], 'post_status' => 'future', 'order' => 'ASC', 'orderby' => $s['post_order'], 'ignore_sticky_posts' => true, 'no_found_rows' => true, 'has_password' => false, 'meta_query' => array( array( 'key' => '_soup_hidden', 'compare' => 'NOT EXISTS' ) ) );
	if ( '' !== $s['category'] ) {
		if ( ! is_object_in_taxonomy( $s['post_type'], 'category' ) ) { return array(); }
		$args['category_name'] = $s['category'];
	}
	// Keep the existing widget hook and offer an equivalent shortcode hook.
	$args = apply_filters( $widget ? 'soup_query' : 'soup_shortcode_query', $args, $s, $widget );
	$args['has_password'] = false;
	unset( $args['post_password'] );
	$query = new WP_Query( $args );
	$posts = array();
	$types = soup_post_types();
	foreach ( $query->posts as $post ) {
		if ( $post instanceof WP_Post && 'future' === $post->post_status && '' === $post->post_password && isset( $types[ $post->post_type ] ) && ! get_post_meta( $post->ID, '_soup_hidden', true ) ) {
			$posts[] = $post;
		}
	}
	return $posts;
}
