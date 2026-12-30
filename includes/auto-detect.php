<?php
/**
 * Auto-Detect Arabic Text (Zero-Shortcode Mode) for (ng)Arab
 *
 * When enabled in Settings, automatically wraps Arabic text runs inside post content
 * with (ng)Arab typography and RTL attributes without requiring shortcodes or blocks.
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Automatically wrap Arabic text runs in post content when enabled.
 *
 * @param string $content Post HTML content.
 * @return string Filtered HTML content.
 */
function ngarab_auto_detect_arabic_content( $content ) {
	if ( is_admin() || is_feed() || ! is_string( $content ) || '' === $content ) {
		return $content;
	}

	if ( ! (bool) get_option( 'ngarab_auto_detect', false ) ) {
		return $content;
	}

	// Quick check: bail early if there are no Arabic Unicode characters.
	if ( ! preg_match( '/\p{Arabic}/u', $content ) ) {
		return $content;
	}

	$font_key     = ngarab_sanitize_font_family( get_option( 'ngarab_font_family', ngarab_get_default_font() ) );
	$font_family  = ngarab_get_font_family( $font_key );
	$font_size    = ngarab_sanitize_font_size( get_option( 'ngarab_font_size', 24 ) );
	$mobile_size  = ngarab_sanitize_mobile_font_size( get_option( 'ngarab_mobile_font_size', 20 ) );
	$line_height  = ngarab_sanitize_line_height( get_option( 'ngarab_line_height', 45 ) );
	$convert_nums = (bool) get_option( 'ngarab_convert_numbers', true );
	$ayah_style   = ngarab_sanitize_ayah_style( get_option( 'ngarab_ayah_style', 'standard' ) );
	$found        = false;

	$inline_style = sprintf(
		'--ng-arab-font-family: %s; --ng-arab-font-size: %dpt; --ng-arab-mobile-font-size: %dpt; --ng-arab-line-height: %dpx;',
		$font_family,
		$font_size,
		$mobile_size,
		$line_height
	);

	// Pass 1: Detect standalone Arabic-only paragraphs (<p>...</p> with no Latin letters)
	// and style them as right-aligned RTL Arabic blocks.
	$content = preg_replace_callback(
		'/<p\b([^>]*)>(.*?)<\/p>/is',
		static function ( $matches ) use ( $inline_style, $convert_nums, $ayah_style, $font_key, &$found ) {
			$p_attrs = $matches[1];
			$p_inner = $matches[2];

			// Skip paragraphs already styled by (ng)Arab or containing code/pre/shortcodes.
			if ( preg_match( '/(arab-container|ngarab-auto-arab|<code\b|<pre\b)/i', $p_attrs . $p_inner ) ) {
				return $matches[0];
			}

			$plain = trim( html_entity_decode( strip_tags( $p_inner ), ENT_QUOTES, 'UTF-8' ) );
			if ( '' === $plain ) {
				return $matches[0];
			}

			// Must contain Arabic letters and NO Latin letters to be treated as a standalone Arabic paragraph.
			if ( ! preg_match( '/\p{Arabic}/u', $plain ) || preg_match( '/[A-Za-z]/', $plain ) ) {
				return $matches[0];
			}

			$found     = true;
			$formatted = $convert_nums ? ngarab_convert_arabic_numbers( $p_inner ) : $p_inner;
			$formatted = ngarab_format_ayah_markers( $formatted, $ayah_style, $font_key );
			$formatted = ngarab_format_honorifics( $formatted );

			return '<p class="ngarab-auto-arab-block" lang="ar" dir="rtl" style="' . esc_attr( $inline_style ) . '">' . $formatted . '</p>';
		},
		$content
	);

	// Pass 2: Split remaining HTML into tags vs text nodes and track protected container depth
	// so nested divs inside .arab-container, .arab-inline, .ngarab-honorific, code, pre, etc. are never re-wrapped.
	$parts = preg_split(
		'/(<[^>]+>)/s',
		$content,
		-1,
		PREG_SPLIT_DELIM_CAPTURE
	);

	if ( ! is_array( $parts ) ) {
		if ( $found ) {
			wp_enqueue_style( 'ngarab-style' );
			ngarab_enqueue_google_font( $font_key );
		}
		return $content;
	}

	// Match Arabic phrases (at least 4 Arabic characters/marks/spaces/punctuation/adjacent verse numbers).
	$arabic_pattern = '/(\p{Arabic}[\p{Arabic}\p{Mn}\p{Cf}\s\x{060C}\x{061B}\x{061F}\x{0660}-\x{0669}\x{FD3E}\x{FD3F}()0-9]{3,})/u';
	$skip_stack     = array();

	foreach ( $parts as $index => $segment ) {
		if ( '' === $segment ) {
			continue;
		}

		// Odd indices are HTML tags.
		if ( 1 === $index % 2 ) {
			// Closing tag.
			if ( preg_match( '/^<\/([a-z0-9]+)/i', $segment, $close_m ) ) {
				$close_tag = strtolower( $close_m[1] );
				if ( ! empty( $skip_stack ) && end( $skip_stack ) === $close_tag ) {
					array_pop( $skip_stack );
				}
				continue;
			}

			// Ignore self-closing tags and comments.
			if ( preg_match( '/\/>$/', $segment ) || 0 === strpos( $segment, '<!--' ) ) {
				continue;
			}

			// Opening tag.
			if ( preg_match( '/^<([a-z0-9]+)\b/i', $segment, $open_m ) ) {
				$open_tag = strtolower( $open_m[1] );
				if ( ! empty( $skip_stack ) ) {
					// Track nested same-tag depth while already inside a protected block.
					if ( end( $skip_stack ) === $open_tag ) {
						$skip_stack[] = $open_tag;
					}
				} elseif (
					in_array( $open_tag, array( 'script', 'style', 'code', 'pre', 'textarea' ), true ) ||
					preg_match( '/class=["\'][^"\']*(?:arab-container|ngarab-auto-arab|arab-inline|ngarab-honorific)[^"\']*["\']/i', $segment )
				) {
					$skip_stack[] = $open_tag;
				}
			}
			continue;
		}

		// Even indices are text nodes: skip if inside any protected container.
		if ( ! empty( $skip_stack ) || ! preg_match( '/\p{Arabic}/u', $segment ) ) {
			continue;
		}

		$replaced = preg_replace_callback(
			$arabic_pattern,
			static function ( $matches ) use ( $inline_style, $convert_nums, $ayah_style, $font_key, &$found ) {
				$found = true;
				$text  = $convert_nums ? ngarab_convert_arabic_numbers( $matches[1] ) : $matches[1];
				$text  = ngarab_format_ayah_markers( $text, $ayah_style, $font_key );
				$text  = ngarab_format_honorifics( $text );
				return '<span class="ngarab-auto-arab" lang="ar" dir="rtl" style="' . esc_attr( $inline_style ) . '">' . $text . '</span>';
			},
			$segment
		);

		if ( null !== $replaced ) {
			$parts[ $index ] = $replaced;
		}
	}

	if ( $found ) {
		wp_enqueue_style( 'ngarab-style' );
		ngarab_enqueue_google_font( $font_key );
		return implode( '', $parts );
	}

	return $content;
}
