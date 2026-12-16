<?php
/**
 * Quran Verse Fetcher REST API Proxy for (ng)Arab
 *
 * Fetches Quranic verses (Arabic Uthmani text, transliteration, translation, and audio URL)
 * on demand inside the Block Editor with WordPress transient caching.
 *
 * @package Ngarab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the full list of 114 Quranic Surahs for the Gutenberg Fetcher dropdown.
 *
 * @return array<int, array<string, string>>
 */
function ngarab_get_surah_options() {
	$surahs = array(
		1   => 'Al-Fatihah (الفاتحة)',
		2   => 'Al-Baqarah (البقرة)',
		3   => 'Ali Imran (آل عمران)',
		4   => 'An-Nisa (النساء)',
		5   => 'Al-Maidah (المائدة)',
		6   => 'Al-Anam (الأنعام)',
		7   => 'Al-Araf (الأعراف)',
		8   => 'Al-Anfal (الأنفال)',
		9   => 'At-Taubah (التوبة)',
		10  => 'Yunus (يونس)',
		11  => 'Hud (هود)',
		12  => 'Yusuf (يوسف)',
		13  => 'Ar-Rad (الرعد)',
		14  => 'Ibrahim (إبراهيم)',
		15  => 'Al-Hijr (الحجر)',
		16  => 'An-Nahl (النحل)',
		17  => 'Al-Isra (الإسراء)',
		18  => 'Al-Kahf (الكهف)',
		19  => 'Maryam (مريم)',
		20  => 'Taha (طه)',
		21  => 'Al-Anbiya (الأنبياء)',
		22  => 'Al-Hajj (الحج)',
		23  => 'Al-Muminun (المؤمنون)',
		24  => 'An-Nur (النور)',
		25  => 'Al-Furqan (الفرقان)',
		26  => 'Ash-Shuara (الشعراء)',
		27  => 'An-Naml (النمل)',
		28  => 'Al-Qasas (القصص)',
		29  => 'Al-Ankabut (العنكبوت)',
		30  => 'Ar-Rum (الروم)',
		31  => 'Luqman (لقمان)',
		32  => 'As-Sajdah (السجدة)',
		33  => 'Al-Ahzab (الأحزاب)',
		34  => 'Saba (سبأ)',
		35  => 'Fatir (فاطر)',
		36  => 'Ya-Sin (يس)',
		37  => 'As-Saffat (الصافات)',
		38  => 'Sad (ص)',
		39  => 'Az-Zumar (الزمر)',
		40  => 'Ghafir (غافر)',
		41  => 'Fussilat (فصلت)',
		42  => 'Ash-Shura (الشورى)',
		43  => 'Az-Zukhruf (الزخرف)',
		44  => 'Ad-Dukhan (الدخان)',
		45  => 'Al-Jathiyah (الجاثية)',
		46  => 'Al-Ahqaf (الأحقاف)',
		47  => 'Muhammad (محمد)',
		48  => 'Al-Fath (الفتح)',
		49  => 'Al-Hujurat (الحجرات)',
		50  => 'Qaf (ق)',
		51  => 'Adh-Dhariyat (الذاريات)',
		52  => 'At-Tur (الطور)',
		53  => 'An-Najm (النجم)',
		54  => 'Al-Qamar (القمر)',
		55  => 'Ar-Rahman (الرحمن)',
		56  => 'Al-Waqiah (الواقعة)',
		57  => 'Al-Hadid (الحديد)',
		58  => 'Al-Mujadila (المجادلة)',
		59  => 'Al-Hashr (الحشر)',
		60  => 'Al-Mumtahanah (الممتحنة)',
		61  => 'As-Saff (الصف)',
		62  => 'Al-Jumuah (الجمعة)',
		63  => 'Al-Munafiqun (المنافقون)',
		64  => 'At-Taghabun (التغابن)',
		65  => 'At-Talaq (الطلاق)',
		66  => 'At-Tahrim (التحريم)',
		67  => 'Al-Mulk (الملك)',
		68  => 'Al-Qalam (القلم)',
		69  => 'Al-Haqqah (الحاقة)',
		70  => 'Al-Maarij (المعارج)',
		71  => 'Nuh (نوح)',
		72  => 'Al-Jinn (الجن)',
		73  => 'Al-Muzzammil (المزمل)',
		74  => 'Al-Muddaththir (المدثر)',
		75  => 'Al-Qiyamah (القيامة)',
		76  => 'Al-Insan (الإنسان)',
		77  => 'Al-Mursalat (المرسلات)',
		78  => 'An-Naba (النبأ)',
		79  => 'An-Naziat (النازعات)',
		80  => 'Abasa (عبس)',
		81  => 'At-Takwir (التكوير)',
		82  => 'Al-Infitar (الانفطار)',
		83  => 'Al-Mutaffifin (المطففين)',
		84  => 'Al-Inshiqaq (الانشقاق)',
		85  => 'Al-Buruj (البروج)',
		86  => 'At-Tariq (الطارق)',
		87  => 'Al-Ala (الأعلى)',
		88  => 'Al-Ghashiyah (الغاشية)',
		89  => 'Al-Fajr (الفجر)',
		90  => 'Al-Balad (البلد)',
		91  => 'Ash-Shams (الشمس)',
		92  => 'Al-Lail (الليل)',
		93  => 'Ad-Duha (الضحى)',
		94  => 'Ash-Sharh (الشرح)',
		95  => 'At-Tin (التين)',
		96  => 'Al-Alaq (العلق)',
		97  => 'Al-Qadr (القدر)',
		98  => 'Al-Bayyinah (البينة)',
		99  => 'Az-Zalzalah (الزلزلة)',
		100 => 'Al-Adiyat (العاديات)',
		101 => 'Al-Qariah (القارعة)',
		102 => 'At-Takathur (التكاثر)',
		103 => 'Al-Asr (العصر)',
		104 => 'Al-Humazah (الهمزة)',
		105 => 'Al-Fil (الفيل)',
		106 => 'Quraish (قريش)',
		107 => 'Al-Maun (الماعون)',
		108 => 'Al-Kauthar (الكوثر)',
		109 => 'Al-Kafirun (الكافرون)',
		110 => 'An-Nasr (النصر)',
		111 => 'Al-Masad (المسد)',
		112 => 'Al-Ikhlas (الإخلاص)',
		113 => 'Al-Falaq (الفلق)',
		114 => 'An-Nas (الناس)',
	);

	$options = array();
	foreach ( $surahs as $number => $name ) {
		$options[] = array(
			'value' => (string) $number,
			'label' => $number . '. ' . $name,
		);
	}

	return $options;
}

/**
 * Register the REST API route for fetching Quranic verses in the editor.
 *
 * @return void
 */
function ngarab_register_quran_rest_route() {
	register_rest_route(
		'ngarab/v1',
		'/quran',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'ngarab_rest_fetch_quran_verse',
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'surah'    => array(
					'required'          => true,
					'type'              => 'integer',
					'sanitize_callback' => 'absint',
					'validate_callback' => static function ( $param ) {
						$val = absint( $param );
						return $val >= 1 && $val <= 114;
					},
				),
				'ayah'     => array(
					'required'          => true,
					'type'              => 'integer',
					'sanitize_callback' => 'absint',
					'validate_callback' => static function ( $param ) {
						$val = absint( $param );
						return $val >= 1 && $val <= 286;
					},
				),
				'end_ayah' => array(
					'required'          => false,
					'type'              => 'integer',
					'default'           => 0,
					'sanitize_callback' => 'absint',
				),
				'lang'     => array(
					'required'          => false,
					'type'              => 'string',
					'default'           => 'id',
					'sanitize_callback' => static function ( $param ) {
						return in_array( $param, array( 'id', 'en' ), true ) ? $param : 'id';
					},
				),
			),
		)
	);
}

/**
 * Fetch a single verse from AlQuran Cloud API with transient caching.
 *
 * @param int    $surah Surah number (1-114).
 * @param int    $ayah  Ayah number (1-286).
 * @param string $lang  Translation language ('id' or 'en').
 * @return array|WP_Error Parsed verse payload or WP_Error.
 */
function ngarab_fetch_single_ayah( $surah, $ayah, $lang = 'id' ) {
	$cache_key = sprintf( 'ngarab_quran_v2_%d_%d_%s', $surah, $ayah, $lang );
	$cached    = get_transient( $cache_key );
	if ( false !== $cached && is_array( $cached ) ) {
		return $cached;
	}

	$translation_edition = ( 'en' === $lang ) ? 'en.sahih' : 'id.indonesian';
	$editions            = sprintf( 'quran-uthmani,en.transliteration,%s,ar.alafasy', $translation_edition );
	$api_url             = sprintf( 'https://api.alquran.cloud/v1/ayah/%d:%d/editions/%s', $surah, $ayah, $editions );

	$response = wp_remote_get(
		$api_url,
		array(
			'timeout'    => 10,
			'user-agent' => '(ng)Arab WordPress Plugin/' . NGARAB_VERSION,
		)
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error(
			'ngarab_quran_http_error',
			__( 'Could not connect to the Quran API. Please try again.', 'ngarab' ),
			array( 'status' => 502 )
		);
	}

	$status_code = wp_remote_retrieve_response_code( $response );
	$body        = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( 200 !== $status_code || empty( $body['data'] ) || ! is_array( $body['data'] ) ) {
		return new WP_Error(
			'ngarab_quran_not_found',
			__( 'Verse not found. Please check the Surah and Ayah numbers.', 'ngarab' ),
			array( 'status' => 404 )
		);
	}

	$arabic          = '';
	$transliteration = '';
	$translation     = '';
	$audio           = '';
	$surah_name      = '';
	$global_number   = 0;

	foreach ( $body['data'] as $edition_item ) {
		if ( empty( $edition_item['edition']['identifier'] ) ) {
			continue;
		}
		$identifier = $edition_item['edition']['identifier'];
		if ( empty( $surah_name ) && ! empty( $edition_item['surah']['englishName'] ) ) {
			$surah_name = sanitize_text_field( $edition_item['surah']['englishName'] );
		}
		if ( 0 === $global_number && ! empty( $edition_item['number'] ) ) {
			$global_number = absint( $edition_item['number'] );
		}

		if ( 'quran-uthmani' === $identifier ) {
			$arabic = wp_kses_post( $edition_item['text'] ?? '' );
			// AlQuran Cloud prepends Basmalah to Ayah 1 of every surah except Al-Fatihah (1) and At-Taubah (9).
			if ( 1 === $ayah && 1 !== $surah && 9 !== $surah ) {
				$arabic = preg_replace(
					'/^\x{FEFF}?\s*بِسْمِ\s+[\x{0671}ا]لل[َّّٰ]*هِ\s+[\x{0671}ا]لر[َّّ]*حْمَ[ٰـ]*نِ\s+[\x{0671}ا]لر[َّّ]*حِيمِ\s*/u',
					'',
					$arabic
				);
			}
		} elseif ( 'en.transliteration' === $identifier ) {
			$transliteration = sanitize_text_field( $edition_item['text'] ?? '' );
		} elseif ( $translation_edition === $identifier ) {
			$translation = sanitize_text_field( $edition_item['text'] ?? '' );
		} elseif ( 'ar.alafasy' === $identifier ) {
			if ( ! empty( $edition_item['audio'] ) ) {
				$audio = esc_url_raw( $edition_item['audio'] );
			} elseif ( ! empty( $edition_item['audioSecondary'][0] ) ) {
				$audio = esc_url_raw( $edition_item['audioSecondary'][0] );
			}
		}
	}

	if ( empty( $audio ) && $global_number > 0 ) {
		$audio = sprintf( 'https://cdn.islamic.network/quran/audio/128/ar.alafasy/%d.mp3', $global_number );
	}

	$result = array(
		'surah'           => $surah,
		'ayah'            => $ayah,
		'surahName'       => $surah_name,
		'arabic'          => $arabic,
		'transliteration' => $transliteration,
		'translation'     => $translation,
		'audio'           => $audio,
	);

	set_transient( $cache_key, $result, WEEK_IN_SECONDS );

	return $result;
}

/**
 * REST callback to fetch one or a small range of Quranic verses.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return WP_REST_Response|WP_Error
 */
function ngarab_rest_fetch_quran_verse( WP_REST_Request $request ) {
	$surah    = (int) $request->get_param( 'surah' );
	$ayah     = (int) $request->get_param( 'ayah' );
	$end_ayah = (int) $request->get_param( 'end_ayah' );
	$lang     = (string) $request->get_param( 'lang' );

	if ( $end_ayah < $ayah ) {
		$end_ayah = $ayah;
	}

	// Cap verse ranges to 10 verses per request to stay fast and responsive.
	if ( ( $end_ayah - $ayah ) >= 10 ) {
		return new WP_Error(
			'ngarab_quran_range_too_large',
			__( 'Please fetch at most 10 verses at a time.', 'ngarab' ),
			array( 'status' => 400 )
		);
	}

	$arabic_parts = array();
	$trans_parts  = array();
	$trj_parts    = array();
	$audio_urls   = array();
	$surah_name   = '';

	for ( $current = $ayah; $current <= $end_ayah; $current++ ) {
		$verse = ngarab_fetch_single_ayah( $surah, $current, $lang );
		if ( is_wp_error( $verse ) ) {
			return $verse;
		}

		if ( '' === $surah_name && ! empty( $verse['surahName'] ) ) {
			$surah_name = $verse['surahName'];
		}
		if ( ! empty( $verse['audio'] ) ) {
			$audio_urls[] = $verse['audio'];
		}

		$marker         = sprintf( ' (%d)', $current );
		$arabic_parts[] = trim( $verse['arabic'] ) . $marker;
		if ( ! empty( $verse['transliteration'] ) ) {
			$trans_parts[] = trim( $verse['transliteration'] );
		}
		if ( ! empty( $verse['translation'] ) ) {
			$trj_parts[] = trim( $verse['translation'] );
		}
	}

	$ref_label = ( $end_ayah > $ayah )
		? sprintf( 'QS. %s %d:%d-%d', $surah_name, $surah, $ayah, $end_ayah )
		: sprintf( 'QS. %s %d:%d', $surah_name, $surah, $ayah );

	return rest_ensure_response(
		array(
			'arabText'  => implode( ' ', $arabic_parts ),
			'trans'     => implode( ' ', $trans_parts ),
			'trj'       => implode( ' ', $trj_parts ) . ' (' . $ref_label . ')',
			'audioUrl'  => implode( ',', $audio_urls ),
			'reference' => $ref_label,
		)
	);
}
