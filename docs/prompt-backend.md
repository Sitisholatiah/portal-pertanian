# Prompt Backend (OpenCode)

Konteks: proyek Laravel 13. Baca `AGENTS.md` dan `docs/PRD.md` (bagian 2, 4, 5, 6).

Tugas:
1. **Migration**: tambah kolom `role` pada `users`; buat tabel `posts`, `study_programs`, `facilities`, `commodities` (modul khusus), `settings` sesuai PRD bagian 5. Portabel MySQL & PostgreSQL.
2. **Model** dengan `$fillable`, cast, scope `published`, dan trait `ContentModel` (slug unik otomatis + `image_url` dari `Storage::disk(config('filesystems.default'))`).
3. **Auth**: login/logout berbasis sesi (`AuthController`), rute `login` untuk tamu.
4. **Role**: middleware `EnsureRole` (alias `role`), admin = semua modul, editor = Berita/Pengumuman + Komoditas; selain itu **403**.
5. **CRUD admin** lewat `CrudController` basis: Post, Commodity, StudyProgram, Facility, User; pengaturan situs (`SettingController`); dashboard. Validasi server sesuai PRD bagian 6, unggah gambar maks 2 MB, paginasi 10, pencarian.
6. **Seeder**: akun `admin@ipbl.test` dan `editor@ipbl.test`, pengaturan situs, 4 program studi, 4 fasilitas, 9 komoditas, 6 berita/pengumuman.
7. **Test** (`tests/Feature/PortalTest.php`, ≥ 5): beranda, katalog + filter + pencarian, slug unik, tamu → login, **editor 403 di `/admin/users`**, editor boleh CRUD komoditas, validasi menolak data salah, login benar/salah.
Kriteria: `php artisan migrate:fresh --seed` dan `php artisan test` sukses.

## Modul khusus: Katalog Komoditas Kebun Percobaan
- Publik `/komoditas`: pencarian nama/nama latin, filter kategori dan status, paginasi 9, detail berslug.
- Admin `/admin/commodities`: CRUD untuk admin dan editor, unggah foto, atur publikasi.
- Hanya data `is_published` yang tampil di publik.