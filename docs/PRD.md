# PRD — Portal Institut Pertanian Banua Lestari

| | |
|---|---|
| Project | No. 8 — Institut pertanian |
| Modul khusus | **Katalog komoditas kebun percobaan** (tabel `commodities`) |
| Stack | Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) → PostgreSQL Supabase, Vercel |
| Versi / tanggal | 1.1 / 22 Desember 2026 |

## 1. Latar belakang dan tujuan
Institut pertanian membutuhkan portal resmi untuk menyampaikan profil, berita, dan pengumuman, sekaligus memamerkan hasil kebun percobaan yang selama ini hanya terdata di lembar kerja internal. Tujuan: (1) satu sumber informasi publik yang rapi dan responsif, (2) pengelolaan konten oleh staf tanpa bantuan developer, (3) katalog komoditas kebun percobaan yang dapat dicari dan disaring oleh calon mahasiswa, petani mitra, dan peneliti.

## 2. Pengguna dan hak akses
| Peran | Deskripsi | Hak akses |
|---|---|---|
| Pengunjung | Calon mahasiswa, petani, masyarakat | Membaca seluruh halaman publik |
| **Editor** | Staf humas / pengelola kebun | Login; CRUD **Berita & Pengumuman** dan **Komoditas**. Tidak bisa mengelola program studi, fasilitas, pengaturan, pengguna (**403**) |
| **Admin** | Pengelola portal | Semua modul editor + Program Studi, Fasilitas, Pengaturan Situs (hero, sambutan, visi-misi, kontak), Pengguna |

## 3. Fitur publik
| Kode | Fitur | Keterangan |
|---|---|---|
| P1 | Hero | Judul, subjudul, tombol ajakan ke katalog dan program studi |
| P2 | Sambutan rektor | Teks + nama pemberi sambutan (dari pengaturan) |
| P3 | Visi & misi | Halaman `/tentang`; ringkasan visi di beranda |
| P4 | Berita | Daftar berpaginasi (9/halaman) dan detail berslug |
| P5 | Pengumuman | Daftar berpaginasi, detail berslug, 5 terbaru di beranda |
| P6 | Program studi | Daftar program (jenjang, ketua, akreditasi, foto) dengan tombol "Lihat Kurikulum →" yang membuka/menutup panel kurikulum di dalam kartu (hanya jika kurikulum terisi) |
| P7 | Fasilitas | Daftar fasilitas dengan foto |
| P8 | Footer dan header berisi tautan login admin | Header: tombol "Login Admin" di kanan menu "Komoditas Kebun" (juga di menu mobile); berubah menjadi "Dashboard" jika sudah login. Footer: tautan login admin |
| **P9** | **Katalog komoditas kebun percobaan (modul khusus)** | Grid kartu; **pencarian** nama/nama latin; **filter kategori** (Pangan, Hortikultura, Perkebunan, Rempah & Obat) dan **status** (Persiapan Lahan, Masa Tanam, Siap Panen, Sudah Panen); paginasi 9/halaman; halaman detail (nama latin, petak, tanggal tanam, perkiraan panen, hasil ton/ha, deskripsi, foto, komoditas sekategori). Hanya yang `is_published` tampil |

## 4. Fitur admin
| Kode | Fitur | Admin | Editor |
|---|---|---|---|
| A1 | Login / logout (sesi) | ✔ | ✔ |
| A2 | Dashboard ringkasan jumlah data | ✔ | ✔ |
| A3 | CRUD Berita & Pengumuman (+ unggah gambar) | ✔ | ✔ |
| **A4** | **CRUD Komoditas (+ foto, status, kategori, publikasi)** | ✔ | ✔ |
| A5 | CRUD Program Studi (+ foto, kurikulum opsional per semester) | ✔ | ✘ 403 |
| A6 | CRUD Fasilitas (+ foto) | ✔ | ✘ 403 |
| A7 | Pengaturan situs (hero, sambutan, visi-misi, kontak) | ✔ | ✘ 403 |
| A8 | CRUD Pengguna & penetapan role | ✔ | ✘ 403 |

Semua daftar admin: pencarian sederhana + paginasi 10 baris.

## 5. Data
| Tabel | Kolom utama |
|---|---|
| `users` | id, name, email, password, **role** (`admin`/`editor`) |
| `posts` | id, type (`berita`/`pengumuman`), title, **slug unik**, excerpt, body, image, published_at, user_id |
| `study_programs` | id, name, **slug unik**, degree, head, accreditation, description, curriculum (nullable text, 1 baris per semester), image |
| `facilities` | id, name, **slug unik**, description, image |
| **`commodities`** | id, name, **slug unik**, latin_name, category, plot, status, planting_date, harvest_date, yield_per_ha, description, image, is_published |
| `settings` | id, key (unik), value |

Relasi: `posts.user_id → users.id` (nullOnDelete). Gambar disimpan sebagai path di disk `public` (lokal) atau Supabase Storage (online).

## 6. Aturan bisnis dan validasi (server)
- Slug dibuat otomatis dari judul/nama, **unik** (sufiks `-2`, `-3` jika bentrok); dapat diisi manual.
- Komoditas: `name` wajib; `category` dan `status` harus salah satu nilai daftar; `harvest_date ≥ planting_date`; `yield_per_ha` numerik ≥ 0.
- Gambar: tipe gambar, maks 2 MB.
- Email pengguna unik; password min. 8 karakter (opsional saat ubah).
- Pengguna tidak dapat menghapus akunnya sendiri.
- Kurikulum program studi: opsional, `nullable|string|max:5000`; hanya admin yang dapat mengelola.

## 7. Kebutuhan non-fungsional
Responsif pada 360 px dan 1366 px; CSRF aktif; password di-hash; `.env` tidak masuk Git; Data API Supabase dinonaktifkan (akses hanya lewat Laravel); halaman publik < 3 dtk pada koneksi normal.

## 8. Kriteria selesai
1. Semua fitur P1–P9 dan A1–A8 berfungsi lokal (MySQL) dan online (PostgreSQL Supabase + Vercel).
2. ≥ 5 feature test lulus (`php artisan test`), termasuk **editor ditolak 403 pada `/admin/users`**.
3. Modul komoditas: cari, filter, paginasi, detail, dan CRUD (admin & editor) berjalan.
4. Tampilan rapi di 360 px dan 1366 px.
5. Gambar unggahan tersimpan di Supabase Storage dan tampil di versi online.
6. URL Vercel dapat diakses tanpa login untuk halaman publik; admin uji berfungsi.
7. Kurikulum program studi: admin dapat mengisinya lewat form Program Studi; tombol "Lihat Kurikulum" menampilkan panel kurikulum hanya jika terisi; editor ditolak 403 pada pengelolaan program studi.