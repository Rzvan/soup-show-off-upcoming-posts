<?php
/**
 * Plugin Name: SOUP - Show Off Upcoming Posts
 * Plugin URI: https://github.com/theukedge/soup-show-off-upcoming-posts
 * Description: Displays your upcoming posts to tease your readers
 * Version: 2.5
 * Author: Dave Clements
 * Author URI: https://www.theukedge.com
 * License: GPLv2
 * Text Domain: soup-show-off-upcoming-posts
 * Requires at least: 5.2
 * Requires PHP: 7.4
 *
 * @package SOUP
 * @copyright Copyright 2016 Dave Clements
 * Distributed under the GNU General Public License, version 2.
 * Provided without warranty; see the original LICENSE file.
 */
defined( 'ABSPATH' ) || exit;
if ( ! defined( 'SOUP_PLUGIN_DIR' ) ) {
	define( 'SOUP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'SOUP_PLUGIN_URL' ) ) {
	define( 'SOUP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}
require_once SOUP_PLUGIN_DIR . 'includes/query.php';
require_once SOUP_PLUGIN_DIR . 'includes/renderer.php';
require_once SOUP_PLUGIN_DIR . 'includes/shortcode.php';
require_once SOUP_PLUGIN_DIR . 'includes/post-options.php';
require_once SOUP_PLUGIN_DIR . 'includes/widget.php';
