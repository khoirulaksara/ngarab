document.addEventListener( 'DOMContentLoaded', function() {
	const select = document.getElementById( 'ngarab_font_family_select' );
	const styleSelect = document.getElementById( 'ngarab_default_style_select' );
	const ayahStyleSelect = document.getElementById( 'ngarab_ayah_style_select' );
	const cardThemeSelect = document.getElementById( 'ngarab_card_theme_select' );
	const sizeInput = document.querySelector( 'input[name="ngarab_font_size"]' );
	const heightInput = document.querySelector( 'input[name="ngarab_line_height"]' );
	const convertInput = document.querySelector( 'input[name="ngarab_convert_numbers"]' );
	const preview = document.getElementById( 'ngarab-settings-preview' );
	const previewWrap = document.getElementById( 'ngarab-preview-wrapper' );
	const specimenMeta = document.getElementById( 'ngarab-specimen-meta' );
	const themePill = document.getElementById( 'ngarab-theme-pill' );

	const fontStacks = {
		lpmq: "'LPMQ', serif",
		amiri: "'Amiri', serif",
		'amiri-quran': "'Amiri Quran', 'Amiri', serif",
		lateef: "'Lateef', cursive",
		'noto-nastaliq': "'Noto Nastaliq Urdu', cursive",
		scheherazade: "'Scheherazade New', serif"
	};

	const themeLabels = {
		parchment: 'Warm Parchment',
		emerald: 'Emerald Classic',
		midnight: 'Midnight Gold'
	};

	const baseVerse = 'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ';

	function updatePreview() {
		if ( ! preview ) {
			return;
		}

		const font = select ? select.value : 'scheherazade';
		preview.style.fontFamily = fontStacks[ font ] || fontStacks.scheherazade;

		const sizeVal = sizeInput ? sizeInput.value : '24';
		const heightVal = heightInput ? heightInput.value : '45';
		preview.style.fontSize = sizeVal + 'pt';
		preview.style.lineHeight = heightVal + 'px';

		if ( specimenMeta ) {
			specimenMeta.textContent = sizeVal + 'pt / ' + heightVal + 'px';
		}

		const num = ( convertInput && convertInput.checked ) ? '١' : '1';
		const ayahStyle = ayahStyleSelect ? ayahStyleSelect.value : 'standard';
		const isLpmq = font === 'lpmq';
		let marker = ' (' + num + ')';
		if ( ayahStyle === 'ornate' ) {
			marker = isLpmq ? ( ' ' + num ) : ( ' ﴿' + num + '﴾' );
		} else if ( ayahStyle === 'end_of_ayah' ) {
			marker = isLpmq ? ( ' ' + num ) : ( ' ۝' + num );
		}
		preview.textContent = baseVerse + marker;

		if ( styleSelect && previewWrap ) {
			previewWrap.classList.remove( 'ngarab-preview-default', 'ngarab-preview-mushaf', 'ngarab-preview-callout', 'ngarab-preview-card' );
			previewWrap.classList.add( 'ngarab-preview-' + styleSelect.value );
		}

		if ( cardThemeSelect && themePill ) {
			const themeKey = cardThemeSelect.value || 'parchment';
			themePill.className = 'ngarab-theme-pill is-' + themeKey;
			themePill.textContent = themeLabels[ themeKey ] || themeLabels.parchment;
		}
	}

	[ select, styleSelect, ayahStyleSelect, cardThemeSelect, convertInput ].forEach( function( el ) {
		if ( el ) {
			el.addEventListener( 'change', updatePreview );
		}
	} );

	[ sizeInput, heightInput ].forEach( function( el ) {
		if ( el ) {
			el.addEventListener( 'input', updatePreview );
		}
	} );

	updatePreview();

	// Auto-dismiss floating "Settings saved" toast popover after 3.5 seconds.
	const savedNotice = document.querySelector( '.settings_page_ngarab #setting-error-settings_updated, .settings_page_ngarab .notice.settings-error.notice-success' );
	if ( savedNotice ) {
		setTimeout( function() {
			savedNotice.classList.add( 'ngarab-toast-out' );
			setTimeout( function() {
				if ( savedNotice.parentNode ) {
					savedNotice.parentNode.removeChild( savedNotice );
				}
			}, 280 );
		}, 3500 );
	}
} );
