=== (ng)Arab ===
Contributors: khoirulaksara
Donate link: https://paypal.me/gonzsky
Tags: arab, quran, lpmq, fetcher, typography
Requires at least: 5.8
Tested up to: 7.2
Stable tag: 3.7.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display Quranic verses, Hadiths, and Arabic text in WordPress with LPMQ & Google fonts, Quran fetcher, Mushaf presets, audio player, and inline RTL.

== Description ==

**(ng)Arab** helps you display Quranic verses, Hadiths, and Arabic text in WordPress with crisp, readable typography, automatic Arabic numeral conversion, and zero performance bloat.

= Key Features =

* **Quick Quran Verse Fetcher (114 Surahs, Tajweed & Qari Selector)**: Search and fetch any single Quranic verse or verse range (up to 10 verses) directly inside the Gutenberg Block sidebar — with optional **Tajweed Color-Coded** markup + color legend, **4 Qari reciters** (Alafasy, Al-Husary, As-Sudais, Abdul Basit), **6 translation languages** (Indonesian, English, Malay, Turkish, Urdu, French), and 7-day WordPress transient caching.
* **4 Visual Card Style Presets**: Switch between **Minimalist**, **Mushaf Frame**, **Callout Accent**, and **Clean Card (Dark-Mode Aware)** globally or per block/shortcode.
* **Mushaf Ayah Ornaments & Auto Arabic Numerals**: Convert Western digits (`0-9`) to Arabic numerals (`٠-٩`) automatically with Standard `(١)`, Mushaf Ornate Brackets `﴿١﴾`, or End-of-Ayah `۝١` formatting (automatically preventing double ornamentation on LPMQ Isep Misbah).
* **61 Calligraphic Islamic Honorifics (`ArabicHonorificsComplete`)**: Bundled lightweight WOFF2 calligraphic honorific font (69 KB, CC BY 4.0) with searchable 1-click picker in Gutenberg & Classic Editor and human-friendly shortcodes (`[ngarab sym="saw"]`, `[ngarab sym="swt"]`, `[ngarab sym="as"]`, `[ngarab sym="ra"]`, `[ngarab sym="rh"]`, `[ngarab sym="qas"]` *Qaddasallahu sirrahu*, `[ngarab sym="hf"]` *Hafizahullah*, `[ngarab sym="karam"]` *Karamallahu wajhah*, and 53 more).
* **Collapsible Tafsir / Notes Accordion**: Add optional concise tafsir or scholarly notes (`tafsir="..."`) inside an accessible, zero-JS expandable accordion below the translation.
* **Interactive Reader Controls**: Give visitors optional `A-` / `A` (reset) / `A+` font zoom controls, a **Harakat (diacritics)** toggle, a **Tajweed color** toggle, and a **Translation** toggle.
* **Audio Murottal, Copy, WhatsApp Share & PNG Quote Card**: Include lightweight SVG action buttons to play multi-verse Murottal playlists, copy Arabic text, share to WhatsApp, or download styled PNG quote cards (Warm Parchment, Emerald Classic, or Midnight Gold).
* **Inline Arabic Mode & Smart Auto-Detect**: Highlight any Arabic phrase inside a regular Gutenberg paragraph and click the **(ng)Arab Inline** toolbar button, use `[ngarab inline="1"]...[/ngarab]`, or enable **Auto-Detect Arabic** to automatically right-align standalone Arabic paragraphs while keeping mixed-sentence Arabic inline.

= Who Is (ng)Arab For? =

* Islamic blogs, dakwah portals, and pesantren or madrasah websites publishing Quranic verses and Hadiths.
* Scholars, educators, and students writing bilingual articles that mix Arabic script with Indonesian or English text.
* WordPress site owners who want clean Arabic typography (including official **LPMQ Isep Misbah**) without slowing down Core Web Vitals.

= Works With Your Favorite Editor =

* **Gutenberg Block Editor (Block API v3)**: Full iframed editor compatibility for WordPress 6.3–7.2 with live preview and built-in 114-Surah Quran Fetcher.
* **Elementor**: Native `(ng)Arab Arabic Text` widget automatically registered when Elementor is active.
* **Classic Editor (TinyMCE)**: Compact tabbed shortcode generator with a visual color picker and inline mode toggle.
* **Shortcode Everywhere**: Use `[ngarab]` in posts, pages, widgets, or custom templates.

= Built for Speed & Core Web Vitals =

* **Conditional Asset Loading**: CSS, JS, and Google Fonts load only on pages that actually render `(ng)Arab` content — zero overhead on regular pages.
* **Local WOFF2 Font Support**: Includes bundled **LPMQ Isep Misbah** (`.woff2`) with `font-display: swap` (0 external font requests when LPMQ is used), plus on-demand Amiri, Amiri Quran, Lateef, Noto Nastaliq Urdu, and Scheherazade New.
* **Responsive Desktop & Mobile Sizing**: Set separate Desktop and Mobile font sizes globally or per block.

== Installation ==

1. Upload the `ngarab` folder to the `/wp-content/plugins/` directory, or install directly from **Plugins -> Add New**.
2. Activate **(ng)Arab** through the **Plugins** menu in WordPress.
3. Configure your default font, Desktop/Mobile sizes, card style, Ayah ornament, Quote Card theme, and Auto-Detect mode under **Settings -> (ng)Arab**.
4. Insert Arabic text using the **(ng)Arab** Gutenberg block, Elementor widget, Classic Editor button, or `[ngarab]` shortcode.

== Frequently Asked Questions ==

= How do I fetch Quranic verses automatically without copy-pasting? =
Add the **(ng)Arab** block in the Gutenberg Block Editor, open the **Quick Quran Fetcher** panel in the right sidebar, select any of the 114 Surahs, enter the start (and optional end) Ayah, choose Indonesian or English translation, and click **Fetch Verse**.

= How do I display Arabic text inline inside a Latin paragraph? =
Add `inline="1"` to your shortcode: `Prophet Muhammad [ngarab inline="1" font="amiri"]صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ[/ngarab] said...` — or check **Inline Mode** in the Classic Editor modal. You can also enable **Auto-Detect Arabic** in Settings to style mixed Arabic phrases automatically.

= How do I combine Arabic text with calligraphic Islamic honorifics? =
Inside any `[ngarab]...[/ngarab]` block or `[ngarab inline="1"]...[/ngarab]` span, use curly-brace placeholders like `{saw}`, `{swt}`, `{as}`, `{ra}`, `{rh}`, `{qas}`, `{hf}`, or `{karam}` — for example: `[ngarab font="lpmq"]قَالَ رَسُولُ اللَّهِ {saw} إِنَّمَا الأَعْمَالُ بِالنِّيَّاتِ[/ngarab]`. In Latin paragraphs (especially on pages that also use `[ngarab]...[/ngarab]`), use `[ngarab_sym code="saw"]` (or `[ngarab_sym saw]`) so it never conflicts with enclosing `[ngarab]` tags. Raw Unicode honorific glyphs pasted into `[ngarab]` are also auto-wrapped in `ArabicHonorificsComplete` while preserving your chosen Arabic font (such as LPMQ or Amiri).

= How do I use the full shortcode with Mushaf style, audio, and reader controls? =
Use: `[ngarab font="lpmq" style="mushaf" ayah_style="ornate" trans="Bismillahirrahmanirrahim" trj="Dengan nama Allah..." show_copy="1" show_share="1" reader_controls="1"]بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ (1)[/ngarab]`

= Does (ng)Arab work with Gutenberg, Elementor, and Classic Editor? =
Yes. `(ng)Arab` includes a native Block API v3 Gutenberg block, a native Elementor widget (loaded only when Elementor is active), a tabbed Classic Editor TinyMCE modal, and the `[ngarab]` shortcode.

= Does this plugin slow down pages without Arabic text? =
No. `(ng)Arab` conditionally loads its stylesheet, scripts, and Google Fonts only on pages where an `(ng)Arab` block, shortcode, or auto-detected Arabic text is rendered.

= Why does LPMQ Isep Misbah look different for Ayah numbers? =
LPMQ Isep Misbah natively includes Mushaf ornamentation inside its Arabic numeral glyphs. When `font="lpmq"` is used with `ornate` or `end_of_ayah`, `(ng)Arab` automatically omits extra brackets so the verse numbers render cleanly without double ornaments.

== External Services ==

This plugin optionally connects to the following third-party services only when specific features are used:

1. **Google Fonts (`https://fonts.googleapis.com`)**: Loaded on demand only when a Google Arabic font (Amiri, Amiri Quran, Lateef, Noto Nastaliq Urdu, or Scheherazade New) is selected. When using the bundled local **LPMQ** font, no request is made to Google Fonts. [Google Privacy Policy](https://policies.google.com/privacy).
2. **AlQuran Cloud API (`https://api.alquran.cloud` & `https://cdn.islamic.network`)**: Called strictly inside the WordPress Block Editor when an editor manually clicks **Fetch Verse** in the Quick Quran Fetcher panel (never called automatically on frontend page loads). Responses are cached locally using WordPress transients for 7 days. [AlQuran Cloud](https://alquran.cloud/api).

== Font Credits & Licenses ==

* **Arabic Honorifics Complete**: Classical Thuluth/Naskh Islamic honorific ligature font by [eraduz](https://eraduz.github.io/ArabicHonorificsComplete/), built from artwork by **BaAlwi Heritage (ID)** (`baalwi-id/arabic-honorific-ligatures`), licensed under **CC BY 4.0** (Creative Commons Attribution 4.0 International).
* **LPMQ Isep Misbah**: Copyright © Lajnah Pentashihan Mushaf Al-Qur'an (LPMQ), Kementerian Agama Republik Indonesia ([lajnah.kemenag.go.id](https://lajnah.kemenag.go.id/)). Free for public, digital, and non-commercial use; commercial use requires permission from LPMQ Kemenag.
* **Amiri & Amiri Quran**: SIL Open Font License (OFL) 1.1.
* **Scheherazade New & Lateef**: SIL Open Font License (OFL) 1.1 (SIL International).
* **Noto Nastaliq Urdu**: SIL Open Font License (OFL) 1.1 (Google Fonts).

== Screenshots ==

1. Mushaf Frame with LPMQ Isep Misbah, Tajweed Color-Coded highlighting, Tajweed Legend, Reader Controls (A-/A/A+, Harakat, Translation), and Audio/Copy/WhatsApp/Save Image buttons.
2. Clean Admin Settings page for Desktop/Mobile font sizes, Card Styles, Ayah Ornaments, Quote Card PNG Themes, and Auto-Detect Arabic mode.
3. Callout Accent, Inline Arabic Mode aligned seamlessly inside Latin sentences, and Dark-Mode Aware Clean Card preset.
4. Native Gutenberg Block (Block API v3) with live Mushaf preview, 114-Surah Quick Quran Fetcher, Tajweed mode, and Qari selector.

== Upgrade Notice ==
= 3.7.2 =
Fixed Auto-Detect nested-div handling and updated honorific shortcode docs & WordPress Playground Live Demo to use collision-free [ngarab_sym code="saw"] alongside [ngarab]...[/ngarab].

= 3.7.1 =
Seamless Arabic + Honorific mixing! Use {saw}, {swt}, {qas}, {hf}, [ngarab_sym code="saw"], or paste raw honorific glyphs directly inside [ngarab]...[/ngarab] blocks without losing your LPMQ/Amiri Arabic font, plus a built-in 61-symbol reference card in Admin Settings.

= 3.7.0 =
Bundled ArabicHonorificsComplete (61 classical Thuluth/Naskh Islamic honorific ligatures including Qaddasallahu Sirrahu, Hafizahullah, Karamallahu Wajhah), searchable Gutenberg picker, and human-friendly [ngarab sym="saw"] shortcodes!

= 3.6.2 =
Upgraded Islamic Honorifics to true Unicode calligraphic ligature symbols (ﷺ, ﷻ, ﷾, ﷿, ﵇, ﵍, ﵉, ﵈, ﵁, ﵂, ﵃, ﵄, ﵀, ﵏, ﵎, ﷽) with automatic Scheherazade New calligraphic font fallback.

= 3.6.1 =
Clean release package optimization (significantly smaller plugin zip) and updated WordPress Playground Live Preview demo.

= 3.6.0 =
New v3.6.0 features: 16 Islamic Honorifics & Symbols 1-click picker (SAW, SWT, AS, RA, Rahimahullah, Hafizhahullah, Basmalah), Collapsible Tafsir/Notes accordion, Frontend Tajweed Color Toggle, complete 100% Indonesian translations, and Font Credits & Licenses documentation.

= 3.5.0 =
Major v3.5.0 release: Gutenberg RichText Inline Arabic toolbar button, Tajweed Color-Coded Quran mode with color legend, 4 Qari reciters, and 6 translation languages in Quick Quran Fetcher.

= 3.4.4 =
Added a polite, dismissible review prompt after 7 days of use, improved WordPress.org search tags, and restructured plugin documentation.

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
= 3.7.2 =
* **Fixed — Auto-Detect Nested HTML Depth Tracking**: Replaced the fixed-depth regex in `ngarab_auto_detect_arabic_content()` with an HTML tag-stack tracker so `.arab-container` blocks containing multiple nested elements (Reader Controls, Tajweed Legend, Tafsir accordion, Action Bar) are never partially re-wrapped.
* **Improved — Collision-Free Honorific Shortcode (`[ngarab_sym]`) & Playground Blueprint**: Updated Admin Settings reference, `readme.txt`, and WordPress Playground `blueprint.json` to use `[ngarab_sym code="..."]` alongside enclosing `[ngarab]...[/ngarab]` blocks (preventing WordPress's self-closing vs enclosing same-tag shortcode parser collision) and added full Tajweed color-coded examples (Ghunnah, Ikhfa, Idgham, Iqlab, Qalqalah, Madd).

= 3.7.1 =
* **New — Seamless Arabic + Honorific Mixing (`{code}` & `[ngarab_sym]`)**: Write `{saw}`, `{swt}`, `{as}`, `{ra}`, `{rh}`, `{qas}`, `{hf}`, `{karam}`, etc. (or `[ngarab_sym code="saw"]`) directly inside `[ngarab]...[/ngarab]` and `[ngarab inline="1"]...[/ngarab]`. Raw Unicode/PUA honorific glyphs inside Arabic text or Auto-Detect mode are also automatically wrapped with `ArabicHonorificsComplete` while surrounding Arabic letters keep your chosen font (LPMQ, Amiri, Scheherazade New, etc.).
* **Improved — Proportional Honorific Sizing**: Balanced CSS sizing for `.arab .ngarab-honorific` (`1.15em`) and `.arab-inline .ngarab-honorific` (`1.28em`) so honorifics blend harmoniously with both large Mushaf verses and inline Arabic phrases.
* **New — 61 Honorifics Cheat Sheet in Admin Settings**: Added a collapsible visual reference of all 61 calligraphic honorific codes inside **Settings -> (ng)Arab** and updated the WordPress Playground live demo blueprint.

= 3.7.0 =
* **New — 61 Classical Calligraphic Islamic Honorifics (`ArabicHonorificsComplete-Regular.woff2`)**: Bundled the 69 KB local WOFF2 font (CC BY 4.0, artwork by BaAlwi Heritage ID / font by eraduz) covering 61 honorific ligatures — including *Sallallahu 'alayhi wa sallam*, *Subhanahu wa Ta'ala*, *'Alayhis salam* (all forms), *Radiyallahu 'anhu* (all forms), *Rahimahullah* (all forms), *Qaddasallahu sirrahu* (`qas`), *Quddisa sirruhu* (`qs`), *Hafizahullah* (`hf`), *Karamallahu wajhah* (`karam`), *Nafa'anallahu bihi* (`nafa`), and more — with zero external Google Fonts requests needed.
* **New — Human-Friendly Honorific Shortcodes (`[ngarab sym="..."]`)**: Insert any of the 61 honorifics cleanly by typing short aliases like `[ngarab sym="saw"]`, `[ngarab sym="swt"]`, `[ngarab sym="as"]`, `[ngarab sym="ra"]`, `[ngarab sym="rh"]`, `[ngarab sym="qas"]`, `[ngarab sym="hf"]`, or `[ngarab sym="karam"]`.
* **Improved — Searchable 61-Honorific Picker**: Added a live search filter to both the Gutenberg paragraph toolbar (`ﷺ` popover) and `(ng)Arab` block sidebar so editors can search by short alias or transliteration instantly.

= 3.6.2 =
* **Improved — Calligraphic Islamic Honorific Ligatures**: Upgraded all 16 Islamic Honorifics in Gutenberg & Classic Editor to dedicated single-glyph Unicode calligraphic ligatures (`ﷺ`, `ﷻ`, `﷾`, `﷿`, `﵎`, `﵇`, `﵍`, `﵉`, `﵈`, `﵁`, `﵂`, `﵃`, `﵄`, `﵀`, `﵏`, `﷽`) with dedicated `.ngarab-honorific` styling and automatic `Scheherazade New` font loading so glyphs never render as missing boxes.

= 3.6.1 =
* **Packaging**: Cleaned up release distribution packaging to exclude development files for a much lighter plugin zip.
* **Live Preview**: Updated WordPress Playground `blueprint.json` with a full showcase of Tajweed, Collapsible Tafsir, Islamic Honorifics, Multi-Verse Audio, and Smart Auto-Detect.

= 3.6.0 =
* **New — 16 Islamic Honorifics & Symbols Picker**: Insert `ﷺ`, `صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ`, `ﷻ`, `سُبْحَانَهُ وَتَعَالَى`, `عَزَّ وَجَلَّ`, `عَلَيْهِ/عَلَيْهَا/عَلَيْهِمَا/عَلَيْهِمُ السَّلَامُ`, `رَضِيَ اللَّهُ عَنْهُ/عَنْهَا/عَنْهُمَا/عَنْهُمْ`, `رَحِمَهُ اللَّهُ`, `حَفِظَهُ اللَّهُ`, and `﷽` with 1 click from the Gutenberg paragraph toolbar popover, `(ng)Arab` block sidebar, or Classic Editor TinyMCE modal.
* **New — Collapsible Tafsir / Notes Accordion**: Added `tafsir` and `tafsir_label` support across Shortcode, Gutenberg Block, Elementor Widget, and Classic Editor using native accessible `<details>` accordions.
* **New — Frontend Tajweed Color Toggle**: Automatically adds a **Tajweed** toggle button to Reader Controls when a verse contains Tajweed color markup so readers can turn colors on or off.
* **Docs & i18n**: Added official `Font Credits & Licenses` (LPMQ Kemenag & SIL OFL 1.1) and updated Indonesian (`id_ID`) translations to 100%.

= 3.5.0 =
* **New — Gutenberg Inline Arabic Toolbar (`ngarab/inline-arabic`)**: Highlight Arabic text inside any standard Gutenberg Paragraph, Heading, or List block and click the **(ng)Arab** toolbar button to format it inline RTL without needing shortcodes (frontend CSS & default font load automatically).
* **New — Tajweed Color-Coded Mode (`quran-tajweed`)**: Toggle color-coded Tajweed rules (Ghunnah, Ikhfa, Idgham, Iqlab, Qalqalah, Madd, Silent) in Quick Quran Fetcher, with an optional compact Tajweed Color Legend (`tajweed_legend="1"`).
* **New — 4 Qari Reciters & 6 Translation Languages**: Choose between Mishary Alafasy, Mahmoud Al-Husary, Abdurrahman As-Sudais, and Abdul Basit (Murattal), plus Indonesian, English, Malay, Turkish, Urdu, and French translations.

= 3.4.4 =
* **Admin UX**: Added a polite, WordPress.org-compliant review prompt shown only after 7 days of usage (with permanent dismiss and 14-day snooze options) plus a subtle rating link in the Settings sidebar.
* **Readme & Discoverability**: Optimized plugin tags (`arab`, `quran`, `lpmq`, `fetcher`, `typography`), refined the action-focused short description, added structured headings and expanded FAQs.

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