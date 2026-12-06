<?php
/**
 * SOUP upcoming posts widget.
 *
 * @package SOUP
 * @copyright Copyright (c) 2016 Dave Clements
 * @license GPL-2.0-only
 */
defined( 'ABSPATH' ) || exit;

class SoupWidget extends WP_Widget {
	public function __construct() {
		parent::__construct( 'soupwidget', __( 'Upcoming Posts', 'soup-show-off-upcoming-posts' ), array(
			'description' => __( 'Displays your upcoming posts to entice your readers', 'soup-show-off-upcoming-posts' ),
		) );
	}

	public function widget( $args, $instance ) {
		$s = soup_normalize( $instance );
		$posts = soup_get_posts( $s, $this );
		if ( ! $posts && 'on' === $s['hide_empty'] ) { return; }
		$title = apply_filters( 'widget_title', $s['title'], $s, $this->id_base );
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( '' !== $title ) { echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title']; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		soup_render_posts( $posts, $s );
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	public function update( $new_instance, $old_instance ) {
		return soup_normalize( $new_instance );
	}
	public function form( $instance ) {
		$instance = soup_normalize( $instance );
		$labels = array(
			'title' => __( 'Title', 'soup-show-off-upcoming-posts' ),
			'soup_number' => __( 'Number of upcoming posts to display', 'soup-show-off-upcoming-posts' ),
			'show_date' => __( 'Show post date', 'soup-show-off-upcoming-posts' ),
			'show_rss' => __( 'Show RSS link', 'soup-show-off-upcoming-posts' ),
			'post_order' => __( 'Sort order', 'soup-show-off-upcoming-posts' ),
			'no_results' => __( 'Message to display for no results', 'soup-show-off-upcoming-posts' ),
			'show_newsletter' => __( 'Show Newsletter', 'soup-show-off-upcoming-posts' ),
			'newsletter_url' => __( 'Newsletter URL', 'soup-show-off-upcoming-posts' ),
			'post_type' => __( 'Post type', 'soup-show-off-upcoming-posts' ),
			'category' => __( 'Category (optional)', 'soup-show-off-upcoming-posts' ),
			'date_format' => __( 'Custom PHP date format (blank uses site default)', 'soup-show-off-upcoming-posts' ),
			'rss_text' => __( 'Custom RSS link text', 'soup-show-off-upcoming-posts' ),
			'newsletter_text' => __( 'Custom newsletter link text', 'soup-show-off-upcoming-posts' ),
			'show_edit' => __( 'Show edit links to authorized users', 'soup-show-off-upcoming-posts' ),
			'hide_empty' => __( 'Hide widget when no posts are found', 'soup-show-off-upcoming-posts' ),
		);
		foreach ( $labels as $key => $label ) {
			$id = esc_attr( $this->get_field_id( $key ) );
			$name = esc_attr( $this->get_field_name( $key ) );
			echo '<p><label for="' . $id . '">' . esc_html( $label ) . '</label> ';
			if ( in_array( $key, array( 'show_date', 'show_rss', 'show_newsletter', 'show_edit', 'hide_empty' ), true ) ) {
				printf( '<input id="%s" name="%s" type="checkbox" value="on" %s />', $id, $name, checked( $instance[ $key ], 'on', false ) );
			} elseif ( 'post_type' === $key || 'category' === $key ) {
				printf( '<select class="widefat" id="%s" name="%s">', $id, $name );
				if ( 'post_type' === $key ) {
					foreach ( soup_post_types() as $type ) { printf( '<option value="%s" %s>%s</option>', esc_attr( $type->name ), selected( $instance[ $key ], $type->name, false ), esc_html( $type->labels->singular_name ) ); }
				} else {
					echo '<option value="">' . esc_html__( 'All categories', 'soup-show-off-upcoming-posts' ) . '</option>';
					foreach ( get_categories( array( 'hide_empty' => false ) ) as $term ) { printf( '<option value="%s" %s>%s</option>', esc_attr( $term->slug ), selected( $instance[ $key ], $term->slug, false ), esc_html( $term->name ) ); }
				}
				echo '</select>';
			} elseif ( 'post_order' === $key ) {
				printf( '<select class="widefat" id="%s" name="%s">', $id, $name );
				printf( '<option value="date" %s>%s</option>', selected( $instance[ $key ], 'date', false ), esc_html__( 'Next post first', 'soup-show-off-upcoming-posts' ) );
				printf( '<option value="rand" %s>%s</option>', selected( $instance[ $key ], 'rand', false ), esc_html__( 'Random order', 'soup-show-off-upcoming-posts' ) );
				echo '</select>';
			} elseif ( 'soup_number' === $key ) {
				printf( '<input class="widefat" id="%s" name="%s" type="number" min="1" max="50" step="1" value="%s" />', $id, $name, esc_attr( $instance[ $key ] ) );
			} else {
				printf( '<input class="widefat" id="%s" name="%s" type="%s" value="%s" />', $id, $name, 'newsletter_url' === $key ? 'url' : 'text', esc_attr( $instance[ $key ] ) );
			}
			echo '</p>';
		}
	}
}

add_action( 'widgets_init', function () {
	register_widget( 'SoupWidget' );
} );
