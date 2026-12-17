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

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Akun Demo (khusus pengujian lokal)

| Peran | Email | Password |
| --- | --- | --- |
| Admin | admin@sibiner.test | password123 |
| Pengguna | mahasiswa@sibiner.test | password123 |

Akun dibuat oleh `PenggunaSeeder` (`php artisan db:seed --class=PenggunaSeeder`). Password disimpan dalam bentuk hash. Jangan memakai password ini di server produksi.

## Hak Akses (RBAC)

Role disimpan di kolom `peran` tabel `pengguna`. Pembatasan dilakukan di sisi server oleh `RoleMiddleware` (alias `role`), menu disesuaikan di Blade.

| Fitur | Admin | Petugas | Pengguna |
| --- | --- | --- | --- |
| Dashboard | Ya (semua data) | Ya (semua data) | Ya (data sendiri) |
| Kategori | Ya | - | - |
| Daftar buku | Ya | Ya | Lihat |
| Tambah, edit, hapus buku | Ya | Ya | - |
| Daftar peminjaman | Semua | Semua | Milik sendiri |
| Ajukan peminjaman | - | - | Ya |
| Setujui, tolak, ubah, tandai dikembalikan | Ya | Ya | - |
| Kembalikan e-book sendiri | - | - | Ya |

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@sibiner.test | password123 |
| Petugas | petugas@sibiner.test | password123 |
| Pengguna | mahasiswa@sibiner.test | password123 |

Akun demo hanya untuk pengujian lokal (`php artisan db:seed --class=PenggunaSeeder`).

## Checkpoint Pertemuan 12: File, Dashboard, dan Reporting

File management
- Upload sampul buku (jpg, jpeg, png, webp, maks. 2 MB), path disimpan di kolom buku.gambar_sampul.
- Sampul lama dihapus saat diganti dan saat buku dihapus (Buku::hapusSampul).

Dashboard (sumber: tabel buku, kategori, peminjaman)
| Indikator | Sumber | Makna |
|---|---|---|
| Total buku, e-book, buku fisik, kategori | tabel buku dan kategori | Ukuran koleksi |
| Total peminjaman | tabel peminjaman | Beban layanan (anggota hanya melihat miliknya) |
| Status peminjaman, terlambat | peminjaman per status dan batas_waktu | Posisi tiap transaksi dalam workflow |
| Stok menipis (staf) / jatuh tempo (anggota) | buku.stok / peminjaman.batas_waktu | Hal yang perlu ditindaklanjuti |
| Peminjaman terbaru dan grafik 6 bulan | peminjaman.diajukan_pada | Tren dan aktivitas terkini |

Laporan (hanya Super Admin dan Admin)
- Peminjaman: filter periode dan status, ringkasan per status dan terlambat.
- Stok Buku: filter jenis dan stok menipis, ringkasan stok, dipinjam, rusak/hilang.
- Kerusakan Buku: filter periode dan tingkat, ringkasan eksemplar per tingkat.
- Cetak lewat browser dan unduh XLSX; periode tidak valid ditolak validasi.

## Checkpoint Pertemuan 13: REST API

Autentikasi: Laravel Sanctum (token Bearer). Header wajib: Accept: application/json
Login: POST /api/login, lalu kirim header Authorization: Bearer <token>

| Method | Endpoint | Fungsi | Role | Status utama |
|---|---|---|---|---|
| POST | /api/login | Mendapatkan token | publik | 200 / 401 / 422 |
| POST | /api/logout | Mencabut token | semua | 200 / 401 |
| GET | /api/me | Profil pengguna token | semua | 200 / 401 |
| GET | /api/buku | Daftar buku (search, jenis, id_kategori, page) | semua | 200 / 401 |
| GET | /api/buku/{id} | Detail buku | semua | 200 / 404 |
| POST | /api/buku | Tambah buku | superadmin, admin, petugas | 201 / 403 / 422 |
| PUT/PATCH | /api/buku/{id} | Ubah buku | superadmin, admin, petugas | 200 / 404 / 422 |
| DELETE | /api/buku/{id} | Hapus buku | superadmin, admin, petugas | 204 / 404 / 422 |
| GET | /api/peminjaman | Daftar peminjaman (search, status, page); anggota hanya miliknya | semua | 200 / 401 |
| GET | /api/peminjaman/{id} | Detail peminjaman | pemilik / staf | 200 / 403 / 404 |
| POST | /api/peminjaman | Ajukan peminjaman | pengguna | 201 / 403 / 422 |
| POST | /api/peminjaman/{id}/kembalikan | Kembalikan atau serahkan buku | pengguna (pemilik) | 200 / 403 / 422 |
| PATCH | /api/peminjaman/{id}/status | Ubah status (setujui, tolak, selesai) | superadmin, admin, petugas | 200 / 403 / 422 |

Business rule tetap berlaku di API karena memakai PeminjamanService yang sama dengan web
(stok, maksimal 3 pinjaman aktif, validasi transisi status, DB::transaction).

Format respons: data tunggal {"data": {...}, "success": true, "message": "..."};
daftar memakai paginate(10) dengan data, links, dan meta; error validasi 422 berisi message dan errors.

## Menjalankan di komputer baru

Prasyarat: PHP 8.3 (ekstensi zip dan gd aktif), Composer, Git, XAMPP (MySQL menyala).

    git clone https://github.com/ferraanggun12-tech/perpustakaan-kel2.git perpus
    cd perpus
    powershell -ExecutionPolicy Bypass -File .\setup.ps1
    php artisan serve

Foto sampul ada di public/sampul dan datanya di database/dump/perpustakaan.sql,
jadi semua buku dan gambarnya langsung tampil. Jika XAMPP tidak di C:\xampp:
    powershell -ExecutionPolicy Bypass -File .\setup.ps1 -Xampp "D:\xampp"
