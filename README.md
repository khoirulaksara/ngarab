# (ng)Arab v3.6.1

**(ng)Arab** adalah plugin tipografi Arab modern untuk WordPress (teruji hingga **WordPress 7.2** & **PHP 8.3/8.4**) untuk menampilkan ayat Al-Qur'an, Hadits, dan teks Arab secara elegan, interaktif, dan super ringan (*zero-bloat*).

## Fitur Utama

- **Quick Quran Verse Fetcher (114 Surat, Tajwid & Pilihan Qari)**: Ambil ayat tunggal atau rentang hingga 10 ayat langsung dari sidebar Gutenberg (searchable dropdown 114 Surat), lengkap dengan opsi **Tajwid Berwarna** + legenda warna, **4 Qari** (Alafasy, Al-Husary, As-Sudais, Abdul Basit), **6 bahasa terjemahan** (Indonesia, Inggris, Melayu, Turki, Urdu, Prancis), dan playlist audio murottal (cached via WordPress transients).
- **4 Preset Gaya Kartu**: **Minimalist**, **Mushaf Frame**, **Callout Accent**, dan **Clean Card (Dark-Mode Aware)** — tersedia global maupun per block/shortcode.
- **Ornamen Nomor Ayat Mushaf & Auto-Convert Angka Arab**: Otomatis mengonversi angka `0–9` → `٠–٩` dengan pilihan ornamen Standard `(١)`, Mushaf `﴿١﴾`, atau End-of-Ayah `۝١` (otomatis adaptif tanpa dobel ornamen saat memakai font **LPMQ Isep Misbah**).
- **Quick Islamic Honorifics & Symbols (16 Lengkap)**: Sisipkan `ﷺ`, `صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ`, `ﷻ`, `سُبْحَانَهُ وَتَعَالَى`, `عَزَّ وَجَلَّ`, `عَلَيْهِ/عَلَيْهَا/عَلَيْهِمَا/عَلَيْهِمُ السَّلَامُ`, `رَضِيَ اللَّهُ عَنْهُ/عَنْهَا/عَنْهُمَا/عَنْهُمْ`, `رَحِمَهُ اللَّهُ`, `حَفِظَهُ اللَّهُ`, dan `﷽` 1 klik dari toolbar Gutenberg maupun Classic Editor.
- **Collapsible Tafsir / Catatan**: Tambahkan penjelasan atau tafsir singkat (`tafsir="..."`) dalam akordeon lipat rapi di bawah terjemahan.
- **Interactive Reader Controls**: Toolbar ringan untuk pengunjung: zoom `A-` | `A` (reset default) | `A+` dengan batas aman, toggle **Harakat**, toggle **Warna Tajwid**, dan toggle **Translation**.
- **Audio Murottal, Copy, WhatsApp Share & Quote Card PNG**: Tombol aksi berikon SVG ringan untuk memutar murottal beruntun, menyalin teks, berbagi ke WhatsApp, hingga mengunduh kartu kutipan PNG (3 tema: *Warm Parchment*, *Emerald Classic*, *Midnight Gold*).
- **Gutenberg Inline Toolbar (`inline="1"`) & Smart Auto-Detect**: Blok teks Arab di paragraf Gutenberg biasa → klik ikon **(ng)Arab** di toolbar untuk langsung membuatnya inline RTL sejajar teks Latin, pakai `[ngarab inline="1"]`, atau aktifkan **Auto-Detect Arabic**.
- **Gutenberg (Block API v3), Elementor & Classic Editor**: Dukungan penuh Gutenberg iframed editor, widget native Elementor, dan modal TinyMCE bertab dengan color picker visual.
- **Performa Zero-Bloat**: CSS, JS, dan Google Fonts hanya dimuat di halaman yang memakai `(ng)Arab` (0 request eksternal saat menggunakan font lokal `LPMQ.woff2`).

## Cara Instalasi

1. Upload atau clone repositori ini ke folder `/wp-content/plugins/ngarab/`.
2. Aktifkan plugin **(ng)Arab** melalui menu **Plugins** di Dashboard WordPress.
3. Atur font default, ukuran Desktop/Mobile, preset kartu, tema Quote Card, dan mode Auto-Detect di **Settings → (ng)Arab**.

## Cara Penggunaan

Gunakan **Gutenberg Block `(ng)Arab`**, **Elementor Widget `(ng)Arab Arabic Text`**, tombol **Classic Editor**, atau shortcode `[ngarab]`:

### Contoh Lengkap (Mushaf + Audio + Reader Controls + Share)
```text
[ngarab font="lpmq" style="mushaf" ayah_style="ornate" align="center" trans="Bismillahirrahmanirrahim" trj="Dengan menyebut nama Allah Yang Maha Pengasih lagi Maha Penyayang. (QS. Al-Fatihah 1:1)" audio="https://cdn.islamic.network/quran/audio/128/ar.alafasy/1.mp3" show_copy="1" show_share="1" reader_controls="1"]
بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ (1)
[/ngarab]
```

### Contoh Inline di Tengah Teks Latin
```text
Nabi Muhammad [ngarab inline="1" font="amiri"]صَلَّى اللَّهُ عَلَيْهِ وَسَلَّمَ[/ngarab] bersabda...
```

### Atribut Shortcode Tersedia
- `font`: `lpmq`, `amiri`, `amiri-quran`, `lateef`, `noto-nastaliq`, `scheherazade`
- `style`: `default`, `mushaf`, `callout`, `card`
- `ayah_style`: `standard`, `ornate`, `end_of_ayah`
- `align`: `right`, `center`, `left`
- `size` / `mobile_size` / `height`: override ukuran font Desktop (pt), Mobile (pt), dan line-height (px)
- `color`: kode warna hex (misal `#0f5132`)
- `inline`: `1` untuk mode inline sejajar dengan teks Latin
- `trans` / `trj`: transliterasi Latin & terjemahan
- `audio`: URL audio murottal (mendukung beberapa URL dipisahkan koma untuk playlist)
- `show_copy` (`1`), `show_share` (`1`), `reader_controls` (`1`), `convert_num` (`1` / `0`)

## Lisensi Font & Kredit
- **LPMQ Isep Misbah**: Hak Cipta © Lajnah Pentashihan Mushaf Al-Qur'an (LPMQ), Kementerian Agama Republik Indonesia ([lajnah.kemenag.go.id](https://lajnah.kemenag.go.id/)). Gratis untuk penggunaan umum, digital, dan non-komersial; penggunaan komersial memerlukan izin dari LPMQ Kemenag.
- **Amiri & Amiri Quran**: SIL Open Font License (OFL) 1.1.
- **Scheherazade New & Lateef**: SIL Open Font License (OFL) 1.1 (SIL International).
- **Noto Nastaliq Urdu**: SIL Open Font License (OFL) 1.1 (Google Fonts).

## Lisensi & Author
- **Author**: Khoirul Aksara
- **License**: GPLv2 or later
- **URL**: [https://log.serat.us](https://log.serat.us)

---
*Dibuat dengan ❤️ untuk komunitas Muslim di Indonesia dan dunia.*
