<?php
/**
 * Plugin Name:       Hierarchical Content Navigation
 * Plugin URI:        https://github.com/Alex5060/hierarchical-content-navigation
 * Description:       Adds configurable two-level navigation for hierarchical WordPress taxonomy archives.
 * Version:           1.0.0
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

define( 'HCN_VERSION', '1.0.0' );
define( 'HCN_PLUGIN_FILE', __FILE__ );
define( 'HCN_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'HCN_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Enqueues the public stylesheet.
 */
function hierarchical_content_navigation_enqueue_assets() {
	wp_enqueue_style(
		'hierarchical-content-navigation',
		HCN_PLUGIN_URL . 'assets/css/hierarchical-content-navigation.css',
		array(),
		HCN_VERSION
	);
}

add_action(
	'wp_enqueue_scripts',
	'hierarchical_content_navigation_enqueue_assets'
);

require_once HCN_PLUGIN_PATH . 'includes/navigation.php';

add_shortcode(
	'hierarchical_content_navigation',
	'hierarchical_content_navigation_shortcode'
);
