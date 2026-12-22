# AGENTS.md — Portal Institut Pertanian Banua Lestari

Baca `docs/PRD.md` sebelum mengubah apa pun. PRD adalah sumber kebenaran fitur.

## Stack
Laravel 13 (PHP 8.3+), Blade, Tailwind CSS 4 (Vite), Alpine.js, MySQL lokal → PostgreSQL (Supabase), Vercel.

## Perintah
- Pasang: `composer install && npm install`
- Dev: `php artisan serve` + `npm run dev`
- Migrasi + seed: `php artisan migrate:fresh --seed`
- Test: `php artisan test`
- Build aset: `npm run build`

## Aturan kode
- Bahasa UI: Indonesia. Nama kelas/variabel/tabel: Inggris.
- Controller tipis; validasi di server (`$request->validate`), bukan hanya di browser.
- Tabel admin memakai `App\Http\Controllers\Admin\CrudController` (basis); tambah modul dengan subclass.
- Slug lewat trait `ContentModel` (unik otomatis). Jangan menulis ulang logika slug.
- Rute admin dilindungi `auth` + `role:admin,editor` (konten) atau `role:admin` (pengguna, program, fasilitas, pengaturan).
- Semua daftar wajib `paginate()`.
- Migration harus portabel MySQL & PostgreSQL: tanpa SQL mentah khusus satu DB; pencarian pakai `LOWER(col) LIKE`.
- Gambar disimpan via `Storage::disk(config('filesystems.default'))`; jangan hardcode `public`.

## Keamanan
- Jangan commit `.env`, API key, atau password. Gunakan `.env.example` tanpa rahasia.
- Jangan menonaktifkan CSRF. Jangan mengembalikan password/hash di respons.
- Akun seed hanya untuk uji; ganti password di produksi.

## Tampilan
Palet hijau daun (`leaf-*`) dan gandum (`wheat-*`) di `resources/css/app.css`. Mobile-first; uji 360 px dan 1366 px. Desain acuan: folder `design/` (ekspor Stitch).

## Selesai berarti
`php artisan test` hijau, halaman publik & admin dapat dibuka tanpa error, dan perubahan sesuai PRD.
