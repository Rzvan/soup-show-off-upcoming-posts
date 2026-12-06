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

	private function defaults() {
		return array(
			'title' => __( 'Upcoming Posts', 'soup-show-off-upcoming-posts' ),
			'soup_number' => 3,
			'show_date' => 'off',
			'show_rss' => 'off',
			'post_order' => 'date',
			'show_newsletter' => 'off',
			'newsletter_url' => '',
			'no_results' => __( 'Sorry - nothing planned yet!', 'soup-show-off-upcoming-posts' ),
		);
	}

	private function normalize( $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->defaults() );
		$instance['title'] = sanitize_text_field( $instance['title'] );
		$instance['no_results'] = sanitize_text_field( $instance['no_results'] );
		$instance['soup_number'] = max( 1, min( 50, (int) $instance['soup_number'] ) );
		$instance['post_order'] = in_array( $instance['post_order'], array( 'date', 'rand' ), true ) ? $instance['post_order'] : 'date';
		foreach ( array( 'show_date', 'show_rss', 'show_newsletter' ) as $key ) {
			$instance[ $key ] = in_array( $instance[ $key ], array( 'on', true, 1, '1' ), true ) ? 'on' : 'off';
		}
		$instance['newsletter_url'] = esc_url_raw( $instance['newsletter_url'], array( 'http', 'https' ) );
		return $instance;
	}

	public function widget( $args, $instance ) {
		$instance = $this->normalize( $instance );
		$title = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base );
		$query_args = apply_filters( 'soup_query', array(
			'posts_per_page' => $instance['soup_number'],
			'post_status' => 'future',
			'order' => 'ASC',
			'orderby' => $instance['post_order'],
			'ignore_sticky_posts' => true,
			'no_found_rows' => true,
			'has_password' => false,
		), $instance, $this );
		// Do not expose password-protected titles, even with a custom query.
		$query_args['has_password'] = false;
		unset( $query_args['post_password'] );
		$query = new WP_Query( $query_args );
		// Sidebar wrappers are trusted theme markup and must remain intact.
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( ! empty( $title ) ) {
			echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		$posts = array();
		foreach ( $query->posts as $post ) {
			if ( $post instanceof WP_Post && '' === $post->post_password ) {
				$posts[] = $post;
			}
		}
		if ( $posts ) {
			echo '<ul class="no-bullets soup-upcoming-posts">';
			foreach ( $posts as $post ) {
				echo '<li>' . esc_html( get_the_title( $post ) );
				if ( 'on' === $instance['show_date'] ) {
					echo ' (<time datetime="' . esc_attr( get_the_date( DATE_W3C, $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time>)';
				}
				echo '</li>';
			}
			echo '</ul>';
		} else {
			echo esc_html( $instance['no_results'] );
		}
		if ( 'on' === $instance['show_rss'] ) {
			echo '<p><span class="dashicons dashicons-rss" aria-hidden="true"></span> ';
			echo wp_kses_post( sprintf( __( 'Don\'t miss it - <strong><a href="%1$s" title="%2$s">Subscribe by RSS</a></strong>', 'soup-show-off-upcoming-posts' ), esc_url( get_bloginfo( 'rss2_url' ) ), esc_attr( sprintf( __( 'Subscribe to %s', 'soup-show-off-upcoming-posts' ), get_bloginfo( 'name' ) ) ) ) );
			echo '</p>';
		}
		if ( 'on' === $instance['show_newsletter'] && '' !== $instance['newsletter_url'] ) {
			echo '<p>';
			echo wp_kses_post( sprintf( __( 'Or just <strong><a href="%1$s" title="%2$s">subscribe to the newsletter</a></strong>', 'soup-show-off-upcoming-posts' ), esc_url( $instance['newsletter_url'] ), esc_attr( sprintf( __( 'Subscribe to %s newsletter', 'soup-show-off-upcoming-posts' ), get_bloginfo( 'name' ) ) ) ) );
			echo '</p>';
		}
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function update( $new_instance, $old_instance ) {
		foreach ( array( 'show_date', 'show_rss', 'show_newsletter' ) as $key ) {
			if ( ! isset( $new_instance[ $key ] ) ) {
				$new_instance[ $key ] = 'off';
			}
		}
		return $this->normalize( array_intersect_key( $new_instance, $this->defaults() ) );
	}

	public function form( $instance ) {
		$instance = $this->normalize( $instance );
		$labels = array(
			'title' => __( 'Title', 'soup-show-off-upcoming-posts' ),
			'soup_number' => __( 'Number of upcoming posts to display', 'soup-show-off-upcoming-posts' ),
			'show_date' => __( 'Show post date', 'soup-show-off-upcoming-posts' ),
			'show_rss' => __( 'Show RSS link', 'soup-show-off-upcoming-posts' ),
			'post_order' => __( 'Sort order', 'soup-show-off-upcoming-posts' ),
			'no_results' => __( 'Message to display for no results', 'soup-show-off-upcoming-posts' ),
			'show_newsletter' => __( 'Show Newsletter', 'soup-show-off-upcoming-posts' ),
			'newsletter_url' => __( 'Newsletter URL', 'soup-show-off-upcoming-posts' ),
		);
		foreach ( $labels as $key => $label ) {
			$id = esc_attr( $this->get_field_id( $key ) );
			$name = esc_attr( $this->get_field_name( $key ) );
			echo '<p><label for="' . $id . '">' . esc_html( $label ) . '</label> ';
			if ( in_array( $key, array( 'show_date', 'show_rss', 'show_newsletter' ), true ) ) {
				printf( '<input id="%s" name="%s" type="checkbox" value="on" %s />', $id, $name, checked( $instance[ $key ], 'on', false ) );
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
