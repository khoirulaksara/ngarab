<?php
/**
 * Native Elementor Widget for (ng)Arab
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Elementor Widget class for displaying Arabic text with (ng)Arab.
 */
class Ngarab_Elementor_Widget extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'ngarab_arabic_text';
	}

	/**
	 * Get widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( '(ng)Arab Arabic Text', 'ngarab' );
	}

	/**
	 * Get widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-editor-quote';
	}

	/**
	 * Get widget categories.
	 *
	 * @return array<string>
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @return array<string>
	 */
	public function get_keywords() {
		return array( 'arabic', 'quran', 'hadith', 'ngarab', 'rtl', 'islamic' );
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'ngarab_content_section',
			array(
				'label' => __( 'Arabic Content', 'ngarab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'arab_text',
			array(
				'label'       => __( 'Arabic Text', 'ngarab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'default'     => 'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ',
				'placeholder' => __( 'أدخل النص العربي هنا...', 'ngarab' ),
			)
		);

		$this->add_control(
			'trans',
			array(
				'label'       => __( 'Transliteration (Latin)', 'ngarab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'placeholder' => __( 'Bismillahirrahmanirrahim', 'ngarab' ),
			)
		);

		$this->add_control(
			'trj',
			array(
				'label'       => __( 'Translation', 'ngarab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'placeholder' => __( 'Enter translation...', 'ngarab' ),
			)
		);

		$this->add_control(
			'tafsir',
			array(
				'label'       => __( 'Tafsir / Notes (Collapsible)', 'ngarab' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'placeholder' => __( 'Optional explanation inside an expandable accordion...', 'ngarab' ),
			)
		);

		$this->add_control(
			'tafsir_label',
			array(
				'label'       => __( 'Tafsir Toggle Label', 'ngarab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => __( 'Read Tafsir / Notes', 'ngarab' ),
			)
		);

		$this->add_control(
			'audio',
			array(
				'label'       => __( 'Audio Murottal URL (Optional)', 'ngarab' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'https://...',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'ngarab_style_section',
			array(
				'label' => __( 'Typography & Style', 'ngarab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'font',
			array(
				'label'   => __( 'Arabic Font', 'ngarab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''              => __( 'Default (from Settings)', 'ngarab' ),
					'lpmq'          => __( 'LPMQ Isep Misbah', 'ngarab' ),
					'amiri'         => __( 'Amiri', 'ngarab' ),
					'amiri-quran'   => __( 'Amiri Quran', 'ngarab' ),
					'lateef'        => __( 'Lateef', 'ngarab' ),
					'noto-nastaliq' => __( 'Noto Nastaliq Urdu', 'ngarab' ),
					'scheherazade'  => __( 'Scheherazade New', 'ngarab' ),
				),
			)
		);

		$this->add_control(
			'style_preset',
			array(
				'label'   => __( 'Card Style', 'ngarab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array_merge(
					array( '' => __( 'Default (from Settings)', 'ngarab' ) ),
					ngarab_get_style_presets()
				),
			)
		);

		$this->add_control(
			'ayah_style',
			array(
				'label'   => __( 'Ayah Number Ornament', 'ngarab' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array_merge(
					array( '' => __( 'Default (from Settings)', 'ngarab' ) ),
					ngarab_get_ayah_styles()
				),
			)
		);

		$this->add_control(
			'align',
			array(
				'label'   => __( 'Text Alignment', 'ngarab' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'right',
				'options' => array(
					'left'   => array(
						'title' => __( 'Left', 'ngarab' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => __( 'Center', 'ngarab' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => __( 'Right', 'ngarab' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
			)
		);

		$this->add_control(
			'color',
			array(
				'label' => __( 'Arabic Text Color', 'ngarab' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
			)
		);

		$this->add_control(
			'size',
			array(
				'label' => __( 'Desktop Font Size (pt, 0 = Default)', 'ngarab' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'min'   => 0,
				'max'   => 120,
			)
		);

		$this->add_control(
			'mobile_size',
			array(
				'label' => __( 'Mobile Font Size (pt, 0 = Default)', 'ngarab' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'min'   => 0,
				'max'   => 120,
			)
		);

		$this->add_control(
			'height',
			array(
				'label' => __( 'Line Height (px, 0 = Default)', 'ngarab' ),
				'type'  => \Elementor\Controls_Manager::NUMBER,
				'min'   => 0,
				'max'   => 200,
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'ngarab_features_section',
			array(
				'label' => __( 'Interactive Features', 'ngarab' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_copy',
			array(
				'label'        => __( 'Show Copy Button', 'ngarab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => '1',
				'default'      => '1',
			)
		);

		$this->add_control(
			'show_share',
			array(
				'label'        => __( 'Show Share & Quote Card', 'ngarab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => '1',
				'default'      => '',
			)
		);

		$this->add_control(
			'reader_controls',
			array(
				'label'        => __( 'Show Reader Controls (A-/A+, Harakat)', 'ngarab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => '1',
				'default'      => '',
			)
		);

		$this->add_control(
			'convert_num',
			array(
				'label'        => __( 'Convert Numbers (0-9 to ٠-٩)', 'ngarab' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => '1',
				'default'      => '1',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$atts = array(
			'font'            => $settings['font'] ?? '',
			'style'           => $settings['style_preset'] ?? '',
			'ayah_style'      => $settings['ayah_style'] ?? '',
			'align'           => $settings['align'] ?? 'right',
			'color'           => $settings['color'] ?? '',
			'size'            => ! empty( $settings['size'] ) ? $settings['size'] : '',
			'mobile_size'     => ! empty( $settings['mobile_size'] ) ? $settings['mobile_size'] : '',
			'height'          => ! empty( $settings['height'] ) ? $settings['height'] : '',
			'trans'           => $settings['trans'] ?? '',
			'trj'             => $settings['trj'] ?? '',
			'tafsir'          => $settings['tafsir'] ?? '',
			'tafsir_label'    => $settings['tafsir_label'] ?? '',
			'audio'           => $settings['audio'] ?? '',
			'show_copy'       => ! empty( $settings['show_copy'] ) ? '1' : '0',
			'show_share'      => ! empty( $settings['show_share'] ) ? '1' : '0',
			'reader_controls' => ! empty( $settings['reader_controls'] ) ? '1' : '0',
			'convert_num'     => ! empty( $settings['convert_num'] ) ? '1' : '0',
		);

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside ngarab_shortcode_handler().
		echo ngarab_shortcode_handler( $atts, $settings['arab_text'] ?? '' );
	}
}
