<?php
/**
 * Admin Settings and Assets for (ng)Arab
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register settings and sanitization callbacks.
 *
 * @return void
 */
function ngarab_register_settings() {
	register_setting(
		'ngarab_settings_group',
		'ngarab_font_size',
		array(
			'type'              => 'integer',
			'default'           => 24,
			'sanitize_callback' => 'ngarab_sanitize_font_size',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_mobile_font_size',
		array(
			'type'              => 'integer',
			'default'           => 20,
			'sanitize_callback' => 'ngarab_sanitize_mobile_font_size',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_line_height',
		array(
			'type'              => 'integer',
			'default'           => 45,
			'sanitize_callback' => 'ngarab_sanitize_line_height',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_font_family',
		array(
			'type'              => 'string',
			'default'           => ngarab_get_default_font(),
			'sanitize_callback' => 'ngarab_sanitize_font_family',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_default_style',
		array(
			'type'              => 'string',
			'default'           => 'default',
			'sanitize_callback' => 'ngarab_sanitize_style_preset',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_ayah_style',
		array(
			'type'              => 'string',
			'default'           => 'standard',
			'sanitize_callback' => 'ngarab_sanitize_ayah_style',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_card_theme',
		array(
			'type'              => 'string',
			'default'           => 'parchment',
			'sanitize_callback' => 'ngarab_sanitize_card_theme',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_convert_numbers',
		array(
			'type'              => 'boolean',
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_reader_controls',
		array(
			'type'              => 'boolean',
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);

	register_setting(
		'ngarab_settings_group',
		'ngarab_auto_detect',
		array(
			'type'              => 'boolean',
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
}

/**
 * Render the plugin settings page.
 *
 * @return void
 */
function ngarab_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$avatar          = 'https://github.com/khoirulaksara.png';
	$author_name     = 'Khoirul Aksara';
	$current_font    = ngarab_sanitize_font_family( get_option( 'ngarab_font_family', ngarab_get_default_font() ) );
	$current_style   = ngarab_sanitize_style_preset( get_option( 'ngarab_default_style', 'default' ) );
	$current_ayah    = ngarab_sanitize_ayah_style( get_option( 'ngarab_ayah_style', 'standard' ) );
	$current_card    = ngarab_sanitize_card_theme( get_option( 'ngarab_card_theme', 'parchment' ) );
	$font_size       = ngarab_sanitize_font_size( get_option( 'ngarab_font_size', 24 ) );
	$mobile_size     = ngarab_sanitize_mobile_font_size( get_option( 'ngarab_mobile_font_size', 20 ) );
	$line_height     = ngarab_sanitize_line_height( get_option( 'ngarab_line_height', 45 ) );
	$convert_nums    = (bool) get_option( 'ngarab_convert_numbers', true );
	$reader_controls = (bool) get_option( 'ngarab_reader_controls', false );
	$auto_detect     = (bool) get_option( 'ngarab_auto_detect', false );
	$style_presets   = ngarab_get_style_presets();
	$ayah_styles     = ngarab_get_ayah_styles();
	$card_themes     = ngarab_get_card_themes();
	?>
	<div class="wrap ngarab-settings-wrap">
		<header class="ngarab-header">
			<div class="ngarab-branding">
				<div class="ngarab-logo-wrap" aria-hidden="true">
					<svg viewBox="0 0 153 171" width="34" height="34">
						<path fill="currentColor" d="M70.3,34.2c8.9-3.6,19.6-1.7,26.8,4.8c9.7,8.7,18.6,18.2,27.1,27.9c4.9,5.5,8.5,12.7,7.4,20.3 c-1.2,8.1-5.3,15.8-10.8,21.8c0.5,0.9,1.1,1.7,1.1,2.8c-1.1,0.3-1.9-0.5-2.8-0.9c-2.5,3.8-6.1,6.8-9,10.3 c-6.2,7.5-13,14.9-22.2,18.6c-9.3,3.8-20,1.6-28.5-3.2c-10.4-6-17.8-15.5-25.4-24.5c-5.5-6.7-9.7-15.2-8.6-24.1 c1.2-10.5,7.8-19.2,13.9-27.4C47.7,49.8,57.4,39.2,70.3,34.2 M81.7,47.9C76,50.6,70.8,55,67.5,60.5c-2.4,4.2-4.4,9.3-2.8,14.1 c1.3,3.5,5.1,4.8,8.4,5.4c-9.6,8.1-19.8,17.2-22.8,29.9c-1.6,5.3,0.9,12.3,6.6,13.9c5.5,1.3,9-4.5,14.1-4.9 c5.5-0.4,11.2-0.7,16.5-2.6c3.5-1.3,7.7-2.7,9.1-6.5c-2.7-0.1-5.2,1.1-7.8,1.8c-5.8,1.5-11.9,2.2-17.9,1.4 c-3.5-0.6-7.3-2.3-8.6-5.9c-1.6-4.6,0.4-9.6,3.4-13.2c5.5-6.6,13-11.1,19.8-16.2c4.5-3.5,9.3-6.6,13.6-10.3 c2.3-1.9,3.9-4.7,3.9-7.8c-4.1,0.8-7.2,4-10.6,6.2c-4.8,3.4-10.9,5.6-16.7,4.2c-2.7-0.6-5.4-2.9-5-5.9c0.7-4.9,5.9-9.4,10.9-8 c2.4,1,2.4,3.8,3.3,5.9c3.2-2.4,6.7-5.7,7.1-9.9C91.6,47.1,85.5,46.2,81.7,47.9 M99.6,108.7c1.9-1.1,3.9-2.4,4.6-4.6 C102.2,105.1,99.8,106.2,99.6,108.7 M65.8,125.3c4.3,0.6,9.6-0.4,12.5-3.9C73.8,121.2,68.5,121,65.8,125.3z" />
					</svg>
				</div>
				<div>
					<h1><?php esc_html_e( '(ng)Arab', 'ngarab' ); ?></h1>
					<p><?php esc_html_e( 'Arabic typography studio for WordPress', 'ngarab' ); ?></p>
				</div>
			</div>
			<div class="ngarab-header-meta">
				<span class="ngarab-version">v<?php echo esc_html( NGARAB_VERSION ); ?></span>
				<button type="submit" form="ngarab-settings-form" class="ngarab-header-save"><?php esc_html_e( 'Save Changes', 'ngarab' ); ?></button>
			</div>
		</header>

		<form id="ngarab-settings-form" method="post" action="options.php">
			<?php
			settings_fields( 'ngarab_settings_group' );
			do_settings_sections( 'ngarab_settings_group' );
			?>

			<div class="ngarab-layout-grid">
				<div class="ngarab-main-content">
					<section class="ngarab-card">
						<div class="ngarab-card-head">
							<h2><?php esc_html_e( 'Typography & Sizing', 'ngarab' ); ?></h2>
							<p><?php esc_html_e( 'Choose your default Arabic typeface and comfortable reading scale across devices.', 'ngarab' ); ?></p>
						</div>

						<div class="ngarab-field">
							<label for="ngarab_font_family_select"><?php esc_html_e( 'Default Arabic Font', 'ngarab' ); ?></label>
							<select name="ngarab_font_family" id="ngarab_font_family_select">
								<option value="lpmq" <?php selected( $current_font, 'lpmq' ); ?>><?php esc_html_e( 'LPMQ Isep Misbah (Local Special)', 'ngarab' ); ?></option>
								<option value="amiri" <?php selected( $current_font, 'amiri' ); ?>><?php esc_html_e( 'Amiri (Google Font)', 'ngarab' ); ?></option>
								<option value="amiri-quran" <?php selected( $current_font, 'amiri-quran' ); ?>><?php esc_html_e( 'Amiri Quran (Google Font)', 'ngarab' ); ?></option>
								<option value="lateef" <?php selected( $current_font, 'lateef' ); ?>><?php esc_html_e( 'Lateef (Google Font)', 'ngarab' ); ?></option>
								<option value="noto-nastaliq" <?php selected( $current_font, 'noto-nastaliq' ); ?>><?php esc_html_e( 'Noto Nastaliq Urdu (Google Font)', 'ngarab' ); ?></option>
								<option value="scheherazade" <?php selected( $current_font, 'scheherazade' ); ?>><?php esc_html_e( 'Scheherazade New (Google Font)', 'ngarab' ); ?></option>
							</select>
						</div>

						<div class="ngarab-field-row ngarab-field-row-3">
							<div class="ngarab-field">
								<label for="ngarab_font_size"><?php esc_html_e( 'Desktop Font Size (pt)', 'ngarab' ); ?></label>
								<input type="number" id="ngarab_font_size" name="ngarab_font_size" min="8" max="120" value="<?php echo esc_attr( $font_size ); ?>" />
							</div>
							<div class="ngarab-field">
								<label for="ngarab_mobile_font_size"><?php esc_html_e( 'Mobile Font Size (pt)', 'ngarab' ); ?></label>
								<input type="number" id="ngarab_mobile_font_size" name="ngarab_mobile_font_size" min="8" max="120" value="<?php echo esc_attr( $mobile_size ); ?>" />
							</div>
							<div class="ngarab-field">
								<label for="ngarab_line_height"><?php esc_html_e( 'Line Height (px)', 'ngarab' ); ?></label>
								<input type="number" id="ngarab_line_height" name="ngarab_line_height" min="12" max="200" value="<?php echo esc_attr( $line_height ); ?>" />
							</div>
						</div>
					</section>

					<section class="ngarab-card">
						<div class="ngarab-card-head">
							<h2><?php esc_html_e( 'Visual Presets & Mushaf Style', 'ngarab' ); ?></h2>
							<p><?php esc_html_e( 'Set the default presentation for verses, ayah ornaments, and downloadable quote cards.', 'ngarab' ); ?></p>
						</div>

						<div class="ngarab-field-row ngarab-field-row-2">
							<div class="ngarab-field">
								<label for="ngarab_default_style_select"><?php esc_html_e( 'Default Card Style', 'ngarab' ); ?></label>
								<select name="ngarab_default_style" id="ngarab_default_style_select">
									<?php foreach ( $style_presets as $preset_key => $preset_label ) : ?>
										<option value="<?php echo esc_attr( $preset_key ); ?>" <?php selected( $current_style, $preset_key ); ?>>
											<?php echo esc_html( $preset_label ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="ngarab-field">
								<label for="ngarab_ayah_style_select"><?php esc_html_e( 'Ayah Number Ornament', 'ngarab' ); ?></label>
								<select name="ngarab_ayah_style" id="ngarab_ayah_style_select">
									<?php foreach ( $ayah_styles as $ayah_key => $ayah_label ) : ?>
										<option value="<?php echo esc_attr( $ayah_key ); ?>" <?php selected( $current_ayah, $ayah_key ); ?>>
											<?php echo esc_html( $ayah_label ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<div class="ngarab-field">
							<label for="ngarab_card_theme_select"><?php esc_html_e( 'Quote Card PNG Theme', 'ngarab' ); ?></label>
							<select name="ngarab_card_theme" id="ngarab_card_theme_select">
								<?php foreach ( $card_themes as $theme_key => $theme_label ) : ?>
									<option value="<?php echo esc_attr( $theme_key ); ?>" <?php selected( $current_card, $theme_key ); ?>>
										<?php echo esc_html( $theme_label ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
					</section>

					<section class="ngarab-card">
						<div class="ngarab-card-head">
							<h2><?php esc_html_e( 'Reading & Automation', 'ngarab' ); ?></h2>
							<p><?php esc_html_e( 'Enable smart numeral conversion, visitor controls, and zero-shortcode Arabic detection.', 'ngarab' ); ?></p>
						</div>

						<div class="ngarab-toggle-list">
							<label class="ngarab-toggle-item">
								<span class="ngarab-toggle-copy">
									<strong><?php esc_html_e( 'Convert Numbers', 'ngarab' ); ?></strong>
									<span><?php esc_html_e( 'Convert standard numbers (0-9) to Arabic numerals (٠-٩)', 'ngarab' ); ?></span>
								</span>
								<span class="ngarab-switch">
									<input type="checkbox" name="ngarab_convert_numbers" value="1" <?php checked( $convert_nums, true ); ?> />
									<span class="ngarab-switch-track" aria-hidden="true"></span>
								</span>
							</label>

							<label class="ngarab-toggle-item">
								<span class="ngarab-toggle-copy">
									<strong><?php esc_html_e( 'Reader Controls', 'ngarab' ); ?></strong>
									<span><?php esc_html_e( 'Show interactive reader toolbar (A-/A+ zoom, toggle harakat, toggle translation)', 'ngarab' ); ?></span>
								</span>
								<span class="ngarab-switch">
									<input type="checkbox" name="ngarab_reader_controls" value="1" <?php checked( $reader_controls, true ); ?> />
									<span class="ngarab-switch-track" aria-hidden="true"></span>
								</span>
							</label>

							<label class="ngarab-toggle-item">
								<span class="ngarab-toggle-copy">
									<strong><?php esc_html_e( 'Auto-Detect Arabic', 'ngarab' ); ?></strong>
									<span><?php esc_html_e( 'Automatically style Arabic text in posts without requiring shortcodes or blocks', 'ngarab' ); ?></span>
								</span>
								<span class="ngarab-switch">
									<input type="checkbox" name="ngarab_auto_detect" value="1" <?php checked( $auto_detect, true ); ?> />
									<span class="ngarab-switch-track" aria-hidden="true"></span>
								</span>
							</label>
						</div>
					</section>

					<section class="ngarab-card">
						<details class="ngarab-honorific-docs">
							<summary class="ngarab-honorific-summary">
								<div>
									<h2><?php esc_html_e( '61 Islamic Honorifics Shortcode Reference', 'ngarab' ); ?></h2>
									<p><?php esc_html_e( 'Use [ngarab_sym code="saw"] in Latin text (safe alongside [ngarab]...[/ngarab]), or {saw} inside Arabic blocks.', 'ngarab' ); ?></p>
								</div>
								<span class="ngarab-honorific-badge"><?php esc_html_e( '61 Symbols', 'ngarab' ); ?></span>
							</summary>
							<div class="ngarab-honorific-body">
								<div class="ngarab-honorific-examples">
									<code>[ngarab_sym code="saw"]</code>
									<code>[ngarab]قَالَ رَسُولُ اللَّهِ {saw} إِنَّمَا الأَعْمَالُ بِالنِّيَّاتِ[/ngarab]</code>
									<code>[ngarab inline="1"]قَالَ الشَّيْخُ {qas}[/ngarab]</code>
								</div>
								<div class="ngarab-honorific-grid">
									<?php foreach ( ngarab_get_honorific_symbols() as $sym_code => $sym_item ) : ?>
										<div class="ngarab-honorific-item" title="<?php echo esc_attr( $sym_item['label'] ); ?>">
											<span class="ngarab-honorific-glyph" lang="ar" dir="rtl"><?php echo esc_html( $sym_item['symbol'] ); ?></span>
											<code class="ngarab-honorific-code">{<?php echo esc_html( $sym_code ); ?>}</code>
											<span class="ngarab-honorific-label"><?php echo esc_html( $sym_item['label'] ); ?></span>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						</details>
					</section>
				</div>

				<aside class="ngarab-sidebar">
					<section class="ngarab-card ngarab-specimen-card">
						<div class="ngarab-specimen-head">
							<h3><?php esc_html_e( 'Live Preview', 'ngarab' ); ?></h3>
							<span class="ngarab-specimen-badge" id="ngarab-specimen-meta"></span>
						</div>
						<div class="ngarab-preview-box" id="ngarab-preview-wrapper">
							<div id="ngarab-settings-preview" lang="ar" dir="rtl">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ (1)</div>
							<div class="ngarab-preview-sub">Bismillahirrahmanirrahim</div>
						</div>
						<div class="ngarab-card-swatch-row">
							<span><?php esc_html_e( 'Quote Card PNG Theme', 'ngarab' ); ?></span>
							<span class="ngarab-theme-pill" id="ngarab-theme-pill"></span>
						</div>
					</section>

					<section class="ngarab-card ngarab-sidebar-compact">
						<div class="ngarab-sidebar-section">
							<h3><?php esc_html_e( 'Documentation', 'ngarab' ); ?></h3>
							<div class="ngarab-info-pill">
								<p><?php esc_html_e( 'Use the Gutenberg block (with built-in Quran Fetcher), Elementor widget, or shortcode:', 'ngarab' ); ?></p>
								<code>[ngarab font="amiri" style="mushaf" show_copy="1" show_share="1" reader_controls="1"]...[/ngarab]</code>
							</div>
						</div>

						<div class="ngarab-sidebar-section">
							<h3><?php esc_html_e( 'Enjoying (ng)Arab?', 'ngarab' ); ?></h3>
							<p class="ngarab-muted"><?php esc_html_e( 'Your 5-star review helps other bloggers and scholars discover this free plugin on WordPress.org.', 'ngarab' ); ?></p>
							<a href="https://wordpress.org/support/plugin/ngarab/reviews/#new-post" target="_blank" rel="noopener noreferrer" class="ngarab-rate-btn">
								<?php esc_html_e( 'Rate (ng)Arab ★★★★★', 'ngarab' ); ?>
							</a>
						</div>

						<div class="ngarab-credits">
							<div class="ngarab-author-info">
								<img src="<?php echo esc_url( $avatar ); ?>" alt="<?php echo esc_attr__( 'Author Avatar', 'ngarab' ); ?>" width="26" height="26" loading="lazy" />
								<div>
									<small><?php esc_html_e( 'Created with ❤️ by', 'ngarab' ); ?></small>
									<span><?php echo esc_html( $author_name ); ?></span>
								</div>
							</div>
							<div class="ngarab-contact-row">
								<a href="https://github.com/khoirulaksara" target="_blank" rel="noopener noreferrer" class="ngarab-contact-link" title="<?php esc_attr_e( 'GitHub Profile', 'ngarab' ); ?>">
									<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.041-1.416-4.041-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
								</a>
								<a href="mailto:khoirulaksara@gmail.com" class="ngarab-contact-link" title="<?php esc_attr_e( 'Email Support', 'ngarab' ); ?>">
									<span class="dashicons dashicons-email" aria-hidden="true"></span>
								</a>
								<a href="https://log.serat.us" target="_blank" rel="noopener noreferrer" class="ngarab-contact-link" title="<?php esc_attr_e( 'Visit Website', 'ngarab' ); ?>">
									<span class="dashicons dashicons-admin-links" aria-hidden="true"></span>
								</a>
							</div>
						</div>
					</section>
				</aside>
			</div>
		</form>
	</div>
	<?php
}

/**
 * Add settings page under Settings menu.
 *
 * @return void
 */
function ngarab_admin_menu() {
	add_options_page(
		__( '(ng)Arab Settings', 'ngarab' ),
		__( '(ng)Arab', 'ngarab' ),
		'manage_options',
		'ngarab',
		'ngarab_settings_page'
	);
}

/**
 * Register TinyMCE button for Classic Editor.
 *
 * @return void
 */
function ngarab_add_tinymce_button() {
	if ( ! current_user_can( 'edit_posts' ) && ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	if ( 'true' === get_user_option( 'rich_editing' ) ) {
		add_filter( 'mce_external_plugins', 'ngarab_add_tinymce_plugin' );
		add_filter( 'mce_buttons', 'ngarab_register_tinymce_button' );
	}
}

/**
 * Register TinyMCE plugin script.
 *
 * @param array $plugin_array External TinyMCE plugins.
 * @return array Modified external TinyMCE plugins.
 */
function ngarab_add_tinymce_plugin( $plugin_array ) {
	$plugin_array['ngarab'] = add_query_arg(
		'ver',
		NGARAB_VERSION,
		NGARAB_PLUGIN_URL . 'assets/js/editor.js'
	);
	return $plugin_array;
}

/**
 * Add (ng)Arab button to TinyMCE toolbar.
 *
 * @param array $buttons TinyMCE toolbar buttons.
 * @return array Modified toolbar buttons.
 */
function ngarab_register_tinymce_button( $buttons ) {
	$buttons[] = 'ngarab';
	return $buttons;
}

/**
 * Enqueue admin scripts and styles on relevant screens only.
 *
 * @param string $hook Current admin page hook suffix.
 * @return void
 */
function ngarab_admin_assets( $hook ) {
	// Settings Page Assets.
	if ( 'settings_page_ngarab' === $hook ) {
		$admin_fonts_url = ngarab_get_google_fonts_url( 'all', true );
		$admin_css_deps  = array();

		if ( ! empty( $admin_fonts_url ) ) {
			wp_enqueue_style(
				'ngarab-admin-google-fonts',
				$admin_fonts_url,
				array(),
				null
			);
			$admin_css_deps[] = 'ngarab-admin-google-fonts';
		}

		wp_enqueue_style(
			'ngarab-admin-css',
			NGARAB_PLUGIN_URL . 'assets/css/admin.css',
			$admin_css_deps,
			NGARAB_VERSION
		);

		wp_enqueue_script(
			'ngarab-settings-js',
			NGARAB_PLUGIN_URL . 'assets/js/settings.js',
			array(),
			NGARAB_VERSION,
			true
		);
	}

	// Load fonts & i18n for TinyMCE modal on post/page editing screens.
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_script( 'wp-i18n' );

		$editor_fonts_url = ngarab_get_google_fonts_url( 'all' );
		$editor_css_deps  = array();
		if ( ! empty( $editor_fonts_url ) ) {
			wp_enqueue_style(
				'ngarab-editor-google-fonts',
				$editor_fonts_url,
				array(),
				null
			);
			$editor_css_deps[] = 'ngarab-editor-google-fonts';
		}

		wp_enqueue_style(
			'ngarab-editor-preview',
			NGARAB_PLUGIN_URL . 'assets/css/wedak.css',
			$editor_css_deps,
			NGARAB_VERSION
		);
	}
}

/**
 * Handle dismiss/snooze actions for the polite in-plugin review prompt.
 *
 * @return void
 */
function ngarab_handle_review_notice_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Record first install timestamp once (for existing and new installs).
	if ( ! get_option( 'ngarab_installed_at' ) ) {
		add_option( 'ngarab_installed_at', time(), '', false );
	}

	if ( empty( $_GET['ngarab_review_action'] ) || empty( $_GET['_wpnonce'] ) ) {
		return;
	}

	$action = sanitize_key( wp_unslash( $_GET['ngarab_review_action'] ) );
	$nonce  = sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'ngarab_review_notice' ) ) {
		return;
	}

	$user_id = get_current_user_id();
	if ( 'dismiss' === $action ) {
		update_user_meta( $user_id, 'ngarab_review_dismissed', '1' );
	} elseif ( 'later' === $action ) {
		update_user_meta( $user_id, 'ngarab_review_snooze_until', time() + ( 14 * DAY_IN_SECONDS ) );
	}

	$redirect_url = remove_query_arg( array( 'ngarab_review_action', '_wpnonce' ) );
	wp_safe_redirect( $redirect_url );
	exit;
}

/**
 * Display a polite, dismissible review notice after 7 days of usage.
 *
 * Shown only on the Dashboard, Plugins screen, and (ng)Arab Settings page to admins.
 *
 * @return void
 */
function ngarab_maybe_show_review_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'plugins', 'settings_page_ngarab' ), true ) ) {
		return;
	}

	$user_id = get_current_user_id();
	if ( '1' === get_user_meta( $user_id, 'ngarab_review_dismissed', true ) ) {
		return;
	}

	$snooze_until = (int) get_user_meta( $user_id, 'ngarab_review_snooze_until', true );
	if ( $snooze_until > time() ) {
		return;
	}

	$installed_at = (int) get_option( 'ngarab_installed_at', 0 );
	if ( $installed_at <= 0 || ( time() - $installed_at ) < ( 7 * DAY_IN_SECONDS ) ) {
		return;
	}

	$dismiss_url = wp_nonce_url( add_query_arg( 'ngarab_review_action', 'dismiss' ), 'ngarab_review_notice' );
	$later_url   = wp_nonce_url( add_query_arg( 'ngarab_review_action', 'later' ), 'ngarab_review_notice' );
	$review_url  = 'https://wordpress.org/support/plugin/ngarab/reviews/#new-post';
	?>
	<div class="notice notice-info is-dismissible ngarab-review-notice">
		<p>
			<strong><?php esc_html_e( 'Enjoying (ng)Arab?', 'ngarab' ); ?></strong>
			<?php esc_html_e( 'If this plugin has helped you display Quranic verses, Hadiths, or Arabic text cleanly on your site, would you mind leaving a quick 5-star review on WordPress.org?', 'ngarab' ); ?>
		</p>
		<p style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
			<a href="<?php echo esc_url( $review_url ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary">
				<?php esc_html_e( 'Leave a 5★ Review', 'ngarab' ); ?>
			</a>
			<a href="<?php echo esc_url( $later_url ); ?>" class="button button-secondary">
				<?php esc_html_e( 'Remind Me Later', 'ngarab' ); ?>
			</a>
			<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button-link" style="margin-left:4px;">
				<?php esc_html_e( 'Already Done / Dismiss', 'ngarab' ); ?>
			</a>
		</p>
	</div>
	<?php
}
