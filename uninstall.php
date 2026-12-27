<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When the plugin is deleted from the WordPress dashboard, this file is run.
 * This is the place to clean up all data stored by the plugin.
 *
 * @link       https://github.com/khoirulaksara/ngarab
 * @since      3.0.0
 *
 * @package    Ngarab
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * List of options to delete.
 */
$ngarab_options = array(
	'ngarab_font_size',
	'ngarab_mobile_font_size',
	'ngarab_line_height',
	'ngarab_font_family',
	'ngarab_default_style',
	'ngarab_ayah_style',
	'ngarab_card_theme',
	'ngarab_convert_numbers',
	'ngarab_reader_controls',
	'ngarab_auto_detect',
	'ngarab_installed_at',
);

foreach ( $ngarab_options as $ngarab_option_name ) {
	delete_option( $ngarab_option_name );
}

// Clean up user meta for review notice state.
delete_metadata( 'user', 0, 'ngarab_review_dismissed', '', true );
delete_metadata( 'user', 0, 'ngarab_review_snooze_until', '', true );

// Clean up cached Quran verse transients.
global $wpdb;
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_ngarab_quran_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_ngarab_quran_' ) . '%'
	)
);
