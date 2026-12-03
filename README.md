# Sistem Data Mahasiswa Poliwangi

REST API Laravel dengan Laravel Sanctum untuk mengelola data mahasiswa, dilengkapi panel data berbasis browser. Proyek ini dibuat untuk UAS Praktikum Interoperabilitas.

- Laporan lengkap: [report.md](report.md)
- Collection pengujian manual: [insomnia-collection.json](insomnia-collection.json)
- Bukti tangkapan layar: [bukti/](bukti/)

## Fitur

- Autentikasi: registrasi, login, profil, logout, dan logout seluruh sesi dengan token Sanctum.
- Otorisasi: tiga peran (Administrator, Operator Akademik, Mahasiswa) melalui middleware `ability` dan `StudentPolicy`.
- CRUD data mahasiswa: daftar, detail, tambah, ubah, dan hapus.
- Pencarian, filter status, filter program studi, filter angkatan, dan paginasi.
- Validasi input dengan pesan kesalahan berbahasa Indonesia.
- Panel data putih-hijau yang menyesuaikan tombol aksi dengan ability pengguna.
- Pengujian: 29 integration test dan 9 unit test menggunakan Pest.

## Teknologi

Laravel 13, PHP 8.4, Laravel Sanctum 4, SQLite, Pest 5, dan Blade + CSS/JavaScript vanilla.

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

- Panel: `http://127.0.0.1:8000/`
- API: `http://127.0.0.1:8000/api`

## Akun Demo

Semua password: `password`

| Peran | Email |
|---|---|
| Administrator | `admin@poliwangi.ac.id` |
| Operator Akademik | `operator@poliwangi.ac.id` |
| Mahasiswa | `mahasiswa@poliwangi.ac.id` |

## Pengujian

```bash
php artisan test --compact
```

Hasil: 38 test lulus, 172 assertion.
