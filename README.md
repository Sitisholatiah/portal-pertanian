<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Portal Institut Pertanian Banua Lestari

Portal resmi institut pertanian dengan **katalog komoditas kebun percobaan** sebagai modul khusus.
UAS Praktik Web, Project No. 8 (Institut pertanian).

- **Versi online:** https://ISI-URL-VERCEL.vercel.app
- **Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online)

## ERD

![ERD](docs/erd.png)

Satu pengguna dapat menulis banyak berita/pengumuman (`posts.user_id`). Tabel `commodities` adalah modul khusus.

## Fitur

**Publik:** hero, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, footer, dan **katalog komoditas** (cari, filter kategori dan status, paginasi, halaman detail).

**Admin (`/login`):**
- **Admin:** semua modul, termasuk program studi, fasilitas, pengaturan situs, dan pengguna.
- **Editor:** hanya berita/pengumuman dan komoditas. Akses ke modul lain ditolak (403).

## Dokumen

| Berkas | Isi |
|---|---|
| `docs/PRD.md` | Product Requirements Document |
| `docs/prompt-desain.md` | Prompt desain (Google Stitch) |
| `docs/prompt-frontend.md` | Prompt frontend |
| `docs/prompt-backend.md` | Prompt backend |
| `docs/erd.png` | Diagram ERD |
| `AGENTS.md` | Aturan untuk agen AI |
| `libraries.txt` | Daftar pustaka |

## Menjalankan di lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur database MySQL di `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=ipbl`, `FILESYSTEM_DISK=public`), lalu:

```bash
php artisan storage:link
php artisan migrate:fresh --seed
php artisan test
npm run dev
php artisan serve
```

Akun uji dikirim terpisah kepada dosen.

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).