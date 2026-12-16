=== (ng)Arab ===
Contributors: khoirulaksara
Donate link: https://paypal.me/gonzsky
Tags: arabic, font, quran, typography, lpmq
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 3.4.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Professional Arabic typography for WordPress with Quran Verse Fetcher, Mushaf card presets, interactive reader controls, Elementor & Gutenberg support.

== Description ==

**(ng)Arab** (pronounced 'Ngarab') is designed for bloggers, scholars, Islamic portals, and developers who want to display Quranic verses, Hadiths, and Arabic text with high-quality typography and zero performance bloat.

* **Quick Quran Verse Fetcher**: Insert any Quranic verse or verse range (up to 10 verses) directly from the Gutenberg Block sidebar — automatically fetching Arabic Uthmani script, Latin transliteration, Indonesian/English translation, and optional Murottal audio with WordPress transient caching.
* **4 Visual Style Presets**: Choose from **Minimalist**, **Mushaf Frame**, **Callout Accent**, and **Clean Card (Dark-Mode Aware)** globally or per block.
* **Interactive Reader Controls**: Optional lightweight reader toolbar allowing visitors to adjust font size (`A-` / `A+`), toggle **Harakat (diacritics)** on/off, and toggle translation visibility.
* **Copy, WhatsApp Share & Quote Card Export**: One-click Copy to Clipboard, Share to WhatsApp, and client-side **Save Image (PNG Quote Card)** generation.
* **Auto-Detect Arabic Text (Zero-Shortcode Mode)**: Optional global mode that automatically styles Arabic phrases in existing posts without needing shortcodes or blocks.
* **Gutenberg (Block API v3), Elementor & Classic Editor**: Native Gutenberg block, native Elementor widget, and Classic Editor TinyMCE modal.
* **6+ Professional Arabic Fonts & Responsive Sizing**: Includes local **LPMQ Isep Misbah** (WOFF2) plus Amiri, Amiri Quran, Lateef, Noto Nastaliq Urdu, and Scheherazade New — loaded strictly on demand with separate Desktop & Mobile font sizes.
* **Zero Bloat Performance**: CSS, JS, and Google Fonts load only on pages that actually use `(ng)Arab` (0 external requests when using local LPMQ font).

== Installation ==

1. Upload the `ngarab` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Use the **(ng)Arab** Gutenberg block, Elementor widget, `[ngarab]` shortcode, or enable **Auto-Detect Arabic** under **Settings -> (ng)Arab**.

== Frequently Asked Questions ==

= How do I use the shortcode with the new features? =
You can use the **(ng)Arab block** in Gutenberg or Elementor for the best experience. For shortcodes, use:
`[ngarab font="lpmq" style="mushaf" color="#1d2327" trans="Bismillah" trj="Dengan nama Allah" show_copy="1" show_share="1" reader_controls="1"] بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ [/ngarab]`

= Where can I change global fonts, mobile sizes, and Auto-Detect mode? =
Navigate to **Settings -> (ng)Arab** in your WordPress dashboard to customize Desktop/Mobile font sizes, default card style, Reader Controls, and Auto-Detect Arabic mode.

= Does this plugin slow down pages without Arabic text? =
No. `(ng)Arab` conditionally loads its stylesheet, scripts, and Google Fonts only on pages where an `(ng)Arab` block, shortcode, or auto-detected Arabic text is rendered.

== External Services ==

This plugin optionally connects to the following third-party services only when specific features are used:

1. **Google Fonts (`https://fonts.googleapis.com`)**: Loaded on demand only when a Google Arabic font (Amiri, Amiri Quran, Lateef, Noto Nastaliq Urdu, or Scheherazade New) is selected. When using the bundled local **LPMQ** font, no request is made to Google Fonts. [Google Privacy Policy](https://policies.google.com/privacy).
2. **AlQuran Cloud API (`https://api.alquran.cloud` & `https://cdn.islamic.network`)**: Called strictly inside the WordPress Block Editor when an editor manually clicks **Fetch Verse** in the Quick Quran Fetcher panel (never called automatically on frontend page loads). Responses are cached locally using WordPress transients for 7 days. [AlQuran Cloud](https://alquran.cloud/api).

== Screenshots ==

1. Arabic text displayed.
2. The settings page for customizing typography and selecting fonts.
3. Shortcode helper button in the editor toolbar.
4. Block editor interface.

== Upgrade Notice ==
= 3.4.3 =
Verified full compatibility with WordPress 7.2 (latest).

= 3.4.2 =
Added Inline Arabic Mode ([ngarab inline="1"]) so Arabic phrases sit neatly aligned inside Latin sentences without line breaks, plus refined Auto-Detect inline typography.

= 3.4.1 =
UX & bugfix polish: inline SVG icons on action buttons, middle default-size reset button with safe min/max zoom bounds, native LPMQ ayah ornament fix, tabbed Classic Editor modal with compact visual color picker, clean Basmalah stripping on Ayah 1, and multi-verse Murottal audio playlist support.

= 3.4.0 =
Enhanced Quran & Mushaf typography: Ayah number ornaments (﴿١﴾ / ۝١), full 114-Surah dropdown in Quick Quran Fetcher, 3 Quote Card PNG themes (Parchment, Emerald, Midnight), default Arabic numeral auto-conversion, and updated translations.

= 3.3.0 =
Major feature upgrade: Quick Quran Verse Fetcher, 4 Card Style Presets, Interactive Reader Controls (A-/A+, Harakat & Translation toggle), WhatsApp Share & PNG Quote Card export, Auto-Detect Arabic mode, native Elementor widget, and responsive Desktop/Mobile sizing.

= 3.2.0 =
Major performance, security, and WordPress 7.0 compatibility update: conditional asset loading, on-demand Google Fonts, Block API v3 support, and security hardening.

= 3.1.1 =
Tested up to: 7.0

= 3.1.0 =
Arabic Number Conversion & Enhanced RTL Editor. This update adds support for converting Western digits to Arabic numerals and improves the right-to-left editing experience.

= 3.0.0 =
Initial Official Release. This version includes full Gutenberg support, premium typography, and repository-compliant security updates.

== Changelog ==
= 3.4.3 =
* **Compatibility**: Tested and verified full compatibility with WordPress 7.2 (latest).
* **Improved — Smart Auto-Detect Alignment**: Standalone Arabic-only paragraphs are now automatically styled as right-aligned RTL blocks (`.ngarab-auto-arab-block`), while Arabic phrases inside Latin sentences remain inline (`.ngarab-auto-arab`).

= 3.4.2 =
* **New — Inline Arabic Mode (`inline="1"`)**: Embed Arabic words or phrases seamlessly inside Latin paragraphs (`[ngarab inline="1"]صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ[/ngarab]`) using an isolated RTL `<span>` that scales and aligns naturally with surrounding text.
* **Classic Editor**: Added an **Inline Mode** checkbox to the TinyMCE `(ng)Arab` dialog.
* **Improved — Auto-Detect Inline Alignment**: Refined `.ngarab-auto-arab` to inherit line-height and scale naturally (`1.25em`) inline within Latin paragraphs.

= 3.4.1 =
* **UI Polish**: Added crisp inline SVG icons to Listen/Pause, Copy, WhatsApp, and Save Image action buttons (zero external icon library overhead).
* **Reader Controls**: Added middle default-size reset button (`A-` | `A` | `A+`), safe min/max zoom limits with automatic disabled states, and proportional line-height scaling.
* **Fix — LPMQ Isep Misbah Ornaments**: Automatically avoids double ayah ornamentation when using the LPMQ font (which already includes native Mushaf numeral ornaments).
* **Fix — Classic Editor TinyMCE Modal**: Rebuilt dialog with native TinyMCE `tabpanel` layout (`Arabic Content` & `Style & Options`) and a compact 1-line visual color picker so it never overflows or collapses on shorter screens.
* **Fix — Quran Fetcher**: Stripped prepended API Basmalah from Ayah 1 (for surahs other than Al-Fatihah and At-Taubah) and added full multi-verse Murottal audio playlist playback with CDN fallback.

= 3.4.0 =
* **New — Mushaf Ayah Number Ornaments**: Format verse numbers automatically with Standard `(١)`, Mushaf Ornate Brackets `﴿١﴾`, or End-of-Ayah `۝١` globally in Settings or per block/shortcode (`ayah_style="ornate"`).
* **New — Full 114-Surah Selector**: Replaced the raw Surah number input in Quick Quran Fetcher with a complete dropdown of all 114 Surahs (`1. Al-Fatihah (الفاتحة)` to `114. An-Nas (الناس)`).
* **New — 3 Quote Card PNG Themes**: Choose between Warm Parchment & Gold, Emerald Classic (Islamic Green), and Midnight Gold (Dark Elegant) for the Save Image quote card generator.
* **Improved — Auto-Convert Arabic Numerals by Default**: Western digits (`0-9`) now automatically convert to Arabic numerals (`٠-٩`) out of the box across shortcodes, Gutenberg blocks, Elementor widgets, and Auto-Detect Arabic mode (can still be toggled off globally or per block).
* **i18n**: Updated `languages/ngarab.pot` with all 129 translatable strings.

= 3.3.0 =
* **New — Quick Quran Verse Fetcher**: Built-in Gutenberg sidebar tool backed by a cached WordPress REST proxy (`ngarab/v1/quran`) to fetch Arabic Uthmani text, transliteration, Indonesian/English translation, and optional Murottal audio.
* **New — 4 Visual Style Presets**: Added Minimalist, Mushaf Frame, Callout Accent, and Clean Card (Dark-Mode Aware) styles globally and per block/shortcode (`style="mushaf"`).
* **New — Interactive Reader Controls**: Added optional `A-`/`A+` font zoom, Harakat (diacritics) toggle, and Translation toggle toolbar (`reader_controls="1"`).
* **New — Share & Quote Card Export**: Added WhatsApp Share and client-side PNG Quote Card download buttons (`show_share="1"`) plus optional Murottal audio playback (`audio="..."`).
* **New — Auto-Detect Arabic Mode**: Added optional zero-shortcode mode in Settings to automatically style Arabic text in posts.
* **New — Native Elementor Widget**: Automatically registers an `(ng)Arab Arabic Text` widget when Elementor is active.
* **New — Responsive Per-Block Sizing**: Added Desktop & Mobile font size controls globally and per block/shortcode (`size`, `mobile_size`, `height`).
* **Enhanced Live Preview**: Upgraded WordPress Playground `blueprint.json` with an interactive showcase post.

= 3.2.0 =
* **Performance**: Conditional frontend asset loading, on-demand Google Fonts (removed render-blocking `@import`, added `font-display: swap`), reused WordPress core `clipboard` handle, removed per-request `get_file_data()` and `filemtime()` disk I/O, and restricted admin files/hooks to `is_admin()`.
* **Block Editor**: Upgraded `(ng)Arab` block to Block API v3 (`useBlockProps`) for full WordPress 6.3–7.0 iframed editor compatibility, synced saved defaults into the editor preview, fixed missing `align` and `convertNum` PHP attributes, and added a server-side fallback for legacy `ngarab/main` blocks.
* **Security & Bug Fixes**: Added strict sanitization for shortcode attributes and content (`wp_kses_post`), capability checks on Settings, fixed TinyMCE `copy="yes"` vs `show_copy="1"` mismatch (legacy alias preserved), guarded `wp.i18n` in Classic Editor, fixed rapid double-click on Copy button, and cleaned up all options in `uninstall.php`.

= 3.1.1 =
Tested up to: 7.0

= 3.1.0 =
* **Arabic Number Conversion**: Added feature to convert Western digits (0-9) to Arabic numerals (٠-٩).
* **Text Alignment**: Added option for Left, Center, and Right alignment.
* **Global Settings**: Added a toggle for global number conversion control.
* **Shortcode & Block Support**: New `convert_num` and `align` attributes.
* **Enhanced RTL Editor**: Improved right-to-left support and font styling in the editor modals.
* **Font Update**: Optimized font stacks and set Scheherazade New as the default font.

= 3.0.0 =
* **Initial Official Release**.
* **Gutenberg Ready**: Full support for the Block Editor with a native (ng)Arab block.
* **Classic Editor Support**: Integrated TinyMCE shortcode generator.
* **Premium Typography**: 6+ professional Arabic fonts including LPMQ, Amiri, and Lateef.
* **Advanced Features**: Live transliteration, translation, and color customization.
* **User Experience**: One-click Copy to Clipboard functionality and live font previews.
* **Performance**: Optimized WOFF2 font loading and clean, modular script architecture.
* **Compliance**: 100% WordPress.org guideline compliant code, security, and sanitization.

= 2.0.0 (Internal Release - 2015) =
* **Performance Optimization:** Migrated font assets from .ttf to .woff2 format for significantly faster loading times and smaller file sizes.
* Improved cross-browser compatibility for Arabic script rendering.

= 1.0.0 (Private Release - 2014) =
* Initial private release for internal projects and specific clients.
* Core features for converting Latin text to (ng)Arab characters.
* Basic selection of calligraphy-style fonts.