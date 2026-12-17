---
name: "Poliban Academic Prestige"
description: "Sistem desain modern, bersih, dan berwibawa untuk portal resmi Politeknik Negeri Banjarmasin dengan aksen emas hangat dan tipografi terstruktur."
project: "Portal-Kampus-C030325021"
project_id: "projects/9132255840212826852"
design_system_id: "assets/canvas_node_node_12776014230359473228"
display_name: "Politeknik Negeri Banjarmasin - Design System"
---

# Poliban Academic Prestige — Design System

## Overview

Politeknik Negeri Banjarmasin (Poliban) mengadopsi pendekatan **Corporate / Modern Academic** yang menggabungkan wibawa institusi pendidikan tinggi vokasi dengan kemudahan akses digital bagi calon mahasiswa baru, mahasiswa aktif, dan mitra industri.

Antarmuka dirancang terasa lega, terstruktur, dan mudah dipindai: ruang kosong (*whitespace*) yang luas menonjolkan informasi utama seperti pendaftaran PMB dan pilihan program studi unggulan, sementara hierarki tipografi yang tegas memandu pengunjung dari pengenalan kampus hingga tindakan pendaftaran.

---

## Colors (Palet Warna)

Palet warna berakar pada **Deep Navy (`#0F172A`)** sebagai warna utama yang memancarkan otoritas akademik dan kepercayaan, dipadukan dengan **Warm Gold (`#D97706`)** sebagai aksen prestisius untuk sorotan nilai, badge akreditasi, dan tombol ajakan bertindak (CTA) utama. Latar belakang menggunakan **Pure White (`#FFFFFF`)** dan **Soft Gray (`#F8FAFC`)** untuk menjaga keterbacaan tinggi dan nuansa bersih.

### Aturan Penggunaan & Kontras

- **Deep Navy (`#0F172A`)**: Warna utama untuk header, footer, tipografi judul, tombol sekunder, dan permukaan kontras tinggi.
- **Warm Gold (`#D97706`)**: Warna aksen untuk tombol CTA utama (`Daftar PMB`, `Daftar Sekarang`), indikator aktif (`badge-dot`), dan sorotan statistik.
  - **Teks di atas Warm Gold**: Wajib gunakan `on-warm-gold` (`#0F172A`) agar memenuhi standar kontras WCAG AA ($\ge 4.5:1$).
  - **Teks aksen di atas latar putih**: Gunakan `warm-gold-text` (`#904D00`).
  - **Latar badge/highlight lembut**: Gunakan `warm-gold-tint` (`#FFEDE3`) dengan teks `on-warm-gold-tint` (`#4D2600`).
- **Pure White & Soft Gray**: Permukaan konten utama (`#FFFFFF`) dan bagian selang-seling (`#F8FAFC`) agar halaman panjang tetap terasa ringan.

### Color Tokens

```yaml
colors:
  # Brand & Core Tokens
  deep-navy: "#0F172A"
  navy-surface: "#131B2E"
  navy-elevated: "#283044"
  warm-gold: "#D97706"
  on-warm-gold: "#0F172A"
  warm-gold-hover: "#FA9129"
  warm-gold-tint: "#FFEDE3"
  on-warm-gold-tint: "#4D2600"
  warm-gold-text: "#904D00"
  pure-white: "#FFFFFF"
  soft-gray: "#F8FAFC"

  # Light Mode Semantic Tokens
  light:
    primary: "#0F172A"
    on-primary: "#FFFFFF"
    primary-container: "#DAE2FD"
    on-primary-container: "#131B2E"
    secondary: "#904D00"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFEDE3"
    on-secondary-container: "#4D2600"
    surface: "#FFFFFF"
    surface-container-low: "#F8FAFC"
    surface-container: "#EEF0FF"
    surface-container-high: "#E2E2E9"
    on-surface: "#0F172A"
    on-surface-variant: "#3F465C"
    outline: "#565E74"
    outline-variant: "#C6C6CD"
    error: "#BA1A1A"
    on-error: "#FFFFFF"

  # Dark Mode Semantic Tokens
  dark:
    primary: "#BEC6E0"
    on-primary: "#131B2E"
    primary-container: "#283044"
    on-primary-container: "#DAE2FD"
    secondary: "#FFB77D"
    on-secondary: "#4D2600"
    secondary-container: "#6E3900"
    on-secondary-container: "#FFEDE3"
    surface: "#0F172A"
    surface-container-low: "#131B2E"
    surface-container: "#283044"
    surface-container-high: "#3F465C"
    on-surface: "#FEFBFF"
    on-surface-variant: "#BEC6E0"
    outline: "#8990A8"
    outline-variant: "#3F465C"
    error: "#FFB4AB"
    on-error: "#690005"
```

---

## Typography (Tipografi)

Sistem tipografi memadukan **Plus Jakarta Sans** untuk judul dan tampilan utama (memberikan karakter modern, geometris, dan berwibawa) dengan **Inter** untuk teks isi, navigasi, dan label (menjamin keterbacaan optimal pada ukuran kecil maupun paragraf informasi program studi). Ikonografi menggunakan **Material Symbols Outlined** (`material-symbols-outlined`).

### Skala Tipografi

| Token | Font Family | Size | Weight | Line Height | Letter Spacing | Penggunaan |
| --- | --- | --- | --- | --- | --- | --- |
| `display-lg` | Plus Jakarta Sans | `52px` | `800` | `60px` | `-1px` | Hero headline (Desktop) |
| `display-lg-mobile` | Plus Jakarta Sans | `32px` | `800` | `38px` | `-0.5px` | Hero headline (Mobile) |
| `headline-lg` | Plus Jakarta Sans | `36px` | `700` | `44px` | `-0.5px` | Judul bagian utama (Desktop) |
| `headline-lg-mobile` | Plus Jakarta Sans | `28px` | `700` | `34px` | `-0.25px` | Judul bagian utama (Mobile) |
| `headline-md` | Plus Jakarta Sans | `28px` | `700` | `36px` | `-0.25px` | Sub-judul bagian besar |
| `headline-sm` | Plus Jakarta Sans | `22px` | `700` | `28px` | `0px` | Judul blok konten |
| `title-lg` | Plus Jakarta Sans | `20px` | `600` | `28px` | `0px` | Judul kartu & sub-judul |
| `title-md` | Plus Jakarta Sans | `16px` | `600` | `24px` | `0px` | Judul kompak & ikon selaras |
| `body-lg` | Inter | `18px` | `400` | `28px` | `0px` | Paragraf pengantar / lead text |
| `body-md` | Inter | `15px` | `400` | `24px` | `0px` | Paragraf standar & deskripsi kartu |
| `body-sm` | Inter | `13px` | `400` | `20px` | `0px` | Metadata, tanggal, subtitle |
| `label-lg` | Inter | `15px` | `600` | `20px` | `0px` | Label tombol utama & sekunder |
| `label-md` | Inter | `13px` | `600` | `18px` | `0.2px` | Label tab, tautan aksi, eyebrow |
| `label-sm` | Inter | `12px` | `600` | `16px` | `0.3px` | Badge jenjang & label mikro |

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 52px
    fontWeight: 800
    lineHeight: 60px
    letterSpacing: -1px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Inter"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 13px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
```

---

## Layout & Spacing

Tata letak desktop (`1440px`) menggunakan **Fixed-Max-Width Grid** 12 kolom dengan lebar konten maksimal **`1280px`** dan margin horizontal yang lega agar konten bernapas. Skala jarak mengikuti kelipatan dasar **`8px`** (dengan langkah **`4px`** untuk penyesuaian mikro).

- **Spasi antar-bagian (*Section Padding*)**: `80px`–`96px` vertikal untuk menciptakan ritme visual yang tenang dan tidak sesak.
- **Spasi antar-kartu (*Card Grid Gap*)**: `24px` (`gutter-lg`) untuk grid 2, 3, maupun 4 kolom.
- **Padding internal kartu**: `24px`–`32px` (`gutter-lg` hingga `gutter-xl`) tergantung kepadatan informasi.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 80px
  page-margin: 64px
```

---

## Elevation, Shapes & Motion

### Elevation & Depth

Hierarki kedalaman mengandalkan **kontras permukaan halus** (`#FFFFFF` di atas `#F8FAFC`) dan **bayangan ambien lembut** (`shadow-sm` hingga `shadow-lg` dengan opasitas rendah bernuansa navy) pada kartu interaktif dan bilah statistik melayang. Garis tepi halus (`outline-variant`: `#C6C6CD` pada light mode) digunakan untuk membingkai kartu tanpa kesan berat.

### Shapes (Border Radius)

Bahasa bentuk memadukan ketegasan akademik dengan keramahan modern melalui sudut membulat **`12px` (`rounded-md`)** sebagai standar kartu, tombol utama, dan kontainer konten. Badge jenjang dan chip filter menggunakan bentuk pil penuh (`rounded-full`) atau sudut kecil (`rounded-sm` / `6px`–`8px`).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

### Motion & Micro-interaction

Transisi bersifat cepat, presisi, dan tidak berlebihan. Perubahan status *hover* pada tautan, kartu program studi, dan tombol berlangsung singkat agar terasa responsif. Tidak ada animasi berulang atau dekoratif yang mengganggu fokus membaca.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

---

## Voice & Content Strategy

- **Nada bicara**: Formal, informatif, modern, dan menyambut — mencerminkan kredibilitas perguruan tinggi vokasi negeri sekaligus mudah dipahami oleh siswa SMA/SMK dan orang tua.
- **Kapitalisasi**: *Title Case* untuk nama program studi, item navigasi, dan judul bagian utama; *Sentence case* untuk ringkasan program, deskripsi berita, dan sub-judul.
- **Label aksi**: Gunakan frasa kata kerja yang jelas dan langsung mengarah pada tujuan (`"Daftar Sekarang"`, `"Lihat Program Studi"`, `"Detail Prodi"`, `"Daftar PMB"`).
- **Angka & tanggal**: Gunakan pemisah ribuan atau format persentase konsisten (`24+`, `96%`, `120+`) dengan `tabular-nums`, dan format tanggal Indonesia (`18 Desember 2026`).

---

## Component Rules (Aturan Komponen)

Seluruh komponen menggunakan token warna, tipografi, radius, spacing, dan transisi di atas, dengan atribut semantik (`role`, `aria-*`, `focus-visible`) untuk aksesibilitas.

### 1. Badge (`components/badge.html`)

Kategori: *Feedback*

- **Varian**:
  - `badge-numeric`: Pil penuh (`rounded-full`), latar `bg-light-primary-container` (`#DAE2FD`), teks `text-light-on-primary-container` (`#131B2E`), padding `px-3 py-1`, tipografi `label-sm`. Digunakan untuk jenjang studi seperti `D3`.
  - `badge-status`: Pil penuh (`rounded-full`), latar `bg-warm-gold-tint` (`#FFEDE3`), teks `text-on-warm-gold-tint` (`#4D2600`), padding `px-3 py-1`, tipografi `label-sm`. Digunakan untuk sorotan jenjang/status seperti `D4 / Sarjana Terapan`.
  - `badge-dot`: Indikator titik ukuran `w-2.5 h-2.5` (`10px`), `rounded-full`, latar `bg-warm-gold` (`#D97706`), wajib memiliki `role="status"` dan `aria-label` deskriptif (mis. `"Pendaftaran aktif"`).

```html
<!-- badge-numeric -->
<span role="status" class="inline-flex items-center justify-center rounded-full bg-light-primary-container text-light-on-primary-container px-3 py-1 font-label text-label-sm">
  <span>D3</span>
</span>

<!-- badge-status -->
<span role="status" class="inline-flex items-center justify-center rounded-full bg-warm-gold-tint text-on-warm-gold-tint px-3 py-1 font-label text-label-sm">
  <span>D4 / Sarjana Terapan</span>
</span>

<!-- badge-dot -->
<span role="status" aria-label="Pendaftaran aktif" class="inline-block w-2.5 h-2.5 rounded-full bg-warm-gold"></span>
```

### 2. Button (`components/button.html`)

Kategori: *Actions*

- **Aturan Umum**:
  - Radius standar `rounded-md` (`12px`), padding horizontal `px-gutter-lg` (`24px`), vertikal `py-3` (`12px`), jarak ikon-teks `gap-gutter-sm` (`8px`), tipografi `label-lg` (`15px`, weight `600`).
  - Transisi `transition-colors duration-state-change ease-state-change` (`150ms ease-out`).
  - State fokus wajib terlihat: `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2`.
- **Varian**:
  - `button-primary`: Latar `bg-warm-gold` (`#D97706`), teks `text-on-warm-gold` (`#0F172A`), `shadow-sm`, hover `hover:bg-warm-gold-hover` (`#FA9129`), focus ring `focus-visible:ring-light-primary`, active `active:opacity-90`.
  - `button-secondary`: Latar `bg-light-primary` (`#0F172A`), teks `text-light-on-primary` (`#FFFFFF`), `shadow-sm`, hover `hover:bg-navy-elevated` (`#283044`), focus ring `focus-visible:ring-warm-gold`.
  - `button-primary-disabled`: Latar `bg-light-surface-container-high` (`#E2E2E9`), teks `text-light-outline` (`#565E74`), `cursor-not-allowed`, atribut `disabled`.
  - `button-icon`: Tombol persegi `w-10 h-10` (`40px × 40px`), `rounded-md`, border `border-light-outline-variant`, latar `bg-light-surface`, hover `hover:bg-light-surface-container-low`. Wajib memiliki `aria-label` dan ikon menggunakan `aria-hidden="true"`.
  - `button-with-icon`: Menggunakan gaya `button-primary` dengan ikon Material Symbols Outlined berukuran `text-title-lg` (`aria-hidden="true"`) di sebelah label.

### 3. Card (`components/card.html`)

Kategori: *Containment*

- **Aturan Umum**:
  - Container grid menggunakan `grid-cols-1 md:grid-cols-2 gap-gutter-lg` (`24px`) (dapat diperluas ke 3 atau 4 kolom dengan gap `24px`).
  - Kartu menggunakan `<article>` (atau `<a>` / `<div role="button" tabindex="0">` untuk varian interaktif penuh), sudut `rounded-md` (`12px`), latar `bg-light-surface` (`#FFFFFF`), border `border-light-outline-variant` (`#C6C6CD`), dan `shadow-sm`.
  - Padding internal `p-gutter-lg` (`24px`), jarak elemen internal `gap-gutter-sm` (`8px`), jarak header `gap-gutter-xs` (`4px`).
  - Hierarki teks di dalam kartu: Judul `title-lg` (`text-light-on-surface`), metadata `body-sm` (`text-light-on-surface-variant`), deskripsi `body-md` (`text-light-on-surface-variant`).
- **Varian**:
  - `card-elevated`: Kartu statis untuk berita/prestasi dengan `overflow-hidden`.
  - `card-action`: Kartu program studi (`justify-between`) dengan efek hover `hover:shadow-md` dan `<footer>` terpisah garis atas (`border-t border-light-surface-container-high`, `pt-gutter-md mt-gutter-md`) berisi tautan aksi berikon (`text-warm-gold-text hover:text-light-primary`).
  - `card-interactive` / `card-interactive-2`: Seluruh kartu dapat diklik (`<a>` atau `role="button" tabindex="0"`), efek hover `hover:bg-light-surface-container-low`, dan ring fokus `focus-visible:ring-2 focus-visible:ring-light-primary`.

### 4. Tabs (`components/tabs.html`)

Kategori: *Navigation*

- **Aturan Struktur & Aksesibilitas**:
  - Gunakan pola WAI-ARIA Tabs: pembungkus `role="tablist"` dengan `aria-label`, setiap tombol `role="tab"` dengan `aria-selected` (`"true"`/`"false"`), `aria-controls`, dan `tabindex` (`"0"` untuk aktif, `"-1"` untuk non-aktif), serta panel `role="tabpanel"` dengan `aria-labelledby` dan atribut `hidden` saat tidak aktif.
- **Aturan Visual**:
  - Tablist bar: `inline-flex flex-wrap items-center gap-gutter-sm rounded-md bg-light-surface-container-low p-1.5 border border-light-outline-variant w-fit`.
  - Tab item aktif: `rounded-sm bg-light-primary text-light-on-primary px-gutter-md py-2 font-label text-label-md`.
  - Tab item non-aktif: `rounded-sm bg-transparent text-light-on-surface-variant px-gutter-md py-2 font-label text-label-md hover:bg-light-surface hover:text-light-on-surface`.
  - `tabs-with-icon`: Menambahkan `inline-flex items-center gap-gutter-xs` dan ikon `material-symbols-outlined text-title-md` (`aria-hidden="true"`).
  - Jarak antara tablist dan tabpanel: `gap-gutter-lg` (`24px`).

### 5. Typography (`components/typography.html`)

Kategori: *Components*

- **Varian**:
  - `typography-display`: `<h1>` dengan kelas `font-display text-display-lg text-light-on-surface`.
  - `typography-body`: `<p>` dengan kelas `font-body text-body-md text-light-on-surface-variant max-w-prose`.
  - `typography-label`: `<span>` eyebrow/label dengan kelas `font-label text-label-md text-warm-gold-text`.
