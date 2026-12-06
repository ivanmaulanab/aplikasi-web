<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

---

## Database lokal (SQLite)

Aplikasi SIPINJAM menggunakan SQLite secara lokal dengan file `database/database.sqlite`, sehingga tidak perlu menjalankan server MySQL. Konfigurasi `.env` memakai `DB_CONNECTION=sqlite`; Laravel otomatis menggunakan file database tersebut.

Jalankan migration untuk membuat tabel aplikasi:

```powershell
php artisan migrate
```

Jangan gunakan `migrate:fresh` jika ingin mempertahankan data yang sudah tersimpan.

Untuk menjalankan backend dan frontend, gunakan dua terminal dari direktori proyek:

```powershell
php artisan serve
```

```powershell
cd frontend\aplikasi-SIPINJAM
npm install
npm run dev
```

## Deployment Vercel (Laravel + FrankenPHP)

Vercel mendeteksi `Dockerfile.vercel` dan menggunakan Container Runtime, bukan preset Vite statis. `vercel.json` juga menetapkan framework `container`; jangan mengatur Output Directory ke `dist` atau `public/build`. Vite membangun asset ke `public/build`, lalu FrankenPHP menyajikan `public/` dan meneruskan route Laravel ke `public/index.php`.

Container Runtime Vercel berstatus beta dan menerapkan batasan Vercel Functions. Aktifkan Fluid Compute untuk project, gunakan root direktori repository, lalu pastikan Framework Preset di dashboard adalah **Container**. Container harus melayani port 80. Build lokal Docker membutuhkan Docker Desktop; tidak ada deployment yang dijalankan dalam perubahan ini.

Tambahkan variabel berikut pada **Project Settings → Environment Variables** untuk Production dan Preview sesuai kebutuhan:

| Variabel | Nilai |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Hasil `php artisan key:generate --show`; simpan sebagai Secret di Vercel, jangan commit |
| `APP_URL` | URL deployment/production |
| `DB_CONNECTION` | `pgsql` |
| `DB_URL` | Connection string dari Neon, termasuk `sslmode=require`; simpan sebagai Secret |
| `DB_SSLMODE` | `require` |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `LOG_CHANNEL` | `stderr` |

Database config Laravel menerima `DB_URL` (atau `DATABASE_URL`) dan sudah memiliki koneksi PostgreSQL. Jalankan `php artisan migrate --force` **sekali terhadap database Neon yang benar** sebelum melayani aplikasi; migrasi tidak dijalankan saat image dibangun atau setiap request. Tempatkan region Vercel sedekat mungkin dengan region Neon.

Filesystem production diarahkan ke `r2` secara default agar upload tidak jatuh ke filesystem sementara container. Untuk Cloudflare R2, set `FILESYSTEM_DISK`, `UPLOAD_PUBLIC_DISK`, dan `UPLOAD_PRIVATE_DISK` ke `r2`, lalu tambahkan `R2_ACCESS_KEY_ID`, `R2_SECRET_ACCESS_KEY`, `R2_BUCKET`, `R2_ENDPOINT` dan `R2_PUBLIC_URL` bila asset publik digunakan. Untuk AWS S3, set ketiga disk variable ke `s3` dan isi `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET` serta `AWS_URL` opsional. Simpan seluruh kredensial sebagai Secret di Vercel. Adapter Flysystem untuk R2/S3 sudah tercantum di Composer; jangan aktifkan upload production sebelum bucket dan kredensial tersedia.

Vercel membatasi request body Container hingga 4,5 MB. Dokumen pendukung Laravel dibatasi menjadi 4 MB; file lebih besar harus diunggah langsung ke object storage (misalnya melalui signed URL), bukan melalui request PHP/Vercel.

## Pertemuan 03: Information Architecture, Wireframe & Prototype

Pada Pertemuan 3, proyek **SIPINJAM (Sistem Peminjaman Ruang dan Peralatan Kampus)** berfokus pada perancangan arsitektur informasi, alur interaksi pengguna, wireframe beresolusi terstandarisasi, dan spesifikasi prototipe interaktif pada branch `risky-job3`.

Dokumen lengkap tugas dapat diakses pada direktori [Pertemuan03/](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03):
- **Scope Canvas**: [01-scope-canvas.pdf](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/01-scope-canvas.pdf) | [Markdown](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/01-scope-canvas.md)
- **Sitemap**: [02-sitemap.pdf](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/02-sitemap.pdf) | [Markdown](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/02-sitemap.md)
- **User Flow Pengguna (Mahasiswa)**: [03-user-flow-pengguna.pdf](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/03-user-flow-pengguna.pdf) | [Markdown](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/03-user-flow-pengguna.md)
- **User Flow Admin (Petugas Sarpras)**: [04-user-flow-admin.pdf](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/04-user-flow-admin.pdf) | [Markdown](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/04-user-flow-admin.md)
- **Wireframe Desktop (1440 × 900 px)**: [05-wireframe-desktop.pdf](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/05-wireframe-desktop.pdf) | [Markdown](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/05-wireframe-desktop.md)
- **Wireframe Mobile (390 × 844 px)**: [06-wireframe-mobile.pdf](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/06-wireframe-mobile.pdf) | [Markdown](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/06-wireframe-mobile.md)
- **Spesifikasi Prototipe Interaktif**: [06-prototype.md](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/06-prototype.md)
- **Usability Walkthrough**: [07-usability-walkthrough.pdf](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/07-usability-walkthrough.pdf) | [Markdown](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/07-usability-walkthrough.md)
- **Keputusan Desain**: [08-keputusan-desain.md](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/08-keputusan-desain.md)
- **Figma Blueprint & Layout Specs**: [FIGMA-BLUEPRINT.md](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/FIGMA-BLUEPRINT.md)
- **Matriks Keterlacakan Kebutuhan**: [traceability-matrix.md](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/traceability-matrix.md)
- **README Pertemuan 3**: [README.md](file:///c:/Users/MSI%20NOTEBOOK/Documents/Kulyeah/aplikasi-web/Pertemuan03/README.md)
