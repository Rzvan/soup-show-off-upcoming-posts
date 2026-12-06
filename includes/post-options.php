<?php
/** SOUP per-post visibility. @package SOUP */
defined( 'ABSPATH' ) || exit;
function soup_add_visibility_box( $type ) {
	if ( isset( soup_post_types()[ $type ] ) ) {
		add_meta_box( 'soup-visibility', __( 'Upcoming Posts (SOUP)', 'soup-show-off-upcoming-posts' ), 'soup_visibility_box', $type, 'side' );
	}
}
add_action( 'add_meta_boxes', 'soup_add_visibility_box' );
function soup_visibility_box( $post ) {
	wp_nonce_field( 'soup_visibility_save', 'soup_visibility_nonce' );
	echo '<label><input type="checkbox" name="soup_hidden" value="1" ' . checked( get_post_meta( $post->ID, '_soup_hidden', true ), '1', false ) . '> ' . esc_html__( 'Hide this post from upcoming posts lists', 'soup-show-off-upcoming-posts' ) . '</label>';
}
function soup_save_visibility( $id ) {
	if ( ! isset( $_POST['soup_visibility_nonce'] ) || ! is_string( $_POST['soup_visibility_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['soup_visibility_nonce'] ) ), 'soup_visibility_save' ) || wp_is_post_autosave( $id ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	if ( isset( $_POST['soup_hidden'] ) && '1' === $_POST['soup_hidden'] ) { update_post_meta( $id, '_soup_hidden', '1' ); }
	else { delete_post_meta( $id, '_soup_hidden' ); }
}
add_action( 'save_post', 'soup_save_visibility' );
