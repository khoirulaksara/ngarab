<?php
/**
 * Helper functions for (ng)Arab
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the default font key.
 *
 * @return string
 */
function ngarab_get_default_font() {
	return 'scheherazade';
}

/**
 * Get the available font stacks.
 *
 * @return array<string, string>
 */
function ngarab_get_font_stacks() {
	return array(
		'lpmq'          => "'LPMQ', serif",
		'amiri'         => "'Amiri', serif",
		'amiri-quran'   => "'Amiri Quran', 'Amiri', serif",
		'lateef'        => "'Lateef', cursive",
		'noto-nastaliq' => "'Noto Nastaliq Urdu', cursive",
		'scheherazade'  => "'Scheherazade New', serif",
	);
}

/**
 * Get available visual style presets.
 *
 * @return array<string, string>
 */
function ngarab_get_style_presets() {
	return array(
		'default' => __( 'Minimalist (Default)', 'ngarab' ),
		'mushaf'  => __( 'Mushaf Frame', 'ngarab' ),
		'callout' => __( 'Callout Accent', 'ngarab' ),
		'card'    => __( 'Clean Card (Dark-Mode Aware)', 'ngarab' ),
	);
}

/**
 * Sanitize visual style preset against the allowlist.
 *
 * @param mixed $value Raw style value.
 * @return string
 */
function ngarab_sanitize_style_preset( $value ) {
	$allowed = array_keys( ngarab_get_style_presets() );
	$value   = is_string( $value ) ? strtolower( trim( $value ) ) : '';
	return in_array( $value, $allowed, true ) ? $value : 'default';
}

/**
 * Get Google Font query parameter mapping per font key.
 *
 * Local fonts (such as LPMQ) are omitted because they do not require external requests.
 *
 * @return array<string, string>
 */
function ngarab_get_google_font_families() {
	return array(
		'amiri'         => 'Amiri:wght@400;700',
		'amiri-quran'   => 'Amiri+Quran',
		'lateef'        => 'Lateef:wght@400;700',
		'noto-nastaliq' => 'Noto+Nastaliq+Urdu:wght@400;700',
		'scheherazade'  => 'Scheherazade+New:wght@400;700',
	);
}

/**
 * Build a Google Fonts stylesheet URL for one or more font keys.
 *
 * @param string|array $font_keys       Font key or array of font keys. Pass 'all' for all Google Fonts.
 * @param bool         $include_ui_font Whether to include the admin UI font (Outfit).
 * @return string Empty string if no Google Font is required.
 */
function ngarab_get_google_fonts_url( $font_keys = 'all', $include_ui_font = false ) {
	$google_fonts = ngarab_get_google_font_families();
	$families     = array();

	if ( 'all' === $font_keys ) {
		$families = array_values( $google_fonts );
	} else {
		$keys = is_array( $font_keys ) ? $font_keys : array( $font_keys );
		foreach ( $keys as $key ) {
			if ( isset( $google_fonts[ $key ] ) ) {
				$families[] = $google_fonts[ $key ];
			}
		}
	}

	if ( $include_ui_font ) {
		$families[] = 'Outfit:wght@400;500;600;700';
	}

	$families = array_unique( $families );
	if ( empty( $families ) ) {
		return '';
	}

	$query = implode( '&family=', $families );
	return 'https://fonts.googleapis.com/css2?family=' . $query . '&display=swap';
}

/**
 * Enqueue the Google Font stylesheet for a specific font key on demand.
 *
 * @param string $font_key Font key (e.g. 'amiri', 'lpmq').
 * @return void
 */
function ngarab_enqueue_google_font( $font_key ) {
	$url = ngarab_get_google_fonts_url( $font_key );
	if ( empty( $url ) ) {
		return;
	}

	$handle = 'ngarab-gfont-' . sanitize_key( $font_key );
	if ( ! wp_style_is( $handle, 'enqueued' ) ) {
		wp_enqueue_style( $handle, $url, array(), null );
	}
}

/**
 * Get font family CSS stack by key.
 *
 * @param string $key Font key.
 * @return string
 */
function ngarab_get_font_family( $key ) {
	$stacks = ngarab_get_font_stacks();
	if ( isset( $stacks[ $key ] ) ) {
		return $stacks[ $key ];
	}

	$default_key = ngarab_get_default_font();
	return $stacks[ $default_key ];
}

/**
 * Sanitize font family key against the allowlist.
 *
 * @param mixed $value Raw font key.
 * @return string
 */
function ngarab_sanitize_font_family( $value ) {
	$valid_fonts = array_keys( ngarab_get_font_stacks() );
	return in_array( $value, $valid_fonts, true ) ? $value : ngarab_get_default_font();
}

/**
 * Sanitize font size (pt) within a safe range.
 *
 * @param mixed $value   Raw font size.
 * @param int   $default Fallback font size.
 * @return int
 */
function ngarab_sanitize_font_size( $value, $default = 24 ) {
	$size = absint( $value );
	if ( $size < 8 || $size > 120 ) {
		return $default;
	}
	return $size;
}

/**
 * Sanitize mobile font size (pt) within a safe range.
 *
 * @param mixed $value Raw mobile font size.
 * @return int
 */
function ngarab_sanitize_mobile_font_size( $value ) {
	return ngarab_sanitize_font_size( $value, 20 );
}

/**
 * Sanitize line height (px) within a safe range.
 *
 * @param mixed $value Raw line height.
 * @return int
 */
function ngarab_sanitize_line_height( $value ) {
	$height = absint( $value );
	if ( $height < 12 || $height > 200 ) {
		return 45;
	}
	return $height;
}

/**
 * Sanitize text alignment against the allowlist.
 *
 * @param mixed $value Raw alignment value.
 * @return string
 */
function ngarab_sanitize_align( $value ) {
	$allowed = array( 'left', 'center', 'right' );
	$value   = is_string( $value ) ? strtolower( trim( $value ) ) : '';
	return in_array( $value, $allowed, true ) ? $value : 'right';
}

/**
 * Parse a truthy shortcode/attribute flag.
 *
 * @param mixed $value Raw attribute value.
 * @return bool
 */
function ngarab_is_truthy( $value ) {
	if ( is_bool( $value ) ) {
		return $value;
	}
	return in_array( strtolower( trim( (string) $value ) ), array( '1', 'true', 'yes', 'on' ), true );
}

/**
 * Get available Ayah number ornament styles.
 *
 * @return array<string, string>
 */
function ngarab_get_ayah_styles() {
	return array(
		'standard'    => __( 'Standard Parentheses — (١)', 'ngarab' ),
		'ornate'      => __( 'Mushaf Ornate Brackets — ﴿١﴾', 'ngarab' ),
		'end_of_ayah' => __( 'End-of-Ayah Symbol — ۝١', 'ngarab' ),
	);
}

/**
 * Sanitize Ayah ornament style against the allowlist.
 *
 * @param mixed $value Raw ayah style value.
 * @return string
 */
function ngarab_sanitize_ayah_style( $value ) {
	$allowed = array_keys( ngarab_get_ayah_styles() );
	$value   = is_string( $value ) ? strtolower( trim( $value ) ) : '';
	return in_array( $value, $allowed, true ) ? $value : 'standard';
}

/**
 * Get available Quote Card PNG themes.
 *
 * @return array<string, string>
 */
function ngarab_get_card_themes() {
	return array(
		'parchment' => __( 'Warm Parchment & Gold (Light)', 'ngarab' ),
		'emerald'   => __( 'Emerald Classic (Islamic Green)', 'ngarab' ),
		'midnight'  => __( 'Midnight Gold (Dark Elegant)', 'ngarab' ),
	);
}

/**
 * Sanitize Quote Card PNG theme against the allowlist.
 *
 * @param mixed $value Raw theme key.
 * @return string
 */
function ngarab_sanitize_card_theme( $value ) {
	$allowed = array_keys( ngarab_get_card_themes() );
	$value   = is_string( $value ) ? strtolower( trim( $value ) ) : '';
	return in_array( $value, $allowed, true ) ? $value : 'parchment';
}

/**
 * Format parenthesized verse numbers like (1) or (١) with Mushaf ornaments outside HTML tags.
 *
 * For LPMQ Isep Misbah, Arabic numerals already include native Mushaf ornamentation, so extra
 * ornate brackets or end-of-ayah symbols are omitted to prevent double decoration.
 *
 * @param string $text     Input HTML/text string.
 * @param string $style    Ornament style: 'standard', 'ornate', or 'end_of_ayah'.
 * @param string $font_key Active font key (e.g. 'lpmq', 'amiri').
 * @return string
 */
function ngarab_format_ayah_markers( $text, $style = 'standard', $font_key = '' ) {
	$style = ngarab_sanitize_ayah_style( $style );
	if ( 'standard' === $style || ! is_string( $text ) || '' === $text ) {
		return (string) $text;
	}

	$is_lpmq = ( 'lpmq' === $font_key );

	$formatted = preg_replace_callback(
		'/(<[^>]*>)|\(\s*([0-9\x{0660}-\x{0669}]+)\s*\)/u',
		static function ( $matches ) use ( $style, $is_lpmq ) {
			if ( ! empty( $matches[1] ) ) {
				return $matches[1];
			}

			$num = $matches[2];
			if ( $is_lpmq ) {
				return '<span class="ngarab-ayah-mark ngarab-ayah-lpmq">' . $num . '</span>';
			}

			if ( 'ornate' === $style ) {
				return '<span class="ngarab-ayah-mark">﴿' . $num . '﴾</span>';
			}

			return '<span class="ngarab-ayah-mark">۝' . $num . '</span>';
		},
		$text
	);

	return null !== $formatted ? $formatted : $text;
}

/**
 * Convert standard numbers (0-9) to Arabic numerals (٠-٩) while preserving HTML tags and entities.
 *
 * @param string $text Input HTML/text string.
 * @return string
 */
function ngarab_convert_arabic_numbers( $text ) {
	if ( ! is_string( $text ) || '' === $text || ! preg_match( '/\d/', $text ) ) {
		return (string) $text;
	}

	static $arabic_map = array(
		'0' => '٠',
		'1' => '١',
		'2' => '٢',
		'3' => '٣',
		'4' => '٤',
		'5' => '٥',
		'6' => '٦',
		'7' => '٧',
		'8' => '٨',
		'9' => '٩',
	);

	// Group 1: HTML tags <...> or Entities &...;
	// Group 2: Western digits 0-9.
	$converted = preg_replace_callback(
		'/(<[^>]*>|&[#a-z0-9]+;)|(\d)/i',
		static function ( $matches ) use ( $arabic_map ) {
			if ( ! empty( $matches[1] ) ) {
				return $matches[1];
			}

			return $arabic_map[ $matches[2] ];
		},
		$text
	);

	return null !== $converted ? $converted : $text;
}
