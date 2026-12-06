<?php
/** SOUP shared markup. @package SOUP */
defined( 'ABSPATH' ) || exit;
function soup_render_posts( $posts, $s ) {
	if ( $posts ) {
		echo '<ul class="no-bullets soup-upcoming-posts">';
		foreach ( $posts as $post ) {
			echo '<li>' . esc_html( get_the_title( $post ) );
			if ( 'on' === $s['show_date'] ) {
				echo ' (<time datetime="' . esc_attr( get_the_date( DATE_W3C, $post ) ) . '">' . esc_html( get_the_date( $s['date_format'], $post ) ) . '</time>)';
			}
			if ( 'on' === $s['show_edit'] && current_user_can( 'edit_post', $post->ID ) ) {
				$url = get_edit_post_link( $post->ID, 'raw' );
				if ( $url ) { echo ' <a class="soup-edit-link" href="' . esc_url( $url ) . '">' . esc_html__( 'Edit', 'soup-show-off-upcoming-posts' ) . '</a>'; }
			}
			echo '</li>';
		}
		echo '</ul>';
	} else { echo esc_html( $s['no_results'] ); }
	if ( 'on' === $s['show_rss'] ) {
		echo '<p class="soup-rss-link"><span class="dashicons dashicons-rss" aria-hidden="true"></span> ';
		if ( '' === $s['rss_text'] ) {
			echo wp_kses_post( sprintf( __( 'Don\'t miss it - <strong><a href="%1$s" title="%2$s">Subscribe by RSS</a></strong>', 'soup-show-off-upcoming-posts' ), esc_url( get_bloginfo( 'rss2_url' ) ), esc_attr( sprintf( __( 'Subscribe to %s', 'soup-show-off-upcoming-posts' ), get_bloginfo( 'name' ) ) ) ) );
		} else { echo '<a href="' . esc_url( get_bloginfo( 'rss2_url' ) ) . '">' . esc_html( $s['rss_text'] ) . '</a>'; }
		echo '</p>';
	}
	if ( 'on' === $s['show_newsletter'] && '' !== $s['newsletter_url'] ) {
		echo '<p class="soup-newsletter-link">';
		if ( '' === $s['newsletter_text'] ) {
			echo wp_kses_post( sprintf( __( 'Or just <strong><a href="%1$s" title="%2$s">subscribe to the newsletter</a></strong>', 'soup-show-off-upcoming-posts' ), esc_url( $s['newsletter_url'] ), esc_attr( sprintf( __( 'Subscribe to %s newsletter', 'soup-show-off-upcoming-posts' ), get_bloginfo( 'name' ) ) ) ) );
		} else { echo '<a href="' . esc_url( $s['newsletter_url'] ) . '">' . esc_html( $s['newsletter_text'] ) . '</a>'; }
		echo '</p>';
	}
}
