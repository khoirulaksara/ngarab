<?php
/**
 * Shortcode Handler and Frontend Assets for (ng)Arab
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle the [ngarab] shortcode.
 *
 * @param array|string $atts    Shortcode attributes.
 * @param string|null  $content Shortcode content.
 * @return string Rendered HTML output.
 */
function ngarab_shortcode_handler( $atts, $content = null ) {
	$default_size    = ngarab_sanitize_font_size( get_option( 'ngarab_font_size', 24 ) );
	$default_mobile  = ngarab_sanitize_mobile_font_size( get_option( 'ngarab_mobile_font_size', 20 ) );
	$default_height  = ngarab_sanitize_line_height( get_option( 'ngarab_line_height', 45 ) );
	$default_font    = ngarab_sanitize_font_family( get_option( 'ngarab_font_family', ngarab_get_default_font() ) );
	$default_style   = ngarab_sanitize_style_preset( get_option( 'ngarab_default_style', 'default' ) );
	$default_ayah    = ngarab_sanitize_ayah_style( get_option( 'ngarab_ayah_style', 'standard' ) );
	$default_conv    = (bool) get_option( 'ngarab_convert_numbers', true );
	$default_readers = (bool) get_option( 'ngarab_reader_controls', false );

	$raw_atts = is_array( $atts ) ? $atts : array();

	$atts = shortcode_atts(
		array(
			'size'            => $default_size,
			'mobile_size'     => $default_mobile,
			'height'          => $default_height,
			'font'            => $default_font,
			'style'           => $default_style,
			'ayah_style'      => $default_ayah,
			'color'           => '',
			'trans'           => '', // Transliteration.
			'trj'             => '', // Translation.
			'tafsir'          => '', // Optional collapsible tafsir / notes.
			'tafsir_label'    => '', // Optional custom label for tafsir toggle.
			'audio'           => '', // Optional audio murottal URL.
			'sym'             => '', // Optional honorific shortcode alias (e.g. saw, swt, as, ra, rh, qas, hf).
			'inline'          => '0', // Inline span mode for embedding inside Latin text.
			'show_copy'       => '0', // Show Copy Button.
			'copy'            => '',  // Legacy alias for show_copy ("yes" / "1").
			'show_share'      => '0', // Show WhatsApp Share & Quote Card download.
			'tajweed_legend'  => '0', // Show Tajweed color legend.
			'reader_controls' => $default_readers ? '1' : '0', // Show interactive reader toolbar.
			'convert_num'     => $default_conv ? '1' : '0', // Convert standard numbers to Arabic.
			'align'           => 'right', // Text alignment: left, center, right.
		),
		$atts,
		'ngarab'
	);

	// Sanitize and normalize attributes.
	$font_key    = ! empty( $atts['font'] ) ? ngarab_sanitize_font_family( $atts['font'] ) : $default_font;
	$font_family = ngarab_get_font_family( $font_key );
	$font_size   = ! empty( $atts['size'] ) ? ngarab_sanitize_font_size( $atts['size'], $default_size ) : $default_size;
	$mobile_size = ! empty( $atts['mobile_size'] ) ? ngarab_sanitize_font_size( $atts['mobile_size'], $default_mobile ) : $default_mobile;
	$line_height = ! empty( $atts['height'] ) ? ngarab_sanitize_line_height( $atts['height'] ) : $default_height;
	$style_key   = ! empty( $atts['style'] ) ? ngarab_sanitize_style_preset( $atts['style'] ) : $default_style;
	$ayah_style  = ! empty( $atts['ayah_style'] ) ? ngarab_sanitize_ayah_style( $atts['ayah_style'] ) : $default_ayah;
	$color       = sanitize_hex_color( $atts['color'] );
	$align       = ngarab_sanitize_align( $atts['align'] );
	$audio_url   = '';
	if ( ! empty( $atts['audio'] ) ) {
		$raw_urls   = array_map( 'trim', explode( ',', (string) $atts['audio'] ) );
		$clean_urls = array_filter( array_map( 'esc_url', $raw_urls ) );
		$audio_url  = implode( ',', $clean_urls );
	}

	$show_copy       = '' !== (string) $atts['copy'] ? ngarab_is_truthy( $atts['copy'] ) : ngarab_is_truthy( $atts['show_copy'] );
	$show_share      = ngarab_is_truthy( $atts['show_share'] );
	$tajweed_legend  = ngarab_is_truthy( $atts['tajweed_legend'] );
	$reader_controls = ngarab_is_truthy( $atts['reader_controls'] );
	$convert_num     = ngarab_is_truthy( $atts['convert_num'] );
	$is_inline       = ngarab_is_truthy( $atts['inline'] );

	// Human-friendly honorific shortcut: [ngarab sym="saw"], [ngarab sym="qas"], [ngarab sym="hf"], etc.
	if ( ! empty( $atts['sym'] ) ) {
		$honorific = ngarab_get_honorific_by_code( $atts['sym'] );
		if ( $honorific ) {
			wp_enqueue_style( 'ngarab-style' );
			$sym_style = '';
			if ( ! empty( $color ) ) {
				$sym_style .= sprintf( 'color: %s;', $color );
			}
			if ( isset( $raw_atts['size'] ) && '' !== (string) $raw_atts['size'] ) {
				$sym_style .= sprintf( ' font-size: %dpt;', $font_size );
			}

			return sprintf(
				'<span class="arab-inline ngarab-honorific" lang="ar" dir="rtl" title="%s"%s>%s</span>',
				esc_attr( $honorific['label'] ),
				$sym_style ? ' style="' . esc_attr( trim( $sym_style ) ) . '"' : '',
				$honorific['symbol']
			);
		}
	}

	// Enqueue frontend CSS and the specific Google Font on demand.
	wp_enqueue_style( 'ngarab-style' );
	ngarab_enqueue_google_font( $font_key );

	$rendered_content = wp_kses_post( do_shortcode( (string) $content ) );
	if ( $convert_num ) {
		$rendered_content = ngarab_convert_arabic_numbers( $rendered_content );
	}
	$rendered_content = ngarab_format_ayah_markers( $rendered_content, $ayah_style, $font_key );
	$rendered_content = ngarab_format_honorifics( $rendered_content );

	// Inline Mode: renders a clean <span> aligned with surrounding Latin text.
	if ( $is_inline ) {
		$inline_style = sprintf( '--ng-arab-font-family: %s;', $font_family );
		if ( ! empty( $color ) ) {
			$inline_style .= sprintf( ' --ng-arab-color: %s;', $color );
		}
		if ( isset( $raw_atts['size'] ) && '' !== (string) $raw_atts['size'] ) {
			$inline_style .= sprintf( ' --ng-arab-inline-size: %dpt;', $font_size );
		}

		return sprintf(
			'<span class="arab-inline" lang="ar" dir="rtl" style="%s">%s</span>',
			esc_attr( $inline_style ),
			$rendered_content
		);
	}

	// Only enqueue frontend JS if an interactive control is enabled on this block.
	if ( $show_copy || $show_share || $reader_controls || ! empty( $audio_url ) ) {
		wp_enqueue_script( 'ngarab-script' );
	}

	$container_style = sprintf(
		'--ng-arab-font-family: %s; --ng-arab-font-size: %dpt; --ng-arab-mobile-font-size: %dpt; --ng-arab-line-height: %dpx; text-align: %s;',
		$font_family,
		$font_size,
		$mobile_size,
		$line_height,
		$align
	);

	if ( ! empty( $color ) ) {
		$container_style .= sprintf( ' --ng-arab-color: %s;', $color );
	}

	$plain_arabic = trim( wp_strip_all_tags( $rendered_content ) );
	$has_meta     = ! empty( $atts['trans'] ) || ! empty( $atts['trj'] );
	$has_tajweed  = ( false !== strpos( $rendered_content, 'ngarab-tj' ) );
	$tafsir_html  = ! empty( $atts['tafsir'] ) ? wp_kses_post( $atts['tafsir'] ) : '';
	$tafsir_label = ! empty( $atts['tafsir_label'] ) ? sanitize_text_field( $atts['tafsir_label'] ) : __( 'Read Tafsir / Notes', 'ngarab' );

	$container_classes = 'arab-container ngarab-style-' . $style_key;

	$output = sprintf(
		'<div class="%s" style="%s" data-font-size="%d" data-default-font-size="%d" data-default-mobile-size="%d" data-font-family="%s">',
		esc_attr( $container_classes ),
		esc_attr( $container_style ),
		(int) $font_size,
		(int) $font_size,
		(int) $mobile_size,
		esc_attr( $font_family )
	);

	// Optional Reader Controls toolbar (A-, Reset A, A+, Harakat toggle, Meta toggle).
	if ( $reader_controls ) {
		$output .= '<div class="ngarab-reader-bar" role="toolbar" aria-label="' . esc_attr__( 'Arabic reading controls', 'ngarab' ) . '">';
		$output .= '<div class="ngarab-zoom-group" role="group" aria-label="' . esc_attr__( 'Font size controls', 'ngarab' ) . '">';
		$output .= '<button type="button" class="ngarab-tool-btn ngarab-zoom-out" title="' . esc_attr__( 'Decrease font size', 'ngarab' ) . '" aria-label="' . esc_attr__( 'Decrease font size', 'ngarab' ) . '">A-</button>';
		$output .= '<button type="button" class="ngarab-tool-btn ngarab-zoom-reset" title="' . esc_attr__( 'Reset to default size', 'ngarab' ) . '" aria-label="' . esc_attr__( 'Reset to default size', 'ngarab' ) . '">A</button>';
		$output .= '<button type="button" class="ngarab-tool-btn ngarab-zoom-in" title="' . esc_attr__( 'Increase font size', 'ngarab' ) . '" aria-label="' . esc_attr__( 'Increase font size', 'ngarab' ) . '">A+</button>';
		$output .= '</div>';
		$output .= '<button type="button" class="ngarab-tool-btn ngarab-toggle-harakat" aria-pressed="false" title="' . esc_attr__( 'Toggle harakat (diacritics)', 'ngarab' ) . '">' . esc_html__( 'Harakat', 'ngarab' ) . '</button>';
		if ( $has_tajweed ) {
			$output .= '<button type="button" class="ngarab-tool-btn ngarab-toggle-tajweed is-active" aria-pressed="true" title="' . esc_attr__( 'Toggle Tajweed colors', 'ngarab' ) . '">' . esc_html__( 'Tajweed', 'ngarab' ) . '</button>';
		}
		if ( $has_meta ) {
			$output .= '<button type="button" class="ngarab-tool-btn ngarab-toggle-meta" aria-pressed="false" title="' . esc_attr__( 'Toggle translation', 'ngarab' ) . '">' . esc_html__( 'Translation', 'ngarab' ) . '</button>';
		}
		$output .= '</div>';
	}

	$output .= '<div class="arab" lang="ar" dir="rtl">' . $rendered_content . '</div>';

	// Optional Tajweed Color Legend.
	if ( $tajweed_legend ) {
		$output .= '<div class="ngarab-tajweed-legend" aria-label="' . esc_attr__( 'Tajweed color legend', 'ngarab' ) . '">';
		$output .= '<span class="ngarab-tj-key"><i class="ngarab-tj-dot ngarab-tj-ghunnah"></i>' . esc_html__( 'Ghunnah', 'ngarab' ) . '</span>';
		$output .= '<span class="ngarab-tj-key"><i class="ngarab-tj-dot ngarab-tj-ikhfa"></i>' . esc_html__( 'Ikhfa', 'ngarab' ) . '</span>';
		$output .= '<span class="ngarab-tj-key"><i class="ngarab-tj-dot ngarab-tj-idgham"></i>' . esc_html__( 'Idgham', 'ngarab' ) . '</span>';
		$output .= '<span class="ngarab-tj-key"><i class="ngarab-tj-dot ngarab-tj-iqlab"></i>' . esc_html__( 'Iqlab', 'ngarab' ) . '</span>';
		$output .= '<span class="ngarab-tj-key"><i class="ngarab-tj-dot ngarab-tj-qalqalah"></i>' . esc_html__( 'Qalqalah', 'ngarab' ) . '</span>';
		$output .= '<span class="ngarab-tj-key"><i class="ngarab-tj-dot ngarab-tj-madd"></i>' . esc_html__( 'Madd', 'ngarab' ) . '</span>';
		$output .= '</div>';
	}

	// Transliteration & Translation.
	if ( $has_meta ) {
		$output .= '<div class="arab-meta">';
		if ( ! empty( $atts['trans'] ) ) {
			$output .= '<span class="arab-trans">' . esc_html( $atts['trans'] ) . '</span>';
		}
		if ( ! empty( $atts['trj'] ) ) {
			$output .= '<div class="arab-trj">' . esc_html( $atts['trj'] ) . '</div>';
		}
		$output .= '</div>';
	}

	// Optional Collapsible Tafsir / Notes Accordion.
	if ( ! empty( $tafsir_html ) ) {
		$output .= '<details class="ngarab-tafsir">';
		$output .= '<summary class="ngarab-tafsir-summary">' . esc_html( $tafsir_label ) . '</summary>';
		$output .= '<div class="ngarab-tafsir-body">' . $tafsir_html . '</div>';
		$output .= '</details>';
	}

	// Action Bar (Audio, Copy, WhatsApp Share, Quote Card PNG) with inline SVG icons.
	if ( $show_copy || $show_share || ! empty( $audio_url ) ) {
		$icon_play  = '<svg class="ngarab-icon ngarab-icon-play" viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>';
		$icon_copy  = '<svg class="ngarab-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';
		$icon_wa    = '<svg class="ngarab-icon" viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.1.55 4.16 1.6 5.97L0 24l6.23-1.63a11.9 11.9 0 0 0 5.83 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.2-1.24-6.2-3.51-8.42zM12.07 21.8h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.7.97.99-3.61-.24-.37a9.86 9.86 0 0 1-1.52-5.24c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.82 9.82 0 0 1 2.89 7c0 5.46-4.44 9.83-9.91 9.83zm5.43-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>';
		$icon_image = '<svg class="ngarab-icon" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>';

		$output .= '<div class="ngarab-actions">';

		if ( ! empty( $audio_url ) ) {
			$output .= sprintf(
				'<button type="button" class="ngarab-action-btn ngarab-audio-btn" data-audio-url="%s" aria-pressed="false">%s<span class="ngarab-btn-label">%s</span></button>',
				esc_attr( $audio_url ),
				$icon_play,
				esc_html__( 'Listen', 'ngarab' )
			);
		}

		if ( $show_copy ) {
			$output .= sprintf(
				'<button type="button" class="ngarab-action-btn arab-copy-btn" data-clipboard-text="%s">%s<span class="ngarab-btn-label">%s</span></button>',
				esc_attr( $plain_arabic ),
				$icon_copy,
				esc_html__( 'Copy', 'ngarab' )
			);
		}

		if ( $show_share ) {
			$output .= sprintf(
				'<button type="button" class="ngarab-action-btn ngarab-wa-btn" data-arabic="%s" data-translation="%s">%s<span class="ngarab-btn-label">%s</span></button>',
				esc_attr( $plain_arabic ),
				esc_attr( $atts['trj'] ),
				$icon_wa,
				esc_html__( 'WhatsApp', 'ngarab' )
			);
			$output .= sprintf(
				'<button type="button" class="ngarab-action-btn ngarab-card-btn" data-arabic="%s" data-translation="%s">%s<span class="ngarab-btn-label">%s</span></button>',
				esc_attr( $plain_arabic ),
				esc_attr( $atts['trj'] ),
				$icon_image,
				esc_html__( 'Save Image', 'ngarab' )
			);
		}

		$output .= '</div>';
	}

	$output .= '</div>';

	return $output;
}

/**
 * Handle the companion [ngarab_sym] shortcode (safe to nest inside [ngarab]...[/ngarab]).
 *
 * Examples: [ngarab_sym code="saw"], [ngarab_sym saw], [ngarab_sym code="qas" color="#0d6e4e"].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string Rendered HTML output.
 */
function ngarab_sym_shortcode_handler( $atts ) {
	$raw_atts = is_array( $atts ) ? $atts : array();
	$code     = '';
	if ( ! empty( $raw_atts['code'] ) ) {
		$code = $raw_atts['code'];
	} elseif ( ! empty( $raw_atts['sym'] ) ) {
		$code = $raw_atts['sym'];
	} elseif ( isset( $raw_atts[0] ) && is_string( $raw_atts[0] ) ) {
		$code = $raw_atts[0];
	}

	$honorific = ngarab_get_honorific_by_code( $code );
	if ( ! $honorific ) {
		return '';
	}

	wp_enqueue_style( 'ngarab-style' );

	$sym_style = '';
	if ( ! empty( $raw_atts['color'] ) ) {
		$color = sanitize_hex_color( $raw_atts['color'] );
		if ( ! empty( $color ) ) {
			$sym_style .= sprintf( 'color: %s;', $color );
		}
	}
	if ( isset( $raw_atts['size'] ) && '' !== (string) $raw_atts['size'] ) {
		$sym_style .= sprintf( ' font-size: %dpt;', ngarab_sanitize_font_size( $raw_atts['size'], 24 ) );
	}

	return sprintf(
		'<span class="arab-inline ngarab-honorific" lang="ar" dir="rtl" title="%s"%s>%s</span>',
		esc_attr( $honorific['label'] ),
		$sym_style ? ' style="' . esc_attr( trim( $sym_style ) ) . '"' : '',
		$honorific['symbol']
	);
}

/**
 * Register frontend scripts and styles, and pre-enqueue CSS on singular pages using (ng)Arab.
 *
 * @return void
 */
function ngarab_frontend_assets() {
	wp_register_style(
		'ngarab-style',
		NGARAB_PLUGIN_URL . 'assets/css/wedak.css',
		array(),
		NGARAB_VERSION
	);

	// Sync global default font family into CSS variable so Gutenberg inline spans inherit user settings.
	$default_font_key    = ngarab_sanitize_font_family( get_option( 'ngarab_font_family', ngarab_get_default_font() ) );
	$default_font_family = ngarab_get_font_family( $default_font_key );
	wp_add_inline_style( 'ngarab-style', ':root { --ng-arab-font-family: ' . $default_font_family . '; }' );

	// Reuse WordPress core's built-in 'clipboard' handle instead of registering a duplicate.
	wp_register_script(
		'ngarab-script',
		NGARAB_PLUGIN_URL . 'assets/js/copy.js',
		array( 'clipboard' ),
		NGARAB_VERSION,
		true
	);

	wp_localize_script(
		'ngarab-script',
		'ngarab_copy_vars',
		array(
			'copied_text' => __( 'Copied!', 'ngarab' ),
			'play_text'   => __( 'Listen', 'ngarab' ),
			'pause_text'  => __( 'Pause', 'ngarab' ),
			'site_name'   => get_bloginfo( 'name' ),
			'card_theme'  => ngarab_sanitize_card_theme( get_option( 'ngarab_card_theme', 'parchment' ) ),
		)
	);

	// Pre-enqueue stylesheet in <head> when the current post uses the shortcode, block, or Gutenberg inline format.
	if ( is_singular() ) {
		$post = get_post();
		if ( $post instanceof WP_Post ) {
			$has_inline_format = ( false !== strpos( $post->post_content, 'arab-inline' ) );
			$has_honorific     = ( false !== strpos( $post->post_content, 'ngarab-honorific' ) );
			if (
				$has_inline_format ||
				$has_honorific ||
				has_shortcode( $post->post_content, 'ngarab' ) ||
				has_shortcode( $post->post_content, 'ngarab_sym' ) ||
				has_block( 'ngarab/ngarab-block', $post ) ||
				has_block( 'ngarab/main', $post )
			) {
				wp_enqueue_style( 'ngarab-style' );
				if ( $has_inline_format ) {
					ngarab_enqueue_google_font( $default_font_key );
				}
			}
		}
	}
}
