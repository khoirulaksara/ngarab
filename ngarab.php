<?php
/**
 * Plugin Name: (ng)Arab
 * Plugin URI: https://github.com/khoirulaksara/ngarab
 * Description: Display Quranic verses, Hadiths, and Arabic text in WordPress with beautiful typography and professional Arabic fonts.
 * Version: 3.7.1
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Khoirul Aksara
 * Author URI: https://log.serat.us
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ngarab
 *
 * @package Ngarab
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'NGARAB_VERSION' ) ) {
	define( 'NGARAB_VERSION', '3.7.1' );
}

if ( ! defined( 'NGARAB_PLUGIN_FILE' ) ) {
	define( 'NGARAB_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'NGARAB_PLUGIN_DIR' ) ) {
	define( 'NGARAB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'NGARAB_PLUGIN_URL' ) ) {
	define( 'NGARAB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}

// Include modular files.
require_once NGARAB_PLUGIN_DIR . 'includes/helpers.php';
require_once NGARAB_PLUGIN_DIR . 'includes/shortcode.php';
require_once NGARAB_PLUGIN_DIR . 'includes/block.php';
require_once NGARAB_PLUGIN_DIR . 'includes/quran-api.php';
require_once NGARAB_PLUGIN_DIR . 'includes/auto-detect.php';
require_once NGARAB_PLUGIN_DIR . 'includes/elementor.php';

if ( is_admin() ) {
	require_once NGARAB_PLUGIN_DIR . 'includes/admin.php';

	// Admin Hooks.
	add_action( 'admin_init', 'ngarab_register_settings' );
	add_action( 'admin_init', 'ngarab_add_tinymce_button' );
	add_action( 'admin_init', 'ngarab_handle_review_notice_action' );
	add_action( 'admin_menu', 'ngarab_admin_menu' );
	add_action( 'admin_notices', 'ngarab_maybe_show_review_notice' );
	add_action( 'admin_enqueue_scripts', 'ngarab_admin_assets' );
	add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'ngarab_add_settings_link' );
}

// Shortcode & Frontend Hooks.
add_shortcode( 'ngarab', 'ngarab_shortcode_handler' );
add_shortcode( 'ngarab_sym', 'ngarab_sym_shortcode_handler' );
add_action( 'wp_enqueue_scripts', 'ngarab_frontend_assets' );
add_filter( 'the_content', 'ngarab_auto_detect_arabic_content', 20 );

// Block & REST API Hooks.
add_action( 'init', 'ngarab_register_block' );
add_action( 'rest_api_init', 'ngarab_register_quran_rest_route' );

// Elementor Integration (only fires when Elementor is active).
add_action( 'elementor/widgets/register', 'ngarab_register_elementor_widget' );

/**
 * Add Settings link to plugin action links.
 *
 * @param array $links Existing plugin action links.
 * @return array Modified plugin action links.
 */
function ngarab_add_settings_link( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=ngarab' ) ),
		esc_html__( 'Settings', 'ngarab' )
	);
	array_unshift( $links, $settings_link );
	return $links;
}
