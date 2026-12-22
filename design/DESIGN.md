---
name: "Banua Lestari Academic Portal"
description: "Sistem desain portal resmi Institut Pertanian Banua Lestari di Kalimantan Selatan: segar, akademik, dan berakar pada alam Tropis Kalimantan."
---

## Overview

**Banua Lestari Academic Portal** dirancang untuk mencerminkan identitas **Institut Pertanian Banua Lestari** di Kalimantan Selatan: sebuah institusi pendidikan tinggi pertanian yang segar, modern, tepercaya, dan dekat dengan alam.

Gaya visual memadukan **Corporate / Modern** dengan sentuhan **Editorial Organik**:
- **Ruang putih lega** dan latar hijau muda lembut (`#f1f8ee`) memberi kesan bersih, terang, dan mudah dipindai oleh calon mahasiswa, peneliti, serta masyarakat umum.
- **Tipografi berkarakter** memadukan serif **Fraunces** yang berwibawa untuk judul akademik dengan **Plus Jakarta Sans** yang jernih dan modern untuk teks isi, tabel data, dan antarmuka katalog komoditas.
- **Sudut membulat dan bayangan halus** menghadirkan kartu-kartu informasi yang ramah, rapi, dan terstruktur tanpa garis batas yang kaku.

## Colors

Palet warna berpusat pada tiga gradasi hijau daun Kalimantan yang merepresentasikan kesuburan lahan, dipadukan dengan latar hijau sangat muda yang menenangkan serta aksen kuning gandum untuk sorotan utama.

- **Hijau Daun (`#3a7e2f` / `primary`)**: Warna utama untuk tombol aksi primer, tautan aktif, dan penanda identitas kampus.
- **Hijau Rimbun (`#2e6326` / `primary-hover`)**: Variasi lebih dalam untuk status hover tombol utama dan penekanan sekunder.
- **Hijau Hutan (`#17361a` / `on-surface`, `forest`)**: Teks utama berkontras tinggi, header footer, dan permukaan gelap yang berwibawa.
- **Latar Hijau Muda (`#f1f8ee` / `surface-tint`)**: Latar belakang halaman utama dan blok sorotan lembut yang memberi nuansa alam.
- **Kuning Gandum (`#d9a62e` / `accent`)**: Aksen hangat untuk lencana unggulan, sorotan statistik, dan penanda status panen.

```yaml
colors:
  hijau-daun: "#3a7e2f"
  hijau-rimbun: "#2e6326"
  hijau-hutan: "#17361a"
  latar-hijau: "#f1f8ee"
  kuning-gandum: "#d9a62e"
  primary: "#3a7e2f"
  on-primary: "#FFFFFF"
  primary-hover: "#2e6326"
  primary-container: "#E2F2DC"
  on-primary-container: "#17361a"
  secondary: "#2e6326"
  on-secondary: "#FFFFFF"
  accent: "#d9a62e"
  on-accent: "#17361a"
  accent-container: "#FDF3D7"
  on-accent-container: "#402D00"
  surface: "#FFFFFF"
  surface-tint: "#f1f8ee"
  surface-container: "#E8F2E4"
  surface-container-low: "#F7FBF5"
  on-surface: "#17361a"
  on-surface-variant: "#41493D"
  outline: "#717A6B"
  outline-variant: "#D4E0CE"
  success: "#286C1F"
  on-success: "#FFFFFF"
  success-container: "#E2F2DC"
  on-success-container: "#095306"
  warning: "#997000"
  on-warning: "#060606"
  warning-container: "#FFEFD5"
  on-warning-container: "#402D00"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#410002"
```

## Typography

Sistem tipografi memadukan dua keluarga huruf Google Fonts:
- **Fraunces** (serif organik berkarakter akademik) untuk judul hero, judul bagian, dan nama komoditas utama.
- **Plus Jakarta Sans** (sans-serif geometris modern) untuk paragraf isi, navigasi, label filter, lencana status, dan data tabel.

Setiap tingkatan judul di atas `32px` memiliki padanan `-mobile` untuk menjaga proporsi yang nyaman di layar `360px`–`390px`.

```yaml
typography:
  display-lg:
    fontFamily: "Fraunces"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Fraunces"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Fraunces"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 44px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Fraunces"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Fraunces"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 36px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Fraunces"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** untuk desktop (`1366px` viewport, kontainer konten maksimum `1240px` dengan 12 kolom dan gutter `24px`) serta **Fluid Single-Column Grid** untuk mobile (`360px`–`390px` dengan margin sisi `16px`). Skala jarak berbasis `4px` / `8px` menjaga ritme ruang putih yang lega antarbagian.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 20px
```

## Elevation & Depth

Hierarki visual mengandalkan perbedaan lapisan warna permukaan (`surface-tint` `#f1f8ee` ke `surface` `#FFFFFF`) dan **bayangan ambient halus bernuansa hijau hutan** (`shadow-sm` / `shadow-md` beropasitas rendah 6%–10% dengan warna dasar `#17361a`). Hindari garis tepi tebal; gunakan garis tepi halus `outline-variant` (`1px`) hanya untuk pemisah input formulir dan baris tabel.

## Shapes

Sudut membulat memberi karakter modern dan organik di seluruh komponen:
- **Kartu & Panel Filter**: `16px` (`rounded-md`) atau `24px` (`rounded-lg`) untuk blok hero dan kotak visi.
- **Tombol & Input**: `12px` (`rounded`) untuk tombol standar dan kolom pencarian/dropdown.
- **Lencana Status & Tag Kategori**: `9999px` (`rounded-full`) berbentuk pil.

```yaml
rounded:
  sm: 6px
  DEFAULT: 12px
  md: 16px
  lg: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat tenang, alami, dan fungsional. Transisi hover kartu dan tombol menggunakan perubahan warna serta elevasi halus tanpa animasi tata letak yang berlebihan.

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

## Voice & Content Strategy

- **Nada suara**: Akademik, ramah, informatif, dan membumi dalam bahasa Indonesia baku yang mudah dipahami publik maupun sivitas akademika.
- **Kapitalisasi**: Gunakan *Title Case* untuk nama menu navigasi, judul program studi, dan nama komoditas; *Sentence case* untuk subjudul, deskripsi ringkas, dan isi berita.
- **Label tombol**: Gunakan frasa kata kerja yang jelas tujuannya (`Jelajahi Kebun Percobaan`, `Lihat Detail`, `Terapkan Filter`), hindari label generik seperti `OK` atau `Kirim`.
- **Format data**: Gunakan format tanggal Indonesia (`12 Desember 2026`), satuan metrik standar (`ton/ha`, `Petak A-03`), dan nama ilmiah miring (*Oryza sativa*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
