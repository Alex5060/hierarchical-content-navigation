<?php
/**
 * Plugin Name:       Hierarchical Content Navigation
 * Plugin URI:        https://github.com/Alex5060/hierarchical-content-navigation
 * Description:       Adds configurable two-level navigation for hierarchical WordPress taxonomy archives.
 * Version:           1.0.1
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Alex5060
 * Author URI:        https://github.com/Alex5060
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hierarchical-content-navigation
 * Domain Path:       /languages
 *
 * @package HierarchicalContentNavigation
 */

defined( 'ABSPATH' ) || exit;

define( 'HICONAV_VERSION', '1.0.1' );
define( 'HICONAV_PLUGIN_FILE', __FILE__ );
define( 'HICONAV_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'HICONAV_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Registers the public stylesheet.
 *
 * The stylesheet is only enqueued when the navigation is rendered, so pages
 * without the shortcode do not load it.
 */
function hierarchical_content_navigation_register_assets() {
	wp_register_style(
		'hierarchical-content-navigation',
		HICONAV_PLUGIN_URL . 'assets/css/hierarchical-content-navigation.css',
		array(),
		HICONAV_VERSION
	);
}

add_action(
	'wp_enqueue_scripts',
	'hierarchical_content_navigation_register_assets'
);

require_once HICONAV_PLUGIN_PATH . 'includes/navigation.php';

add_shortcode(
	'hierarchical_content_navigation',
	'hierarchical_content_navigation_shortcode'
);
