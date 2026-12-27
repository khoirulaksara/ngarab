( function() {
	const { registerBlockType } = wp.blocks;
	const { RichText, InspectorControls, PanelColorSettings, useBlockProps, RichTextToolbarButton } = wp.blockEditor;
	const { PanelBody, SelectControl, ComboboxControl, ToggleControl, RangeControl, TextControl, TextareaControl, Button, Notice, BaseControl, Popover } = wp.components;
	const { Fragment, createElement, useState } = wp.element;
	const { __ } = wp.i18n;
	const apiFetch = wp.apiFetch;

	const defaults = window.ngarabBlockDefaults || {
		defaultFont: 'scheherazade',
		defaultStyle: 'default',
		defaultFontSize: 24,
		defaultMobileFontSize: 20,
		defaultLineHeight: 45,
		defaultConvertNum: true,
		defaultReaderControls: false
	};

	const ISLAMIC_SYMBOLS = Array.isArray( defaults.honorificSymbols ) && defaults.honorificSymbols.length
		? defaults.honorificSymbols
		: [
			{ code: 'saw', symbol: 'ﷺ', label: "Sallallahu 'alayhi wa sallam (SAW)", group: 'Sallallahu' },
			{ code: 'swt', symbol: '﷾', label: "Subhanahu wa Ta'ala (SWT)", group: 'Allah' },
			{ code: 'as', symbol: '﵇', label: "'Alayhis salam (AS)", group: 'As-Salam' },
			{ code: 'ra', symbol: '﵁', label: "Radiyallahu 'anhu (RA)", group: 'Radiyallahu' },
			{ code: 'rh', symbol: '﵀', label: 'Rahimahullah (RH)', group: 'Rahimahullah' },
			{ code: 'qas', symbol: '\uE92A', label: 'Qaddasallahu sirrahu', group: 'Qaddasallahu' },
			{ code: 'hf', symbol: '\uE931', label: 'Hafizahullah', group: 'Hafizahullah' }
		];

	const filterHonorifics = function( query ) {
		const q = String( query || '' ).trim().toLowerCase();
		if ( ! q ) {
			return ISLAMIC_SYMBOLS;
		}
		return ISLAMIC_SYMBOLS.filter( function( item ) {
			return item.code.toLowerCase().indexOf( q ) !== -1
				|| item.label.toLowerCase().indexOf( q ) !== -1
				|| ( item.group && item.group.toLowerCase().indexOf( q ) !== -1 );
		} );
	};

	const NGARAB_ICON_SVG = createElement(
		'svg',
		{ width: 20, height: 20, viewBox: '0 0 153 171' },
		createElement( 'path', {
			fill: 'currentColor',
			d: 'M70.3,34.2c8.9-3.6,19.6-1.7,26.8,4.8c9.7,8.7,18.6,18.2,27.1,27.9c4.9,5.5,8.5,12.7,7.4,20.3 c-1.2,8.1-5.3,15.8-10.8,21.8c0.5,0.9,1.1,1.7,1.1,2.8c-1.1,0.3-1.9-0.5-2.8-0.9c-2.5,3.8-6.1,6.8-9,10.3 c-6.2,7.5-13,14.9-22.2,18.6c-9.3,3.8-20,1.6-28.5-3.2c-10.4-6-17.8-15.5-25.4-24.5c-5.5-6.7-9.7-15.2-8.6-24.1 c1.2-10.5,7.8-19.2,13.9-27.4C47.7,49.8,57.4,39.2,70.3,34.2 M81.7,47.9C76,50.6,70.8,55,67.5,60.5c-2.4,4.2-4.4,9.3-2.8,14.1 c1.3,3.5,5.1,4.8,8.4,5.4c-9.6,8.1-19.8,17.2-22.8,29.9c-1.6,5.3,0.9,12.3,6.6,13.9c5.5,1.3,9-4.5,14.1-4.9 c5.5-0.4,11.2-0.7,16.5-2.6c3.5-1.3,7.7-2.7,9.1-6.5c-2.7-0.1-5.2,1.1-7.8,1.8c-5.8,1.5-11.9,2.2-17.9,1.4 c-3.5-0.6-7.3-2.3-8.6-5.9c-1.6-4.6,0.4-9.6,3.4-13.2c5.5-6.6,13-11.1,19.8-16.2c4.5-3.5,9.3-6.6,13.6-10.3 c2.3-1.9,3.9-4.7,3.9-7.8c-4.1,0.8-7.2,4-10.6,6.2c-4.8,3.4-10.9,5.6-16.7,4.2c-2.7-0.6-5.4-2.9-5-5.9c0.7-4.9,5.9-9.4,10.9-8 c2.4,1,2.4,3.8,3.3,5.9c3.2-2.4,6.7-5.7,7.1-9.9C91.6,47.1,85.5,46.2,81.7,47.9 M99.6,108.7c1.9-1.1,3.9-2.4,4.6-4.6 C102.2,105.1,99.8,106.2,99.6,108.7 M65.8,125.3c4.3,0.6,9.6-0.4,12.5-3.9C73.8,121.2,68.5,121,65.8,125.3z'
		} )
	);

	const fontOptions = [
		{ label: __( 'Default (from Settings)', 'ngarab' ), value: '' },
		{ label: __( 'LPMQ Isep Misbah', 'ngarab' ), value: 'lpmq' },
		{ label: __( 'Amiri', 'ngarab' ), value: 'amiri' },
		{ label: __( 'Amiri Quran', 'ngarab' ), value: 'amiri-quran' },
		{ label: __( 'Lateef', 'ngarab' ), value: 'lateef' },
		{ label: __( 'Noto Nastaliq Urdu', 'ngarab' ), value: 'noto-nastaliq' },
		{ label: __( 'Scheherazade New', 'ngarab' ), value: 'scheherazade' }
	];

	const styleOptions = [
		{ label: __( 'Default (from Settings)', 'ngarab' ), value: '' },
		{ label: __( 'Minimalist', 'ngarab' ), value: 'default' },
		{ label: __( 'Mushaf Frame', 'ngarab' ), value: 'mushaf' },
		{ label: __( 'Callout Accent', 'ngarab' ), value: 'callout' },
		{ label: __( 'Clean Card (Dark-Mode Aware)', 'ngarab' ), value: 'card' }
	];

	const ayahStyleOptions = [
		{ label: __( 'Default (from Settings)', 'ngarab' ), value: '' },
		{ label: __( 'Standard Parentheses — (١)', 'ngarab' ), value: 'standard' },
		{ label: __( 'Mushaf Ornate Brackets — ﴿١﴾', 'ngarab' ), value: 'ornate' },
		{ label: __( 'End-of-Ayah Symbol — ۝١', 'ngarab' ), value: 'end_of_ayah' }
	];

	const surahOptions = Array.isArray( defaults.surahOptions ) && defaults.surahOptions.length
		? defaults.surahOptions
		: [ { value: '1', label: '1. Al-Fatihah (الفاتحة)' } ];

	const languageOptions = Array.isArray( defaults.languageOptions ) && defaults.languageOptions.length
		? defaults.languageOptions
		: [
			{ label: __( 'Indonesian (Kemenag)', 'ngarab' ), value: 'id' },
			{ label: __( 'English (Sahih International)', 'ngarab' ), value: 'en' }
		];

	const reciterOptions = Array.isArray( defaults.reciterOptions ) && defaults.reciterOptions.length
		? defaults.reciterOptions
		: [ { label: __( 'Mishary Rashid Alafasy', 'ngarab' ), value: 'ar.alafasy' } ];

	const fontStacks = {
		lpmq: "'LPMQ', serif",
		amiri: "'Amiri', serif",
		'amiri-quran': "'Amiri Quran', 'Amiri', serif",
		lateef: "'Lateef', cursive",
		'noto-nastaliq': "'Noto Nastaliq Urdu', cursive",
		scheherazade: "'Scheherazade New', serif"
	};

	const getBlockProps = function( extraProps ) {
		if ( typeof useBlockProps === 'function' ) {
			return useBlockProps( extraProps );
		}
		return extraProps;
	};

	registerBlockType( 'ngarab/ngarab-block', {
		apiVersion: 3,
		title: __( '(ng)Arab', 'ngarab' ),
		icon: NGARAB_ICON_SVG,
		category: 'text',
		attributes: {
			arabText: { type: 'string', default: '' },
			font: { type: 'string', default: '' },
			stylePreset: { type: 'string', default: '' },
			ayahStyle: { type: 'string', default: '' },
			color: { type: 'string', default: '' },
			fontSize: { type: 'number', default: 0 },
			mobileFontSize: { type: 'number', default: 0 },
			lineHeight: { type: 'number', default: 0 },
			trans: { type: 'string', default: '' },
			trj: { type: 'string', default: '' },
			tafsir: { type: 'string', default: '' },
			tafsirLabel: { type: 'string', default: '' },
			audioUrl: { type: 'string', default: '' },
			showCopy: { type: 'boolean', default: false },
			showShare: { type: 'boolean', default: false },
			showTajweedLegend: { type: 'boolean', default: false },
			readerControls: { type: 'boolean', default: Boolean( defaults.defaultReaderControls ) },
			convertNum: { type: 'boolean', default: Boolean( defaults.defaultConvertNum ) },
			align: { type: 'string', default: 'right' }
		},
		edit: function( props ) {
			const {
				attributes: {
					arabText,
					font,
					stylePreset,
					ayahStyle,
					color,
					fontSize,
					mobileFontSize,
					lineHeight,
					trans,
					trj,
					tafsir,
					tafsirLabel,
					audioUrl,
					showCopy,
					showShare,
					showTajweedLegend,
					readerControls,
					convertNum,
					align
				},
				setAttributes
			} = props;

			const [ surahInput, setSurahInput ] = useState( '1' );
			const [ ayahInput, setAyahInput ] = useState( '1' );
			const [ endAyahInput, setEndAyahInput ] = useState( '' );
			const [ quranLang, setQuranLang ] = useState( 'id' );
			const [ quranReciter, setQuranReciter ] = useState( 'ar.alafasy' );
			const [ useTajweed, setUseTajweed ] = useState( false );
			const [ symbolSearch, setSymbolSearch ] = useState( '' );
			const [ isFetching, setIsFetching ] = useState( false );
			const [ fetchError, setFetchError ] = useState( '' );

			const handleFetchQuran = function() {
				if ( ! apiFetch ) {
					setFetchError( __( 'WordPress API Fetch is unavailable.', 'ngarab' ) );
					return;
				}
				const surah = parseInt( surahInput, 10 );
				const ayah = parseInt( ayahInput, 10 );
				const endAyah = endAyahInput ? parseInt( endAyahInput, 10 ) : 0;

				if ( ! surah || surah < 1 || surah > 114 || ! ayah || ayah < 1 ) {
					setFetchError( __( 'Please enter a valid Surah (1-114) and Ayah number.', 'ngarab' ) );
					return;
				}

				setIsFetching( true );
				setFetchError( '' );

				let path = '/ngarab/v1/quran?surah=' + surah
					+ '&ayah=' + ayah
					+ '&lang=' + encodeURIComponent( quranLang )
					+ '&reciter=' + encodeURIComponent( quranReciter )
					+ '&tajweed=' + ( useTajweed ? '1' : '0' );
				if ( endAyah && endAyah > ayah ) {
					path += '&end_ayah=' + endAyah;
				}

				apiFetch( { path: path } )
					.then( function( data ) {
						setAttributes( {
							arabText: data.arabText || '',
							trans: data.trans || '',
							trj: data.trj || '',
							audioUrl: data.audioUrl || '',
							showTajweedLegend: Boolean( data.tajweed )
						} );
					} )
					.catch( function( err ) {
						setFetchError( ( err && err.message ) ? err.message : __( 'Failed to fetch verse.', 'ngarab' ) );
					} )
					.finally( function() {
						setIsFetching( false );
					} );
			};

			const resolvedFontKey = font || defaults.defaultFont || 'scheherazade';
			const resolvedFontFamily = fontStacks[ resolvedFontKey ] || fontStacks.scheherazade;
			const resolvedStyle = stylePreset || defaults.defaultStyle || 'default';
			const resolvedSize = fontSize || defaults.defaultFontSize || 24;
			const resolvedHeight = lineHeight || defaults.defaultLineHeight || 45;

			const blockProps = getBlockProps( {
				className: 'ngarab-block-editor-wrap arab-container ngarab-style-' + resolvedStyle,
				style: {
					'--ng-arab-font-family': resolvedFontFamily,
					'--ng-arab-font-size': resolvedSize + 'pt',
					'--ng-arab-line-height': resolvedHeight + 'px',
					'--ng-arab-color': color || 'inherit',
					textAlign: align
				}
			} );

			return createElement(
				Fragment,
				null,
				createElement(
					InspectorControls,
					null,
					createElement(
						PanelBody,
						{ title: __( 'Quick Quran Fetcher', 'ngarab' ), initialOpen: false },
						fetchError
							? createElement( Notice, { status: 'error', isDismissible: false }, fetchError )
							: null,
						createElement( ComboboxControl || SelectControl, {
							label: __( 'Select Surah', 'ngarab' ),
							value: surahInput,
							options: surahOptions,
							onChange: function( val ) {
								if ( val ) {
									setSurahInput( val );
								}
							}
						} ),
						createElement( TextControl, {
							label: __( 'Start Ayah', 'ngarab' ),
							type: 'number',
							min: 1,
							max: 286,
							value: ayahInput,
							onChange: setAyahInput
						} ),
						createElement( TextControl, {
							label: __( 'End Ayah (Optional, max 10 verses)', 'ngarab' ),
							type: 'number',
							min: 1,
							max: 286,
							value: endAyahInput,
							onChange: setEndAyahInput
						} ),
						createElement( SelectControl, {
							label: __( 'Translation Language', 'ngarab' ),
							value: quranLang,
							options: languageOptions,
							onChange: setQuranLang
						} ),
						createElement( SelectControl, {
							label: __( 'Qari (Murottal Reciter)', 'ngarab' ),
							value: quranReciter,
							options: reciterOptions,
							onChange: setQuranReciter
						} ),
						createElement( ToggleControl, {
							label: __( 'Tajweed Color-Coded', 'ngarab' ),
							help: __( 'Highlight Ghunnah, Ikhfa, Idgham, Iqlab, Qalqalah, and Madd rules.', 'ngarab' ),
							checked: useTajweed,
							onChange: setUseTajweed
						} ),
						createElement(
							Button,
							{
								variant: 'primary',
								isBusy: isFetching,
								disabled: isFetching,
								onClick: handleFetchQuran
							},
							isFetching ? __( 'Fetching...', 'ngarab' ) : __( 'Fetch Verse', 'ngarab' )
						)
					),
					createElement(
						PanelBody,
						{ title: __( 'Islamic Symbols & Honorifics (61)', 'ngarab' ), initialOpen: false },
						createElement( TextControl, {
							placeholder: __( 'Search (saw, swt, as, ra, rh, qas, hf)...', 'ngarab' ),
							value: symbolSearch,
							onChange: setSymbolSearch
						} ),
						createElement(
							'div',
							{ style: { display: 'flex', flexWrap: 'wrap', gap: '6px', maxHeight: '220px', overflowY: 'auto' } },
							filterHonorifics( symbolSearch ).map( function( item ) {
								return createElement(
									Button,
									{
										key: item.code,
										variant: 'secondary',
										size: 'small',
										title: item.label + ' [ngarab sym="' + item.code + '"]',
										onClick: function() {
											const sep = arabText ? ' ' : '';
											setAttributes( { arabText: arabText + sep + item.symbol } );
										}
									},
									createElement( 'span', { className: 'ngarab-honorific', style: { fontSize: '20px', marginRight: '4px' } }, item.symbol ),
									item.code
								);
							} )
						)
					),
					createElement(
						PanelBody,
						{ title: __( 'Typography & Style', 'ngarab' ) },
						createElement( SelectControl, {
							label: __( 'Arabic Font', 'ngarab' ),
							value: font,
							options: fontOptions,
							onChange: function( val ) {
								setAttributes( { font: val } );
							}
						} ),
						createElement( SelectControl, {
							label: __( 'Card Style', 'ngarab' ),
							value: stylePreset,
							options: styleOptions,
							onChange: function( val ) {
								setAttributes( { stylePreset: val } );
							}
						} ),
						createElement( SelectControl, {
							label: __( 'Ayah Number Ornament', 'ngarab' ),
							value: ayahStyle,
							options: ayahStyleOptions,
							onChange: function( val ) {
								setAttributes( { ayahStyle: val } );
							}
						} ),
						createElement( SelectControl, {
							label: __( 'Text Alignment', 'ngarab' ),
							value: align,
							options: [
								{ label: __( 'Right', 'ngarab' ), value: 'right' },
								{ label: __( 'Center', 'ngarab' ), value: 'center' },
								{ label: __( 'Left', 'ngarab' ), value: 'left' }
							],
							onChange: function( val ) {
								setAttributes( { align: val } );
							}
						} ),
						createElement( RangeControl, {
							label: __( 'Desktop Font Size (pt, 0 = Default)', 'ngarab' ),
							value: fontSize,
							onChange: function( val ) {
								setAttributes( { fontSize: val || 0 } );
							},
							min: 0,
							max: 72
						} ),
						createElement( RangeControl, {
							label: __( 'Mobile Font Size (pt, 0 = Default)', 'ngarab' ),
							value: mobileFontSize,
							onChange: function( val ) {
								setAttributes( { mobileFontSize: val || 0 } );
							},
							min: 0,
							max: 60
						} ),
						createElement( RangeControl, {
							label: __( 'Line Height (px, 0 = Default)', 'ngarab' ),
							value: lineHeight,
							onChange: function( val ) {
								setAttributes( { lineHeight: val || 0 } );
							},
							min: 0,
							max: 140
						} )
					),
					createElement( PanelColorSettings, {
						title: __( 'Colors', 'ngarab' ),
						colorSettings: [
							{
								value: color,
								onChange: function( val ) {
									setAttributes( { color: val || '' } );
								},
								label: __( 'Arabic Text Color', 'ngarab' )
							}
						]
					} ),
					createElement(
						PanelBody,
						{ title: __( 'Meta & Interactive Controls', 'ngarab' ) },
						createElement(
							BaseControl,
							{ label: __( 'Transliteration', 'ngarab' ) },
							createElement( RichText, {
								tagName: 'div',
								placeholder: __( 'Enter transliteration...', 'ngarab' ),
								value: trans,
								onChange: function( val ) {
									setAttributes( { trans: val } );
								},
								style: {
									fontStyle: 'italic',
									marginBottom: '10px',
									padding: '10px',
									backgroundColor: '#fcfcfc',
									border: '1px solid #ddd',
									borderRadius: '4px'
								}
							} )
						),
						createElement(
							BaseControl,
							{ label: __( 'Translation (Terjemahan)', 'ngarab' ) },
							createElement( RichText, {
								tagName: 'div',
								placeholder: __( 'Enter translation...', 'ngarab' ),
								value: trj,
								onChange: function( val ) {
									setAttributes( { trj: val } );
								},
								style: {
									fontWeight: 'bold',
									padding: '10px',
									backgroundColor: '#fcfcfc',
									border: '1px solid #ddd',
									borderRadius: '4px'
								}
							} )
						),
						createElement( TextareaControl || TextControl, {
							label: __( 'Tafsir / Notes (Collapsible)', 'ngarab' ),
							help: __( 'Optional explanation shown inside an expandable accordion below the translation.', 'ngarab' ),
							value: tafsir,
							rows: 3,
							onChange: function( val ) {
								setAttributes( { tafsir: val } );
							}
						} ),
						tafsir
							? createElement( TextControl, {
								label: __( 'Tafsir Toggle Label', 'ngarab' ),
								placeholder: __( 'Read Tafsir / Notes', 'ngarab' ),
								value: tafsirLabel,
								onChange: function( val ) {
									setAttributes( { tafsirLabel: val } );
								}
							} )
							: null,
						createElement( TextControl, {
							label: __( 'Audio Murottal URL (Optional)', 'ngarab' ),
							value: audioUrl,
							placeholder: 'https://...',
							onChange: function( val ) {
								setAttributes( { audioUrl: val } );
							}
						} ),
						createElement( ToggleControl, {
							label: __( 'Show Copy Button', 'ngarab' ),
							checked: showCopy,
							onChange: function( val ) {
								setAttributes( { showCopy: val } );
							}
						} ),
						createElement( ToggleControl, {
							label: __( 'Show Share & Quote Card', 'ngarab' ),
							help: __( 'Adds WhatsApp Share and PNG Quote Card download buttons.', 'ngarab' ),
							checked: showShare,
							onChange: function( val ) {
								setAttributes( { showShare: val } );
							}
						} ),
						createElement( ToggleControl, {
							label: __( 'Show Reader Controls', 'ngarab' ),
							help: __( 'Lets visitors adjust font size (A-/A+) and toggle harakat/translation.', 'ngarab' ),
							checked: readerControls,
							onChange: function( val ) {
								setAttributes( { readerControls: val } );
							}
						} ),
						createElement( ToggleControl, {
							label: __( 'Show Tajweed Color Legend', 'ngarab' ),
							help: __( 'Display a compact Tajweed color key below the verse.', 'ngarab' ),
							checked: showTajweedLegend,
							onChange: function( val ) {
								setAttributes( { showTajweedLegend: val } );
							}
						} ),
						createElement( ToggleControl, {
							label: __( 'Convert Numbers', 'ngarab' ),
							help: __( 'Convert standard numbers (0-9) to Arabic (٠-٩)', 'ngarab' ),
							checked: convertNum,
							onChange: function( val ) {
								setAttributes( { convertNum: val } );
							}
						} )
					)
				),
				createElement(
					'div',
					blockProps,
					createElement( RichText, {
						tagName: 'div',
						className: 'arab',
						style: {
							fontFamily: resolvedFontFamily,
							color: color || 'inherit',
							textAlign: align,
							fontSize: resolvedSize + 'pt',
							lineHeight: resolvedHeight + 'px',
							direction: 'rtl',
							margin: '0'
						},
						value: arabText,
						onChange: function( val ) {
							setAttributes( { arabText: val } );
						},
						placeholder: __( 'أدخل النص العربي هنا...', 'ngarab' ),
						keepPlaceholderOnFocus: true
					} ),
					createElement(
						'div',
						{
							className: 'arab-meta',
							style: {
								marginTop: '10px',
								borderTop: '1px solid rgba(128,128,128,0.2)',
								paddingTop: '10px',
								textAlign: align === 'center' ? 'center' : ( align === 'right' ? 'right' : 'left' ),
								direction: 'ltr'
							}
						},
						createElement( RichText, {
							tagName: 'div',
							className: 'arab-trans',
							style: { fontStyle: 'italic', fontSize: '14px', marginBottom: '5px' },
							value: trans,
							onChange: function( val ) {
								setAttributes( { trans: val } );
							},
							placeholder: __( 'Enter transliteration here...', 'ngarab' )
						} ),
						createElement( RichText, {
							tagName: 'div',
							className: 'arab-trj',
							style: { fontWeight: '500', fontSize: '15px' },
							value: trj,
							onChange: function( val ) {
								setAttributes( { trj: val } );
							},
							placeholder: __( 'Enter translation here...', 'ngarab' )
						} )
					)
				)
			);
		},
		save: function() {
			return null; // Rendered dynamically via PHP.
		}
	} );

	// Legacy support for the old block name 'ngarab/main'.
	registerBlockType( 'ngarab/main', {
		apiVersion: 3,
		title: __( '(ng)Arab (Legacy)', 'ngarab' ),
		icon: 'translation',
		category: 'text',
		supports: {
			inserter: false // Hide from the inserter while preserving existing blocks.
		},
		attributes: {
			arabText: { type: 'string', default: '' },
			font: { type: 'string', default: '' },
			color: { type: 'string', default: '' },
			trans: { type: 'string', default: '' },
			trj: { type: 'string', default: '' },
			showCopy: { type: 'boolean', default: false }
		},
		edit: function( props ) {
			const legacyBlockProps = getBlockProps( {
				style: {
					padding: '20px',
					border: '1px solid #ffb900',
					backgroundColor: '#fff8e5',
					borderRadius: '8px',
					textAlign: 'center'
				}
			} );

			return createElement(
				'div',
				legacyBlockProps,
				createElement( 'p', { style: { margin: '10px 0', fontWeight: 'bold' } }, __( 'Legacy (ng)Arab Block Detected', 'ngarab' ) ),
				createElement( 'p', { style: { margin: '0 0 15px 0', fontSize: '13px' } }, __( 'This block uses an outdated ID. Please delete this and re-add the new (ng)Arab block.', 'ngarab' ) ),
				createElement( 'div', { style: { opacity: 0.5, fontStyle: 'italic' } }, props.attributes.arabText )
			);
		},
		save: function() {
			return null;
		}
	} );

	// Register Gutenberg RichText Inline Format button so writers can format Arabic inline inside any paragraph.
	if ( wp.richText && typeof wp.richText.registerFormatType === 'function' && typeof RichTextToolbarButton === 'function' ) {
		wp.richText.registerFormatType( 'ngarab/inline-arabic', {
			title: __( '(ng)Arab Inline', 'ngarab' ),
			tagName: 'span',
			className: 'arab-inline',
			attributes: {
				dir: 'dir',
				lang: 'lang'
			},
			edit: function( formatProps ) {
				const { isActive, value, onChange } = formatProps;
				const [ showSymbols, setShowSymbols ] = useState( false );
				const [ popoverSearch, setPopoverSearch ] = useState( '' );

				const insertHonorific = function( item ) {
					if ( typeof wp.richText.create === 'function' && typeof wp.richText.insert === 'function' ) {
						const fragment = wp.richText.create( {
							html: '<span class="arab-inline ngarab-honorific" dir="rtl" lang="ar" title="' + item.label.replace( /"/g, '&quot;' ) + '">' + item.symbol + '</span> '
						} );
						onChange( wp.richText.insert( value, fragment ) );
					}
					setShowSymbols( false );
				};

				return createElement(
					Fragment,
					null,
					createElement( RichTextToolbarButton, {
						icon: NGARAB_ICON_SVG,
						title: __( '(ng)Arab Inline Arabic', 'ngarab' ),
						isActive: isActive,
						onClick: function() {
							onChange(
								wp.richText.toggleFormat( value, {
									type: 'ngarab/inline-arabic',
									attributes: {
										dir: 'rtl',
										lang: 'ar'
									}
								} )
							);
						}
					} ),
					createElement( RichTextToolbarButton, {
						icon: createElement( 'span', { style: { fontSize: '15px', lineHeight: 1 } }, 'ﷺ' ),
						title: __( 'Insert Islamic Symbol / Honorific', 'ngarab' ),
						isActive: showSymbols,
						onClick: function() {
							setShowSymbols( ! showSymbols );
						}
					} ),
					showSymbols && Popover
						? createElement(
							Popover,
							{
								position: 'bottom center',
								onClose: function() {
									setShowSymbols( false );
								}
							},
							createElement(
								'div',
								{ style: { padding: '10px', width: '350px' } },
								createElement(
									'div',
									{ style: { fontWeight: 600, fontSize: '12px', marginBottom: '6px' } },
									__( 'Insert Islamic Honorific (61 Calligraphic Glyphs)', 'ngarab' )
								),
								createElement( TextControl, {
									placeholder: __( 'Search: saw, swt, as, ra, rh, qas, hf, karam...', 'ngarab' ),
									value: popoverSearch,
									onChange: setPopoverSearch
								} ),
								createElement(
									'div',
									{ style: { display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '6px', maxHeight: '240px', overflowY: 'auto' } },
									filterHonorifics( popoverSearch ).map( function( item ) {
										return createElement(
											Button,
											{
												key: item.code,
												variant: 'secondary',
												size: 'small',
												title: item.label + ' [ngarab sym="' + item.code + '"]',
												style: { justifyContent: 'space-between', height: 'auto', padding: '5px 8px' },
												onClick: function() {
													insertHonorific( item );
												}
											},
											createElement( 'span', { style: { fontSize: '11px', textAlign: 'left' } }, item.code ),
											createElement( 'span', { className: 'ngarab-honorific', style: { fontSize: '21px' } }, item.symbol )
										);
									} )
								)
							)
						)
						: null
				);
			}
		} );
	}
} )();

