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
		'standard'    => __( 'Standard Parentheses (1)', 'ngarab' ),
		'ornate'      => __( 'Mushaf Ornate Brackets', 'ngarab' ),
		'end_of_ayah' => __( 'End-of-Ayah Rosette Symbol', 'ngarab' ),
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
 * Get the complete 61-glyph Arabic Honorifics Complete registry (CC BY 4.0).
 *
 * Maps human-friendly shortcodes (e.g. 'saw', 'swt', 'as', 'ra', 'rh', 'qas', 'hf', 'karam')
 * to their exact Unicode / PUA codepoints in ArabicHonorificsComplete-Regular.woff2.
 *
 * @return array<string, array<string, string>>
 */
function ngarab_get_honorific_symbols() {
	return array(
		// Allah.
		'swt'    => array( 'symbol' => "\u{FDFE}", 'label' => "Subhanahu wa Ta'ala (SWT)", 'group' => 'Allah' ),
		'azza'   => array( 'symbol' => "\u{FDFF}", 'label' => "'Azza wa Jalla", 'group' => 'Allah' ),
		'jj'     => array( 'symbol' => "\u{FDFB}", 'label' => 'Jalla Jalaluh', 'group' => 'Allah' ),
		'jwa'    => array( 'symbol' => "\u{E902}", 'label' => "Jalla wa 'Ala", 'group' => 'Allah' ),
		'twt'    => array( 'symbol' => "\u{FD4E}", 'label' => "Tabaraka wa Ta'ala", 'group' => 'Allah' ),
		'taala'  => array( 'symbol' => "\u{E905}", 'label' => "Ta'ala", 'group' => 'Allah' ),

		// Sallallahu.
		'saw'    => array( 'symbol' => "\u{FDFA}", 'label' => "Sallallahu 'alayhi wa sallam (SAW)", 'group' => 'Sallallahu' ),
		'saw2'   => array( 'symbol' => "\u{E909}", 'label' => "Sallallahu 'alayhi wa sallam (Square)", 'group' => 'Sallallahu' ),
		'sawa'   => array( 'symbol' => "\u{FD46}", 'label' => "Sallallahu 'alayhi wa 'ala alih", 'group' => 'Sallallahu' ),
		'sawas'  => array( 'symbol' => "\u{FD4C}", 'label' => "Sallallahu 'alayhi wa 'ala alihi wa sallam", 'group' => 'Sallallahu' ),

		// As-Salatu was-Salam.
		'sls'    => array( 'symbol' => "\u{FD4A}", 'label' => "'Alayhis salatu was salam", 'group' => 'As-Salam' ),
		'slsa'   => array( 'symbol' => "\u{E90B}", 'label' => "'Alayhas salatu was salam", 'group' => 'As-Salam' ),
		'slsal'  => array( 'symbol' => "\u{E90C}", 'label' => "'Alayhi wa 'ala alihis salatu was salam", 'group' => 'As-Salam' ),
		'slsm'   => array( 'symbol' => "\u{E90D}", 'label' => "'Alayhimus salatu was salam", 'group' => 'As-Salam' ),
		'slsma'  => array( 'symbol' => "\u{E90E}", 'label' => "'Alayhimas salatu was salam", 'group' => 'As-Salam' ),

		// As-Salam.
		'as'     => array( 'symbol' => "\u{FD47}", 'label' => "'Alayhis salam (AS)", 'group' => 'As-Salam' ),
		'asa'    => array( 'symbol' => "\u{FD4D}", 'label' => "'Alayhas salam (AS - Wanita)", 'group' => 'As-Salam' ),
		'asma'   => array( 'symbol' => "\u{FD49}", 'label' => "'Alayhimas salam (AS - Berdua)", 'group' => 'As-Salam' ),
		'asm'    => array( 'symbol' => "\u{FD48}", 'label' => "'Alayhimus salam (AS - Jamak)", 'group' => 'As-Salam' ),

		// Salawatullah.
		'sw'     => array( 'symbol' => "\u{E913}", 'label' => "Salawatullahi 'alayhi", 'group' => 'As-Salam' ),
		'swa'    => array( 'symbol' => "\u{E914}", 'label' => "Salawatullahi 'alayha", 'group' => 'As-Salam' ),
		'swma'   => array( 'symbol' => "\u{E916}", 'label' => "Salawatullahi 'alayhima", 'group' => 'As-Salam' ),
		'swm'    => array( 'symbol' => "\u{E915}", 'label' => "Salawatullahi 'alayhim", 'group' => 'As-Salam' ),

		// Radiyallahu.
		'ra'     => array( 'symbol' => "\u{FD41}", 'label' => "Radiyallahu 'anhu (RA)", 'group' => 'Radiyallahu' ),
		'raa'    => array( 'symbol' => "\u{FD42}", 'label' => "Radiyallahu 'anha (RA - Wanita)", 'group' => 'Radiyallahu' ),
		'rama'   => array( 'symbol' => "\u{FD44}", 'label' => "Radiyallahu 'anhuma (RA - Berdua)", 'group' => 'Radiyallahu' ),
		'ram'    => array( 'symbol' => "\u{FD43}", 'label' => "Radiyallahu 'anhum (RA - Jamak)", 'group' => 'Radiyallahu' ),
		'ran'    => array( 'symbol' => "\u{FD45}", 'label' => "Radiyallahu 'anhunna (RA - Jamak Wanita)", 'group' => 'Radiyallahu' ),
		'ridwan' => array( 'symbol' => "\u{E91C}", 'label' => "'Alayhim ridwanullah", 'group' => 'Radiyallahu' ),

		// Rahimahullah & Rahmatullah.
		'rh'     => array( 'symbol' => "\u{FD40}", 'label' => 'Rahimahullah (RH)', 'group' => 'Rahimahullah' ),
		'rha'    => array( 'symbol' => "\u{E91E}", 'label' => 'Rahimahallah (Wanita)', 'group' => 'Rahimahullah' ),
		'rhma'   => array( 'symbol' => "\u{E920}", 'label' => 'Rahimahumallah (Berdua)', 'group' => 'Rahimahullah' ),
		'rhm'    => array( 'symbol' => "\u{FD4F}", 'label' => 'Rahimahumullah (Jamak)', 'group' => 'Rahimahullah' ),
		'rhn'    => array( 'symbol' => "\u{E921}", 'label' => 'Rahimahunnallah (Jamak Wanita)', 'group' => 'Rahimahullah' ),
		'rm'     => array( 'symbol' => "\u{E922}", 'label' => "Rahmatullahi 'alayh", 'group' => 'Rahimahullah' ),
		'rma'    => array( 'symbol' => "\u{E923}", 'label' => "Rahmatullahi 'alayha", 'group' => 'Rahimahullah' ),
		'rmma'   => array( 'symbol' => "\u{E925}", 'label' => "Rahmatullahi 'alayhima", 'group' => 'Rahimahullah' ),
		'rmm'    => array( 'symbol' => "\u{E924}", 'label' => "Rahmatullahi 'alayhim", 'group' => 'Rahimahullah' ),
		'rmn'    => array( 'symbol' => "\u{E926}", 'label' => "Rahmatullahi 'alayhinna", 'group' => 'Rahimahullah' ),
		'arr'    => array( 'symbol' => "\u{E927}", 'label' => "'Alayhir rahmah", 'group' => 'Rahimahullah' ),
		'arra'   => array( 'symbol' => "\u{E928}", 'label' => "'Alayhar rahmah", 'group' => 'Rahimahullah' ),

		// Qaddasa / Quddisa.
		'qas'    => array( 'symbol' => "\u{E92A}", 'label' => 'Qaddasallahu sirrahu', 'group' => 'Qaddasallahu' ),
		'qasa'   => array( 'symbol' => "\u{E92B}", 'label' => 'Qaddasallahu sirraha', 'group' => 'Qaddasallahu' ),
		'qasma'  => array( 'symbol' => "\u{E92D}", 'label' => 'Qaddasallahu sirrahuma', 'group' => 'Qaddasallahu' ),
		'qasm'   => array( 'symbol' => "\u{E92C}", 'label' => 'Qaddasallahu sirrahum', 'group' => 'Qaddasallahu' ),
		'qs'     => array( 'symbol' => "\u{FD4B}", 'label' => 'Quddisa sirruhu', 'group' => 'Qaddasallahu' ),
		'qsma'   => array( 'symbol' => "\u{E92E}", 'label' => 'Quddisa sirrahuma', 'group' => 'Qaddasallahu' ),
		'qsm'    => array( 'symbol' => "\u{E92F}", 'label' => 'Quddisa sirrahum', 'group' => 'Qaddasallahu' ),
		'qsasr'  => array( 'symbol' => "\u{E930}", 'label' => 'Quddisat asraruhum', 'group' => 'Qaddasallahu' ),

		// Hafizahullah.
		'hf'     => array( 'symbol' => "\u{E931}", 'label' => 'Hafizahullah', 'group' => 'Hafizahullah' ),
		'hfa'    => array( 'symbol' => "\u{E932}", 'label' => 'Hafizahallah (Wanita)', 'group' => 'Hafizahullah' ),
		'hfma'   => array( 'symbol' => "\u{E933}", 'label' => 'Hafizahumallah (Berdua)', 'group' => 'Hafizahullah' ),
		'hfm'    => array( 'symbol' => "\u{E934}", 'label' => 'Hafizahumullah (Jamak)', 'group' => 'Hafizahullah' ),

		// Mixed & Scholars.
		'karam'  => array( 'symbol' => "\u{E937}", 'label' => 'Karamallahu wajhah', 'group' => 'Mixed' ),
		'nafa'   => array( 'symbol' => "\u{E938}", 'label' => "Nafa'anallahu bihi", 'group' => 'Mixed' ),
		'gafar'  => array( 'symbol' => "\u{E936}", 'label' => 'Gafarallahu lahu', 'group' => 'Mixed' ),
		'nawwar' => array( 'symbol' => "\u{E939}", 'label' => 'Nawwarallahu marqadahu', 'group' => 'Mixed' ),
		'taba'   => array( 'symbol' => "\u{E93B}", 'label' => 'Taba tharahu', 'group' => 'Mixed' ),
		'damat'  => array( 'symbol' => "\u{E93A}", 'label' => 'Damat barakatihim', 'group' => 'Mixed' ),
		'dama'   => array( 'symbol' => "\u{E93C}", 'label' => 'Dama zilluhu', 'group' => 'Mixed' ),
		'ajjal'  => array( 'symbol' => "\u{E935}", 'label' => "'Ajjalallahu farajah", 'group' => 'Mixed' ),
	);
}

/**
 * Resolve a short honorific alias (e.g. 'saw', 'qas', 'hf') to its glyph entry.
 *
 * @param string $code Short honorific alias.
 * @return array<string, string>|null
 */
function ngarab_get_honorific_by_code( $code ) {
	$key     = strtolower( trim( (string) $code ) );
	$symbols = ngarab_get_honorific_symbols();
	return isset( $symbols[ $key ] ) ? $symbols[ $key ] : null;
}

/**
 * Format honorific placeholders (e.g. {saw}, {qas}, {hf}) and raw calligraphic
 * honorific Unicode/PUA glyphs inside Arabic text without touching HTML tags.
 *
 * Allows seamless mixing of Arabic text (in LPMQ/Amiri/Scheherazade) with
 * ArabicHonorificsComplete calligraphic ligatures inside [ngarab]...[/ngarab].
 *
 * @param string $text Input HTML/text string.
 * @return string
 */
function ngarab_format_honorifics( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return (string) $text;
	}

	if ( false === strpos( $text, '{' ) && ! preg_match( '/[\x{E900}-\x{E93F}\x{FD40}-\x{FD4F}\x{FDF0}-\x{FDFF}]/u', $text ) ) {
		return $text;
	}

	$symbols = ngarab_get_honorific_symbols();

	$formatted = preg_replace_callback(
		'/(<span\b[^>]*\bngarab-honorific\b[^>]*>.*?<\/span>)|(<[^>]*>)|\{([a-z0-9]+)\}|([\x{E900}-\x{E93F}\x{FD40}-\x{FD4F}\x{FDF0}-\x{FDFF}])/isu',
		static function ( $matches ) use ( $symbols ) {
			if ( ! empty( $matches[1] ) ) {
				return $matches[1];
			}
			if ( ! empty( $matches[2] ) ) {
				return $matches[2];
			}
			if ( ! empty( $matches[3] ) ) {
				$key = strtolower( $matches[3] );
				if ( isset( $symbols[ $key ] ) ) {
					return sprintf(
						'<span class="ngarab-honorific" lang="ar" dir="rtl" title="%s">%s</span>',
						esc_attr( $symbols[ $key ]['label'] ),
						$symbols[ $key ]['symbol']
					);
				}
				return $matches[0];
			}
			if ( ! empty( $matches[4] ) ) {
				return '<span class="ngarab-honorific" lang="ar" dir="rtl">' . $matches[4] . '</span>';
			}
			return $matches[0];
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
