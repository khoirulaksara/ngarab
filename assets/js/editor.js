( function() {
	const __ = ( window.wp && window.wp.i18n && typeof window.wp.i18n.__ === 'function' )
		? window.wp.i18n.__
		: function( text ) {
			return text;
		};

	const escapeAttr = function( value ) {
		return String( value ).replace( /"/g, '&quot;' );
	};

	tinymce.create( 'tinymce.plugins.ngarab', {
		init: function( ed, url ) {
			ed.addButton( 'ngarab', {
				title: __( 'Insert (ng)Arab Shortcode', 'ngarab' ),
				cmd: 'ngarab_insert_shortcode',
				image: url + '/../icon.svg',
				text: '(ng)Arab'
			} );

			ed.addCommand( 'ngarab_insert_shortcode', function() {
				ed.windowManager.open( {
					title: __( 'Insert Arabic Text', 'ngarab' ),
					bodyType: 'tabpanel',
					width: Math.min( 520, Math.max( 340, window.innerWidth - 40 ) ),
					height: 450,
					body: [
						{
							title: __( 'Arabic Content', 'ngarab' ),
							type: 'form',
							items: [
								{
									type: 'container',
									label: __( 'Preview', 'ngarab' ),
									html: '<div id="ngarab-mce-preview" class="mce-ngarab-preview" style="font-family: \'Scheherazade New\', serif; direction: rtl; text-align: right; width: 100%;">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ (١)</div>'
								},
								{
									type: 'listbox',
									name: 'quick_symbol',
									label: __( 'Quick Honorific', 'ngarab' ),
									values: [
										{ text: __( '— Insert Islamic Symbol —', 'ngarab' ), value: '' },
										{ text: 'SAW — ﷺ', value: 'ﷺ' },
										{ text: 'SAW (Lengkap) — صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ', value: 'صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ' },
										{ text: 'Jalla Jalaluhu — ﷻ', value: 'ﷻ' },
										{ text: 'SWT — سُبْحَانَهُ وَتَعَالَى', value: 'سُبْحَانَهُ وَتَعَالَى' },
										{ text: 'Azza wa Jalla — عَزَّ وَجَلَّ', value: 'عَزَّ وَجَلَّ' },
										{ text: 'AS (Laki-laki) — عَلَيْهِ السَّلَامُ', value: 'عَلَيْهِ السَّلَامُ' },
										{ text: 'AS (Wanita) — عَلَيْهَا السَّلَامُ', value: 'عَلَيْهَا السَّلَامُ' },
										{ text: 'AS (Berdua) — عَلَيْهِمَا السَّلَامُ', value: 'عَلَيْهِمَا السَّلَامُ' },
										{ text: 'AS (Jamak) — عَلَيْهِمُ السَّلَامُ', value: 'عَلَيْهِمُ السَّلَامُ' },
										{ text: 'RA (Laki-laki) — رَضِيَ اللَّهُ عَنْهُ', value: 'رَضِيَ اللَّهُ عَنْهُ' },
										{ text: 'RA (Wanita) — رَضِيَ اللَّهُ عَنْهَا', value: 'رَضِيَ اللَّهُ عَنْهَا' },
										{ text: 'RA (Berdua) — رَضِيَ اللَّهُ عَنْهُمَا', value: 'رَضِيَ اللَّهُ عَنْهُمَا' },
										{ text: 'RA (Jamak) — رَضِيَ اللَّهُ عَنْهُمْ', value: 'رَضِيَ اللَّهُ عَنْهُمْ' },
										{ text: 'Rahimahullah — رَحِمَهُ اللَّهُ', value: 'رَحِمَهُ اللَّهُ' },
										{ text: 'Hafizhahullah — حَفِظَهُ اللَّهُ', value: 'حَفِظَهُ اللَّهُ' },
										{ text: 'Basmalah — ﷽', value: '﷽' }
									],
									onselect: function() {
										var sym = this.value();
										if ( ! sym ) {
											return;
										}
										var textarea = document.querySelector( '.mce-ngarab-rtl-textarea textarea, textarea.mce-ngarab-rtl-textarea' );
										if ( textarea ) {
											textarea.value = textarea.value ? ( textarea.value + ' ' + sym ) : sym;
											textarea.focus();
										}
										this.value( '' );
									}
								},
								{
									type: 'textbox',
									name: 'arabic_text',
									label: __( 'Arabic Text', 'ngarab' ),
									multiline: true,
									minWidth: 320,
									minHeight: 90,
									classes: 'ngarab-rtl-textarea'
								},
								{
									type: 'textbox',
									name: 'trans_text',
									label: __( 'Transliteration', 'ngarab' )
								},
								{
									type: 'textbox',
									name: 'trj_text',
									label: __( 'Translation', 'ngarab' )
								},
								{
									type: 'textbox',
									name: 'tafsir_text',
									label: __( 'Tafsir / Notes', 'ngarab' )
								}
							]
						},
						{
							title: __( 'Style & Options', 'ngarab' ),
							type: 'form',
							items: [
								{
									type: 'listbox',
									name: 'font_family',
									label: __( 'Font', 'ngarab' ),
									values: [
										{ text: __( 'Default (from Settings)', 'ngarab' ), value: '' },
										{ text: __( 'LPMQ Isep Misbah', 'ngarab' ), value: 'lpmq' },
										{ text: __( 'Amiri', 'ngarab' ), value: 'amiri' },
										{ text: __( 'Amiri Quran', 'ngarab' ), value: 'amiri-quran' },
										{ text: __( 'Lateef', 'ngarab' ), value: 'lateef' },
										{ text: __( 'Noto Nastaliq Urdu', 'ngarab' ), value: 'noto-nastaliq' },
										{ text: __( 'Scheherazade New', 'ngarab' ), value: 'scheherazade' }
									],
									onselect: function() {
										var fontStacks = {
											lpmq: "'LPMQ', serif",
											amiri: "'Amiri', serif",
											'amiri-quran': "'Amiri Quran', 'Amiri', serif",
											lateef: "'Lateef', cursive",
											'noto-nastaliq': "'Noto Nastaliq Urdu', cursive",
											scheherazade: "'Scheherazade New', serif"
										};
										var fontValue = this.value();
										var previewEl = document.getElementById( 'ngarab-mce-preview' );
										if ( previewEl ) {
											var family = fontStacks[ fontValue ] || fontStacks.scheherazade;
											previewEl.style.setProperty( 'font-family', family, 'important' );
										}
									}
								},
								{
									type: 'listbox',
									name: 'style_preset',
									label: __( 'Card Style', 'ngarab' ),
									values: [
										{ text: __( 'Default (from Settings)', 'ngarab' ), value: '' },
										{ text: __( 'Minimalist', 'ngarab' ), value: 'default' },
										{ text: __( 'Mushaf Frame', 'ngarab' ), value: 'mushaf' },
										{ text: __( 'Callout Accent', 'ngarab' ), value: 'callout' },
										{ text: __( 'Clean Card', 'ngarab' ), value: 'card' }
									]
								},
								{
									type: 'listbox',
									name: 'ayah_style',
									label: __( 'Ayah Ornament', 'ngarab' ),
									values: [
										{ text: __( 'Default (from Settings)', 'ngarab' ), value: '' },
										{ text: __( 'Standard — (١)', 'ngarab' ), value: 'standard' },
										{ text: __( 'Mushaf — ﴿١﴾', 'ngarab' ), value: 'ornate' },
										{ text: __( 'End-of-Ayah — ۝١', 'ngarab' ), value: 'end_of_ayah' }
									]
								},
								{
									type: 'listbox',
									name: 'text_align',
									label: __( 'Text Align', 'ngarab' ),
									values: [
										{ text: __( 'Right', 'ngarab' ), value: 'right' },
										{ text: __( 'Center', 'ngarab' ), value: 'center' },
										{ text: __( 'Left', 'ngarab' ), value: 'left' }
									],
									onselect: function() {
										var align = this.value();
										var previewEl = document.getElementById( 'ngarab-mce-preview' );
										if ( previewEl ) {
											previewEl.style.setProperty( 'text-align', align, 'important' );
										}
									}
								},
								{
									type: 'container',
									label: __( 'Arabic Color', 'ngarab' ),
									html: '<div style="display:flex;align-items:center;gap:8px;"><input type="color" id="ngarab-mce-color-picker" value="#1d2327" style="width:36px;height:28px;padding:1px;border:1px solid #ccc;border-radius:4px;cursor:pointer;background:#fff;" /><input type="text" id="ngarab-mce-color-hex" placeholder="#1d2327 (default)" style="width:140px;height:28px;padding:0 8px;border:1px solid #ccc;border-radius:4px;font-size:13px;" /><button type="button" id="ngarab-mce-color-clear" style="height:28px;padding:0 8px;border:1px solid #ccc;border-radius:4px;background:#f7f7f7;cursor:pointer;font-size:12px;">' + __( 'Reset', 'ngarab' ) + '</button></div>'
								},
								{
									type: 'checkbox',
									name: 'is_inline',
									label: __( 'Inline Mode', 'ngarab' ),
									text: __( 'Align inline within Latin text', 'ngarab' )
								},
								{
									type: 'checkbox',
									name: 'show_copy',
									label: __( 'Copy Button', 'ngarab' ),
									text: __( 'Activate', 'ngarab' )
								},
								{
									type: 'checkbox',
									name: 'show_share',
									label: __( 'Share & Card', 'ngarab' ),
									text: __( 'WhatsApp + Save Image', 'ngarab' )
								},
								{
									type: 'checkbox',
									name: 'reader_controls',
									label: __( 'Reader Bar', 'ngarab' ),
									text: __( 'A-/A+ & Harakat Toggle', 'ngarab' )
								},
								{
									type: 'checkbox',
									name: 'convert_num',
									label: __( 'Arabic Numbers', 'ngarab' ),
									text: __( '0-9 to ٠-٩', 'ngarab' ),
									checked: true
								}
							]
						}
					],
					onOpen: function() {
						// Force RTL styling on the Arabic textarea and wire the compact visual color picker.
						setTimeout( function() {
							var textareas = document.querySelectorAll( '.mce-ngarab-rtl-textarea textarea, textarea.mce-ngarab-rtl-textarea' );
							textareas.forEach( function( textarea ) {
								textarea.style.setProperty( 'direction', 'rtl', 'important' );
								textarea.style.setProperty( 'text-align', 'right', 'important' );
								textarea.style.setProperty( 'unicode-bidi', 'plaintext', 'important' );
								textarea.style.setProperty( 'font-size', '20px', 'important' );
								textarea.style.setProperty( 'font-family', '"Scheherazade New", "LPMQ", "Amiri", serif', 'important' );
							} );

							var picker = document.getElementById( 'ngarab-mce-color-picker' );
							var hexInput = document.getElementById( 'ngarab-mce-color-hex' );
							var clearBtn = document.getElementById( 'ngarab-mce-color-clear' );
							var previewEl = document.getElementById( 'ngarab-mce-preview' );

							if ( picker && hexInput ) {
								picker.addEventListener( 'input', function() {
									hexInput.value = picker.value;
									if ( previewEl ) {
										previewEl.style.color = picker.value;
									}
								} );
								hexInput.addEventListener( 'input', function() {
									var val = hexInput.value.trim();
									if ( /^#[0-9a-fA-F]{6}$/.test( val ) ) {
										picker.value = val;
										if ( previewEl ) {
											previewEl.style.color = val;
										}
									}
								} );
							}
							if ( clearBtn && hexInput ) {
								clearBtn.addEventListener( 'click', function() {
									hexInput.value = '';
									if ( previewEl ) {
										previewEl.style.color = '';
									}
								} );
							}
						}, 100 );
					},
					onsubmit: function( e ) {
						var arabicText = e.data.arabic_text || '';
						var font = e.data.font_family;
						var hexEl = document.getElementById( 'ngarab-mce-color-hex' );
						var color = hexEl ? hexEl.value.trim() : '';
						var trans = e.data.trans_text;
						var trj = e.data.trj_text;
						var tafsir = e.data.tafsir_text;
						var align = e.data.text_align;
						var stylePreset = e.data.style_preset;
						var ayahStyle = e.data.ayah_style;

						var attrs = '';
						if ( font ) {
							attrs += ' font="' + escapeAttr( font ) + '"';
						}
						if ( stylePreset ) {
							attrs += ' style="' + escapeAttr( stylePreset ) + '"';
						}
						if ( ayahStyle ) {
							attrs += ' ayah_style="' + escapeAttr( ayahStyle ) + '"';
						}
						if ( color ) {
							attrs += ' color="' + escapeAttr( color ) + '"';
						}
						if ( align && align !== 'right' ) {
							attrs += ' align="' + escapeAttr( align ) + '"';
						}
						if ( trans ) {
							attrs += ' trans="' + escapeAttr( trans ) + '"';
						}
						if ( trj ) {
							attrs += ' trj="' + escapeAttr( trj ) + '"';
						}
						if ( tafsir ) {
							attrs += ' tafsir="' + escapeAttr( tafsir ) + '"';
						}
						if ( e.data.is_inline ) {
							attrs += ' inline="1"';
						}
						if ( e.data.show_copy ) {
							attrs += ' show_copy="1"';
						}
						if ( e.data.show_share ) {
							attrs += ' show_share="1"';
						}
						if ( e.data.reader_controls ) {
							attrs += ' reader_controls="1"';
						}

						attrs += e.data.convert_num ? ' convert_num="1"' : ' convert_num="0"';

						if ( arabicText.length > 0 ) {
							ed.insertContent( '[ngarab' + attrs + ']' + arabicText + '[/ngarab]' );
						}
					}
				} );
			} );
		}
	} );
	tinymce.PluginManager.add( 'ngarab', tinymce.plugins.ngarab );
} )();
