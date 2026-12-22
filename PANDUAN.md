# PANDUAN — UAS WEB Project 8 (Institut Pertanian)

Isi paket ini: kode aplikasi (overlay Laravel), `docs/` (PRD & prompt), `AGENTS.md`, `libraries.txt`, `vercel.json`.
Kode sudah lolos pengecekan sintaks PHP, **tetapi belum dijalankan** (lingkungan pembuatnya tanpa Composer/Packagist). Jalankan `php artisan test` di komputermu dan perbaiki bila ada yang gagal — itu bagian dari "perbaikan kesalahan agen" yang dinilai saat demo.

## A. Pasang di project Laravel baru (Tugas 7)
```bash
composer create-project laravel/laravel:^13.0 portal-ipbl && cd portal-ipbl
# salin isi paket ini ke dalam folder tsb (timpa bootstrap/app.php, routes/web.php, resources/, dst.)
npm install && npm install alpinejs
composer require league/flysystem-aws-s3-v3 "^3.0"
cp .env.example .env && php artisan key:generate
```
`.env` lokal (MySQL): `DB_CONNECTION=mysql`, `DB_DATABASE=ipbl` (buat dulu di MySQL), `FILESYSTEM_DISK=public`, `SESSION_DRIVER=file`.
```bash
php artisan storage:link
php artisan migrate:fresh --seed
php artisan test
npm run dev   # terminal 1
php artisan serve   # terminal 2
```
Login uji: `admin@ipbl.test` / `editor@ipbl.test`, password `password123` (ubah via `SEED_PASSWORD`).
Git: `git init && git add . && git commit -m "init"`; pastikan `.env` ada di `.gitignore` (bawaan Laravel). Bukti Tugas 7: `opencode --version` + repo Git.

## B. Tugas yang harus kamu kerjakan sendiri (butuh akun/tangkapan layar)
| Tugas | Langkah singkat | Bukti |
|---|---|---|
| 1, 2 | Sudah dibuat: `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md` | Berkas |
| 3 | Daftar/login di stitch.withgoogle.com, buat proyek | Screenshot halaman proyek |
| 4 | Tempel "Prompt utama" dari `docs/prompt-desain.md`; lakukan ≥ 2 revisi, catat prompt revisi di tabel pada berkas yang sama | Screenshot semua halaman + daftar revisi |
| 5 | Di Stitch: Settings → API key → buat | Screenshot, **key disamarkan** |
| 6 | Di Antigravity IDE tambahkan MCP server Stitch (ikuti dokumentasi Stitch MCP, pakai API key); jalankan perintah "list projects"; ekspor desain (HTML/gambar) ke `design/` | Output list proyek + isi `design/` |
| 7 | Instal OpenCode (lihat opencode.ai), `opencode --version` | Output perintah |
| 8 | Jalankan `docs/prompt-frontend.md` di OpenCode (atau pakai kode paket ini sebagai hasil lalu sesuaikan dengan desain Stitch) | Prompt + screenshot 1366 px & 360 px |
| 9 | Jalankan `docs/prompt-backend.md`; `php artisan test` | Prompt + output test |
| 10 | supabase.com → New project; **Settings → Data API: nonaktifkan** | Screenshot dashboard & Data API off |
| 11 | Lihat bagian C | Table Editor + output `migrate --seed` |
| 12 | Lihat bagian D | URL Vercel, link GitHub |

> Jujurlah di laporan: sebutkan bagian mana yang dibuat agen dan mana yang kamu ubah. Kamu harus bisa menjelaskan **semua** kode saat demo (soal menyatakan kode yang tak bisa dijelaskan = nilai nol).

## C. Migrasi ke Supabase (Tugas 11)
1. Supabase → Connect → salin parameter **Session pooler** (host `aws-...pooler.supabase.com`, port 5432, user `postgres.<ref>`).
2. `.env` (atau `.env.supabase`, jangan di-commit):
```
DB_CONNECTION=pgsql
DB_HOST=aws-0-xxx.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.<ref>
DB_PASSWORD=<password-db>
DB_SSLMODE=require
```
3. `php artisan migrate:fresh --seed` → buka Table Editor, screenshot tabel.
4. Storage: buat bucket **public** (mis. `uploads`) → Storage → S3 Connection → buat access key. Tambahkan:
```
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=<s3-key-id>
AWS_SECRET_ACCESS_KEY=<s3-secret>
AWS_DEFAULT_REGION=<region-proyek>
AWS_BUCKET=uploads
AWS_ENDPOINT=https://<ref>.supabase.co/storage/v1/s3
AWS_URL=https://<ref>.supabase.co/storage/v1/object/public/uploads
AWS_USE_PATH_STYLE_ENDPOINT=true
```
5. Uji: login admin → tambah komoditas dengan foto → file muncul di bucket dan foto tampil di halaman publik.
Jika koneksi lewat transaction pooler (port 6543) gagal pada query, tambahkan `'options' => [PDO::ATTR_EMULATE_PREPARES => true]` pada koneksi `pgsql` di `config/database.php`.

## D. Deploy Vercel (Tugas 12)
1. Push ke GitHub (tanpa `.env`).
2. vercel.com → Import repo. Framework: Other. `vercel.json` sudah disediakan (runtime `vercel-php`, build `npm run build`).
3. Environment Variables: semua variabel dari bagian C + `APP_KEY` (`php artisan key:generate --show`), `APP_URL=https://<proyek>.vercel.app`, `SESSION_DRIVER=cookie`, `APP_ENV=production`, `APP_DEBUG=false`.
4. Deploy, lalu uji halaman publik, login admin, tambah komoditas + foto.
Catatan: runtime `vercel-php` adalah komunitas dan versinya berubah; cek versi PHP yang didukung vs kebutuhan Laravel 13 (PHP 8.3+) di README-nya dan sesuaikan versi di `vercel.json` bila perlu. Jika build gagal, baca log Vercel — ini titik paling rawan.

## E. Struktur laporan `Laporan_UAS_WEB_<NAMA>_<NIM>.pdf`
Sampul · Identitas (Project 8) · Ringkasan PRD · Prompt (desain/frontend/backend) · Tugas 1–12 masing-masing: langkah + screenshot · ERD 6 tabel · Hasil `php artisan test` · Masalah yang dibuat agen & perbaikannya · URL Vercel & GitHub · Lampiran `libraries.txt`.

## F. Naskah video (5–8 menit)
0:00 Perkenalan + modul khusus · 0:45 PRD & desain Stitch · 1:45 alur prompt → OpenCode · 2:45 demo publik (beranda, katalog: cari/filter/detail, 360 px) · 4:15 demo admin (login admin, CRUD komoditas + foto; login editor → `/admin/users` 403) · 5:30 kode kunci: `EnsureRole`, `CrudController`, `ContentModel` · 6:30 test + Supabase + Vercel · 7:15 penutup.

## G. Siap-jelaskan (tanya jawab)
- Slug unik: `ContentModel::bootContentModel` (cek dan tambah `-2`, `-3`).
- Role: `EnsureRole` dipasang pada grup rute di `routes/web.php`.
- Mengapa `LOWER(col) LIKE`: agar sama di MySQL dan PostgreSQL.
- Gambar: `Storage::disk(config('filesystems.default'))` → `public` lokal, `s3` Supabase.
- Mengapa Data API nonaktif: data hanya lewat Laravel, bukan REST publik Supabase.
