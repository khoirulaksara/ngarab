<?php
/**
 * Gutenberg Block Registration for (ng)Arab
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Gutenberg block and legacy block fallback.
 *
 * @return void
 */
function ngarab_register_block() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	// Register Block Script.
	wp_register_script(
		'ngarab-block-js',
		NGARAB_PLUGIN_URL . 'assets/js/block.js',
		array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-api-fetch', 'wp-rich-text' ),
		NGARAB_VERSION,
		true
	);

	$default_convert_num     = (bool) get_option( 'ngarab_convert_numbers', true );
	$default_reader_controls = (bool) get_option( 'ngarab_reader_controls', false );

	$lang_options = array();
	foreach ( ngarab_get_quran_languages() as $lang_key => $lang_info ) {
		$lang_options[] = array(
			'value' => $lang_key,
			'label' => $lang_info['label'],
		);
	}

	$reciter_options = array();
	foreach ( ngarab_get_quran_reciters() as $reciter_key => $reciter_label ) {
		$reciter_options[] = array(
			'value' => $reciter_key,
			'label' => $reciter_label,
		);
	}

	$honorific_list = array();
	foreach ( ngarab_get_honorific_symbols() as $sym_code => $sym_info ) {
		$honorific_list[] = array(
			'code'   => $sym_code,
			'symbol' => $sym_info['symbol'],
			'label'  => $sym_info['label'],
			'group'  => $sym_info['group'],
		);
	}

	// Pass saved global defaults and 114 Surah list to the block editor.
	wp_localize_script(
		'ngarab-block-js',
		'ngarabBlockDefaults',
		array(
			'defaultFont'           => ngarab_sanitize_font_family( get_option( 'ngarab_font_family', ngarab_get_default_font() ) ),
			'defaultStyle'          => ngarab_sanitize_style_preset( get_option( 'ngarab_default_style', 'default' ) ),
			'defaultAyahStyle'      => ngarab_sanitize_ayah_style( get_option( 'ngarab_ayah_style', 'standard' ) ),
			'defaultFontSize'       => ngarab_sanitize_font_size( get_option( 'ngarab_font_size', 24 ) ),
			'defaultMobileFontSize' => ngarab_sanitize_mobile_font_size( get_option( 'ngarab_mobile_font_size', 20 ) ),
			'defaultLineHeight'     => ngarab_sanitize_line_height( get_option( 'ngarab_line_height', 45 ) ),
			'defaultConvertNum'     => $default_convert_num,
			'defaultReaderControls' => $default_reader_controls,
			'surahOptions'          => ngarab_get_surah_options(),
			'languageOptions'       => $lang_options,
			'reciterOptions'        => $reciter_options,
			'honorificSymbols'      => $honorific_list,
		)
	);

	// Register Google Fonts for the Block Editor canvas (including iframed editor).
	$editor_style_deps = array();
	$google_fonts_url  = ngarab_get_google_fonts_url( 'all' );
	if ( ! empty( $google_fonts_url ) ) {
		wp_register_style(
			'ngarab-block-google-fonts',
			$google_fonts_url,
			array(),
			null
		);
		$editor_style_deps[] = 'ngarab-block-google-fonts';
	}

	// Register Block Style for Editor.
	wp_register_style(
		'ngarab-block-editor-style',
		NGARAB_PLUGIN_URL . 'assets/css/wedak.css',
		$editor_style_deps,
		NGARAB_VERSION
	);

	// Add script translations.
	wp_set_script_translations( 'ngarab-block-js', 'ngarab', NGARAB_PLUGIN_DIR . 'languages' );

	$attributes = array(
		'arabText'       => array(
			'type'    => 'string',
			'default' => '',
		),
		'font'           => array(
			'type'    => 'string',
			'default' => '',
		),
		'stylePreset'    => array(
			'type'    => 'string',
			'default' => '',
		),
		'ayahStyle'      => array(
			'type'    => 'string',
			'default' => '',
		),
		'color'          => array(
			'type'    => 'string',
			'default' => '',
		),
		'fontSize'       => array(
			'type'    => 'number',
			'default' => 0,
		),
		'mobileFontSize' => array(
			'type'    => 'number',
			'default' => 0,
		),
		'lineHeight'     => array(
			'type'    => 'number',
			'default' => 0,
		),
		'trans'          => array(
			'type'    => 'string',
			'default' => '',
		),
		'trj'               => array(
			'type'    => 'string',
			'default' => '',
		),
		'tafsir'            => array(
			'type'    => 'string',
			'default' => '',
		),
		'tafsirLabel'       => array(
			'type'    => 'string',
			'default' => '',
		),
		'audioUrl'       => array(
			'type'    => 'string',
			'default' => '',
		),
		'showCopy'       => array(
			'type'    => 'boolean',
			'default' => false,
		),
		'showShare'         => array(
			'type'    => 'boolean',
			'default' => false,
		),
		'showTajweedLegend' => array(
			'type'    => 'boolean',
			'default' => false,
		),
		'readerControls' => array(
			'type'    => 'boolean',
			'default' => $default_reader_controls,
		),
		'convertNum'     => array(
			'type'    => 'boolean',
			'default' => $default_convert_num,
		),
		'align'          => array(
			'type'    => 'string',
			'default' => 'right',
		),
	);

	// Register Block Type (API v3 for iframe editor compatibility).
	register_block_type(
		'ngarab/ngarab-block',
		array(
			'api_version'     => 3,
			'editor_script'   => 'ngarab-block-js',
			'editor_style'    => 'ngarab-block-editor-style',
			'attributes'      => $attributes,
			'render_callback' => 'ngarab_block_render_callback',
		)
	);

	// Register server-side render fallback for legacy 'ngarab/main' block.
	register_block_type(
		'ngarab/main',
		array(
			'api_version'     => 3,
			'attributes'      => $attributes,
			'render_callback' => 'ngarab_block_render_callback',
		)
	);
}

/**
 * Render callback for the Gutenberg block.
 *
 * @param array  $attributes Block attributes.
 * @param string $content    Block inner content (unused for dynamic block).
 * @return string Rendered HTML.
 */
function ngarab_block_render_callback( $attributes, $content = '' ) {
	$default_convert_num     = (bool) get_option( 'ngarab_convert_numbers', true );
	$default_reader_controls = (bool) get_option( 'ngarab_reader_controls', false );

	// Map Gutenberg attributes to shortcode attributes safely.
	$atts = array(
		'font'            => isset( $attributes['font'] ) ? $attributes['font'] : '',
		'style'           => isset( $attributes['stylePreset'] ) ? $attributes['stylePreset'] : '',
		'ayah_style'      => isset( $attributes['ayahStyle'] ) ? $attributes['ayahStyle'] : '',
		'color'           => isset( $attributes['color'] ) ? $attributes['color'] : '',
		'size'            => ! empty( $attributes['fontSize'] ) ? (int) $attributes['fontSize'] : '',
		'mobile_size'     => ! empty( $attributes['mobileFontSize'] ) ? (int) $attributes['mobileFontSize'] : '',
		'height'          => ! empty( $attributes['lineHeight'] ) ? (int) $attributes['lineHeight'] : '',
		'trans'           => isset( $attributes['trans'] ) ? $attributes['trans'] : '',
		'trj'             => isset( $attributes['trj'] ) ? $attributes['trj'] : '',
		'tafsir'          => isset( $attributes['tafsir'] ) ? $attributes['tafsir'] : '',
		'tafsir_label'    => isset( $attributes['tafsirLabel'] ) ? $attributes['tafsirLabel'] : '',
		'audio'           => isset( $attributes['audioUrl'] ) ? $attributes['audioUrl'] : '',
		'show_copy'       => ! empty( $attributes['showCopy'] ) ? '1' : '0',
		'show_share'      => ! empty( $attributes['showShare'] ) ? '1' : '0',
		'tajweed_legend'  => ! empty( $attributes['showTajweedLegend'] ) ? '1' : '0',
		'reader_controls' => ( isset( $attributes['readerControls'] ) ? (bool) $attributes['readerControls'] : $default_reader_controls ) ? '1' : '0',
		'convert_num'     => ( isset( $attributes['convertNum'] ) ? (bool) $attributes['convertNum'] : $default_convert_num ) ? '1' : '0',
		'align'           => isset( $attributes['align'] ) ? $attributes['align'] : 'right',
	);

	$arab_text = isset( $attributes['arabText'] ) ? $attributes['arabText'] : '';

	// Reuse the shortcode handler for consistency.
	return ngarab_shortcode_handler( $atts, $arab_text );
}
