document.addEventListener( 'DOMContentLoaded', function() {
	const select = document.getElementById( 'ngarab_font_family_select' );
	const styleSelect = document.getElementById( 'ngarab_default_style_select' );
	const ayahStyleSelect = document.getElementById( 'ngarab_ayah_style_select' );
	const sizeInput = document.querySelector( 'input[name="ngarab_font_size"]' );
	const heightInput = document.querySelector( 'input[name="ngarab_line_height"]' );
	const convertInput = document.querySelector( 'input[name="ngarab_convert_numbers"]' );
	const preview = document.getElementById( 'ngarab-settings-preview' );
	const previewWrap = document.getElementById( 'ngarab-preview-wrapper' );

	const fontStacks = {
		lpmq: "'LPMQ', serif",
		amiri: "'Amiri', serif",
		'amiri-quran': "'Amiri Quran', 'Amiri', serif",
		lateef: "'Lateef', cursive",
		'noto-nastaliq': "'Noto Nastaliq Urdu', cursive",
		scheherazade: "'Scheherazade New', serif"
	};

	const baseVerse = 'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ';

	function updatePreview() {
		if ( ! preview ) {
			return;
		}

		if ( select ) {
			const font = select.value;
			preview.style.fontFamily = fontStacks[ font ] || fontStacks.scheherazade;
		}

		if ( sizeInput ) {
			preview.style.fontSize = sizeInput.value + 'pt';
		}

		if ( heightInput ) {
			preview.style.lineHeight = heightInput.value + 'px';
		}

		const num = ( convertInput && convertInput.checked ) ? '١' : '1';
		const ayahStyle = ayahStyleSelect ? ayahStyleSelect.value : 'standard';
		const isLpmq = select && select.value === 'lpmq';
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
	}

	if ( select ) {
		select.addEventListener( 'change', updatePreview );
	}
	if ( styleSelect ) {
		styleSelect.addEventListener( 'change', updatePreview );
	}
	if ( ayahStyleSelect ) {
		ayahStyleSelect.addEventListener( 'change', updatePreview );
	}
	if ( sizeInput ) {
		sizeInput.addEventListener( 'input', updatePreview );
	}
	if ( heightInput ) {
		heightInput.addEventListener( 'input', updatePreview );
	}
	if ( convertInput ) {
		convertInput.addEventListener( 'change', updatePreview );
	}

	updatePreview();
} );
