document.addEventListener( 'DOMContentLoaded', function() {
	const vars = window.ngarab_copy_vars || {};
	const copiedText = vars.copied_text || 'Copied!';
	const playText = vars.play_text || 'Listen';
	const pauseText = vars.pause_text || 'Pause';
	const siteName = vars.site_name || document.title || '';
	const cardThemeKey = vars.card_theme || 'parchment';

	const CARD_THEMES = {
		parchment: {
			bgStart: '#fdfbf7',
			bgEnd: '#f4efe4',
			border: '#c5a059',
			arabic: '#1d2327',
			translation: '#4a5568',
			footer: '#9a7b3e'
		},
		emerald: {
			bgStart: '#0f3d2e',
			bgEnd: '#09291f',
			border: '#d4af37',
			arabic: '#fdf8ec',
			translation: '#d6e4dc',
			footer: '#d4af37'
		},
		midnight: {
			bgStart: '#141926',
			bgEnd: '#0b0e17',
			border: '#d4af37',
			arabic: '#f7f3e8',
			translation: '#c4cbd9',
			footer: '#d4af37'
		}
	};

	// 1. Copy to Clipboard via WordPress core ClipboardJS.
	const ClipboardHandler = window.ClipboardJS || window.Clipboard;
	if ( typeof ClipboardHandler !== 'undefined' ) {
		const clipboard = new ClipboardHandler( '.arab-copy-btn' );

		clipboard.on( 'success', function( e ) {
			const button = e.trigger;
			const labelEl = button.querySelector( '.ngarab-btn-label' ) || button;
			if ( ! button.dataset.originalLabel ) {
				button.dataset.originalLabel = labelEl.textContent;
			}
			if ( button._ngarabCopyTimer ) {
				clearTimeout( button._ngarabCopyTimer );
			}

			button.classList.add( 'arab-copy-success' );
			labelEl.textContent = copiedText;

			button._ngarabCopyTimer = setTimeout( function() {
				button.classList.remove( 'arab-copy-success' );
				labelEl.textContent = button.dataset.originalLabel;
				button._ngarabCopyTimer = null;
			}, 2000 );

			e.clearSelection();
		} );
	}

	// Shared audio state so only one murottal plays at a time.
	let activeAudio = null;
	let activeAudioBtn = null;

	const PLAY_SVG_PATH = 'M8 5v14l11-7z';
	const PAUSE_SVG_PATH = 'M6 5h4v14H6zm8 0h4v14h-4z';

	const setAudioBtnState = function( btn, playing ) {
		const labelEl = btn.querySelector( '.ngarab-btn-label' ) || btn;
		const pathEl = btn.querySelector( 'svg path' );
		btn.classList.toggle( 'is-active', playing );
		btn.setAttribute( 'aria-pressed', playing ? 'true' : 'false' );
		labelEl.textContent = playing ? pauseText : playText;
		if ( pathEl ) {
			pathEl.setAttribute( 'd', playing ? PAUSE_SVG_PATH : PLAY_SVG_PATH );
		}
	};

	const stopActiveAudio = function() {
		if ( activeAudio ) {
			activeAudio.pause();
			activeAudio.currentTime = 0;
			activeAudio = null;
		}
		if ( activeAudioBtn ) {
			setAudioBtnState( activeAudioBtn, false );
			activeAudioBtn = null;
		}
	};

	// Helper: strip Arabic diacritics (harakat / tashkeel) from text nodes only.
	const HARAKAT_REGEX = /[\u0610-\u061A\u064B-\u065F\u0670\u06D6-\u06ED]/g;

	// Helper: wrap text for HTML5 Canvas Quote Card export.
	const wrapCanvasLines = function( ctx, text, maxWidth ) {
		const words = String( text || '' ).trim().split( /\s+/ );
		const lines = [];
		let current = '';

		for ( let i = 0; i < words.length; i++ ) {
			const test = current ? current + ' ' + words[ i ] : words[ i ];
			if ( ctx.measureText( test ).width > maxWidth && current ) {
				lines.push( current );
				current = words[ i ];
			} else {
				current = test;
			}
		}
		if ( current ) {
			lines.push( current );
		}
		return lines;
	};

	const downloadQuoteCard = function( container, arabicText, translationText ) {
		const width = 1080;
		const padding = 90;
		const maxTextWidth = width - padding * 2;
		const fontFamily = container.dataset.fontFamily || "'Scheherazade New', serif";

		const canvas = document.createElement( 'canvas' );
		const ctx = canvas.getContext( '2d' );
		if ( ! ctx ) {
			return;
		}

		// Measure lines first to compute dynamic card height.
		ctx.font = '56px ' + fontFamily;
		const arabicLines = wrapCanvasLines( ctx, arabicText, maxTextWidth );
		ctx.font = '28px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
		const transLines = translationText ? wrapCanvasLines( ctx, translationText, maxTextWidth ) : [];

		const arabicBlockHeight = arabicLines.length * 96;
		const transBlockHeight = transLines.length ? ( transLines.length * 42 + 48 ) : 0;
		const height = Math.max( 620, padding * 2 + arabicBlockHeight + transBlockHeight + 90 );

		canvas.width = width;
		canvas.height = height;

		// Background gradient based on selected theme.
		const palette = CARD_THEMES[ cardThemeKey ] || CARD_THEMES.parchment;
		const grad = ctx.createLinearGradient( 0, 0, width, height );
		grad.addColorStop( 0, palette.bgStart );
		grad.addColorStop( 1, palette.bgEnd );
		ctx.fillStyle = grad;
		ctx.fillRect( 0, 0, width, height );

		// Decorative double border.
		ctx.strokeStyle = palette.border;
		ctx.lineWidth = 4;
		ctx.strokeRect( 28, 28, width - 56, height - 56 );
		ctx.lineWidth = 1.5;
		ctx.strokeRect( 40, 40, width - 80, height - 80 );

		// Draw Arabic lines (RTL centered).
		ctx.fillStyle = palette.arabic;
		ctx.textAlign = 'center';
		ctx.direction = 'rtl';
		ctx.font = '56px ' + fontFamily;

		let y = padding + 64;
		arabicLines.forEach( function( line ) {
			ctx.fillText( line, width / 2, y );
			y += 96;
		} );

		// Draw Translation lines (LTR centered).
		if ( transLines.length ) {
			y += 24;
			ctx.direction = 'ltr';
			ctx.fillStyle = palette.translation;
			ctx.font = '28px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
			transLines.forEach( function( line ) {
				ctx.fillText( line, width / 2, y );
				y += 42;
			} );
		}

		// Footer branding.
		if ( siteName ) {
			ctx.direction = 'ltr';
			ctx.fillStyle = palette.footer;
			ctx.font = '600 22px -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
			ctx.fillText( siteName, width / 2, height - 62 );
		}

		const link = document.createElement( 'a' );
		link.download = 'ngarab-quote.png';
		link.href = canvas.toDataURL( 'image/png' );
		link.click();
	};

	// 2. Delegated event listener for Reader Controls, Audio, WhatsApp Share, and Quote Card.
	document.addEventListener( 'click', function( event ) {
		const target = event.target.closest( '.ngarab-tool-btn, .ngarab-action-btn' );
		if ( ! target ) {
			return;
		}

		const container = target.closest( '.arab-container' );
		if ( ! container ) {
			return;
		}

		const arabEl = container.querySelector( '.arab' );

		const updateZoomState = function( nextSize ) {
			const defaultSize = parseInt( container.dataset.defaultFontSize || '24', 10 );
			const defaultMobile = parseInt( container.dataset.defaultMobileSize || '20', 10 );
			const minSize = Math.max( 14, defaultSize - 10 );
			const maxSize = Math.min( 44, defaultSize + 16 );
			const clamped = Math.min( maxSize, Math.max( minSize, nextSize ) );
			const diff = clamped - defaultSize;
			const mobileNext = Math.min( 36, Math.max( 14, defaultMobile + diff ) );
			const lineHeightNext = Math.round( clamped * 1.85 );

			container.dataset.fontSize = String( clamped );
			container.style.setProperty( '--ng-arab-font-size', clamped + 'pt' );
			container.style.setProperty( '--ng-arab-mobile-font-size', mobileNext + 'pt' );
			container.style.setProperty( '--ng-arab-line-height', lineHeightNext + 'px' );

			const zoomOutBtn = container.querySelector( '.ngarab-zoom-out' );
			const zoomInBtn = container.querySelector( '.ngarab-zoom-in' );
			const zoomResetBtn = container.querySelector( '.ngarab-zoom-reset' );
			if ( zoomOutBtn ) {
				zoomOutBtn.disabled = clamped <= minSize;
			}
			if ( zoomInBtn ) {
				zoomInBtn.disabled = clamped >= maxSize;
			}
			if ( zoomResetBtn ) {
				zoomResetBtn.classList.toggle( 'is-active', clamped === defaultSize );
			}
		};

		// Font size reset to default (middle A button).
		if ( target.classList.contains( 'ngarab-zoom-reset' ) ) {
			const defaultSize = parseInt( container.dataset.defaultFontSize || '24', 10 );
			updateZoomState( defaultSize );
			return;
		}

		// Font size zoom (A+ / A-) with min/max bounds.
		if ( target.classList.contains( 'ngarab-zoom-in' ) || target.classList.contains( 'ngarab-zoom-out' ) ) {
			const current = parseInt( container.dataset.fontSize || container.dataset.defaultFontSize || '24', 10 );
			const delta = target.classList.contains( 'ngarab-zoom-in' ) ? 2 : -2;
			updateZoomState( current + delta );
			return;
		}

		// Toggle Harakat (diacritics).
		if ( target.classList.contains( 'ngarab-toggle-harakat' ) && arabEl ) {
			const stripped = target.getAttribute( 'aria-pressed' ) === 'true';
			if ( ! arabEl.dataset.originalHtml ) {
				arabEl.dataset.originalHtml = arabEl.innerHTML;
			}

			if ( stripped ) {
				arabEl.innerHTML = arabEl.dataset.originalHtml;
				target.setAttribute( 'aria-pressed', 'false' );
				target.classList.remove( 'is-active' );
			} else {
				const walker = document.createTreeWalker( arabEl, NodeFilter.SHOW_TEXT, null );
				let node;
				while ( ( node = walker.nextNode() ) ) {
					node.nodeValue = node.nodeValue.replace( HARAKAT_REGEX, '' );
				}
				target.setAttribute( 'aria-pressed', 'true' );
				target.classList.add( 'is-active' );
			}
			return;
		}

		// Toggle Tajweed Colors (on/off without mutating DOM).
		if ( target.classList.contains( 'ngarab-toggle-tajweed' ) ) {
			const turnedOff = container.classList.toggle( 'ngarab-tajweed-off' );
			target.setAttribute( 'aria-pressed', turnedOff ? 'false' : 'true' );
			target.classList.toggle( 'is-active', ! turnedOff );
			return;
		}

		// Toggle Translation / Transliteration meta.
		if ( target.classList.contains( 'ngarab-toggle-meta' ) ) {
			const metaEl = container.querySelector( '.arab-meta' );
			if ( ! metaEl ) {
				return;
			}
			const hidden = metaEl.classList.toggle( 'ngarab-hidden' );
			target.setAttribute( 'aria-pressed', hidden ? 'true' : 'false' );
			target.classList.toggle( 'is-active', hidden );
			return;
		}

		// Audio Murottal Play/Pause (supports single URL or comma-separated verse playlist).
		if ( target.classList.contains( 'ngarab-audio-btn' ) ) {
			const rawUrls = ( target.dataset.audioUrl || '' ).split( ',' ).map( function( u ) {
				return u.trim();
			} ).filter( Boolean );
			if ( ! rawUrls.length ) {
				return;
			}

			if ( activeAudioBtn === target && activeAudio ) {
				stopActiveAudio();
				return;
			}

			stopActiveAudio();
			let trackIndex = 0;
			activeAudioBtn = target;
			setAudioBtnState( target, true );

			const playTrack = function( index ) {
				if ( activeAudioBtn !== target || index >= rawUrls.length ) {
					stopActiveAudio();
					return;
				}
				const audio = new Audio( rawUrls[ index ] );
				activeAudio = audio;
				audio.addEventListener( 'ended', function() {
					trackIndex += 1;
					playTrack( trackIndex );
				} );
				audio.addEventListener( 'error', stopActiveAudio );
				audio.play().catch( stopActiveAudio );
			};

			playTrack( trackIndex );
			return;
		}

		// WhatsApp Share.
		if ( target.classList.contains( 'ngarab-wa-btn' ) ) {
			const arabicText = target.dataset.arabic || '';
			const translationText = target.dataset.translation || '';
			const parts = [ arabicText ];
			if ( translationText ) {
				parts.push( translationText );
			}
			parts.push( window.location.href );
			const waUrl = 'https://wa.me/?text=' + encodeURIComponent( parts.join( '\n\n' ) );
			window.open( waUrl, '_blank', 'noopener,noreferrer' );
			return;
		}

		// Save Quote Card PNG.
		if ( target.classList.contains( 'ngarab-card-btn' ) ) {
			downloadQuoteCard( container, target.dataset.arabic || '', target.dataset.translation || '' );
		}
	} );
} );
