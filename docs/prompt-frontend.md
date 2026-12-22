# Prompt Frontend (OpenCode)

Konteks: proyek Laravel 13 di folder ini. Baca `AGENTS.md`, `docs/PRD.md`, dan desain di `design/`.

Tugas: bangun **seluruh halaman publik** memakai Blade + Tailwind CSS 4 + Alpine.js, mengikuti desain.
1. Layout `resources/views/layouts/app.blade.php`: header sticky, menu desktop, menu hamburger (Alpine), footer dari tabel `settings`.
2. Partial kartu: `partials/thumb`, `post-card`, `commodity-card` (placeholder bila gambar kosong).
3. Halaman: `portal/home` (hero, sambutan, visi, komoditas unggulan, berita, pengumuman, program studi, fasilitas), `about` (visi-misi), `posts` + `post` (berita/pengumuman), `programs`, `facilities`, `commodities` (cari + filter kategori + filter status + paginasi), `commodity` (detail).
4. Tema warna lewat `@theme` di `resources/css/app.css` (leaf-*, wheat-*); font Fraunces + Plus Jakarta Sans.
5. Responsif 360 px dan 1366 px; gambar `loading="lazy"` dan `alt` terisi; tanpa JS selain Alpine.
Kriteria: tidak ada overflow horizontal di 360 px; semua tautan menu berfungsi; kode Blade rapi tanpa duplikasi (gunakan partial).
