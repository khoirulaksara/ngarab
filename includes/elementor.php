<?php
/**
 * Elementor Widget Integration for (ng)Arab
 *
 * Loaded only when Elementor is active and triggers 'elementor/widgets/register'.
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the (ng)Arab Elementor widget.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function ngarab_register_elementor_widget( $widgets_manager ) {
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return;
	}

	require_once NGARAB_PLUGIN_DIR . 'includes/class-ngarab-elementor-widget.php';
	$widgets_manager->register( new Ngarab_Elementor_Widget() );
}
