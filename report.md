# DOKUMENTASI SISTEM DATA MAHASISWA POLIWANGI

**REST API Laravel + Laravel Sanctum dan Panel Data**

Tugas UAS Mata Kuliah Interoperabilitas

| Keterangan | Isi |
|---|---|
| Nama | Antoni Silha Indriyan Priyadi |
| NIM | 362558302006 |
| Kelas | 2E |
| Program Studi | D4 Teknologi Rekayasa Perangkat Lunak |
| Mata Kuliah | Interoperabilitas |
| Dosen Pengampu | Ahmad Ripaldi, S.Kom. |

---

## Kesesuaian dengan Ketentuan UAS

| Ketentuan | Implementasi | Lokasi |
|---|---|---|
| Autentikasi | Registrasi, login, profil, logout, dan logout seluruh sesi dengan token Sanctum | Bagian 6, `app/Http/Controllers/Api/AuthController.php` |
| Otorisasi | Middleware `ability` dan `StudentPolicy` untuk tiga peran | Bagian 4, `app/Policies/StudentPolicy.php` |
| CRUD | Daftar, detail, tambah, ubah, dan hapus data mahasiswa | Bagian 6, `StudentController` |
| Validation | Form Request dengan pesan kesalahan berbahasa Indonesia | Bagian 7, `app/Http/Requests/` |
| Integration Testing | 29 test pada `tests/Feature` | Bagian 10.1 |
| Unit Testing | 9 test pada `tests/Unit` | Bagian 10.1 |
| Laporan markdown di dalam project | Dokumen ini | `report.md` |

## 1. Ringkasan Sistem

Sistem Data Mahasiswa Poliwangi adalah REST API untuk mengelola data mahasiswa. API menyediakan autentikasi berbasis token, otorisasi tiga peran, operasi CRUD, validasi, pencarian, filter, dan paginasi. Sebagai pelengkap, tersedia panel data berbasis browser untuk mencoba alur tersebut secara langsung.

Fitur utama:

- Registrasi akun, login, profil, logout satu sesi, dan logout seluruh sesi.
- CRUD data mahasiswa: daftar, detail, tambah, ubah, dan hapus.
- Pencarian berdasarkan NIM, nama, atau email.
- Filter berdasarkan status, program studi, dan angkatan.
- Otorisasi berbasis peran dan *token ability* Sanctum.
- Validasi input dengan pesan kesalahan berbahasa Indonesia.
- Panel data dengan tampilan putih-hijau yang menyesuaikan tombol aksi dengan ability pengguna.

## 2. Teknologi

| Komponen | Versi | Keterangan |
|---|---|---|
| Laravel | 13.x | Framework utama |
| PHP | 8.4 | Runtime |
| Laravel Sanctum | 4.x | Autentikasi token dan ability |
| SQLite | - | Database pengembangan dan pengujian manual |
| Pest | 5.x | Pengujian unit dan integrasi |
| Laravel Pint | 1.x | Formatter kode |
| Blade, CSS, JavaScript vanilla | - | Panel data tanpa framework frontend |

## 3. Arsitektur dan Alur Request

```mermaid
flowchart LR
    A[Klien / Insomnia] -->|Bearer Token| B[Route]
    B --> C[auth:sanctum]
    C --> D[ability]
    D --> E[Form Request]
    E --> F[Controller]
    F --> G[Policy]
    G --> H[Model Eloquent]
    H --> I[(SQLite)]
    F --> J[API Resource]
    J -->|JSON| A
```

Alur satu permintaan:

1. Klien mengirim request dengan header `Authorization: Bearer <token>`.
2. Route mengarahkan ke endpoint yang sesuai.
3. `auth:sanctum` memverifikasi token.
4. Middleware `ability` memeriksa kemampuan token.
5. Form Request memvalidasi input.
6. Controller menjalankan logika bisnis.
7. Policy memeriksa kepemilikan objek, misalnya data milik mahasiswa.
8. Model mengambil atau menyimpan data ke SQLite.
9. API Resource mengubah data menjadi respons JSON.

## 4. Peran dan Hak Akses

| Kemampuan | Administrator | Operator Akademik | Mahasiswa |
|---|:---:|:---:|:---:|
| Melihat seluruh data | Ya | Ya | Tidak |
| Melihat data sendiri | Ya | Ya | Ya |
| Menambah data | Ya | Ya | Tidak |
| Mengubah data | Ya | Ya | Tidak |
| Menghapus data | Ya | Tidak | Tidak |

Pemetaan *token ability*:

| Peran | Ability |
|---|---|
| Administrator | `students:read`, `students:create`, `students:update`, `students:delete` |
| Operator Akademik | `students:read`, `students:create`, `students:update` |
| Mahasiswa | `students:read-own` |

Otorisasi berlapis: middleware `auth:sanctum`, middleware `ability`, dan Policy kepemilikan data. Mahasiswa hanya dapat membaca data yang terhubung dengan akunnya.

## 5. Database

Tabel utama:

| Tabel | Isi |
|---|---|
| `users` | Akun pengguna: `name`, `email`, `password`, `role` |
| `students` | Data mahasiswa |
| `personal_access_tokens` | Token Sanctum |

Struktur tabel `students`:

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint unsigned | Primary key |
| `user_id` | bigint unsigned, nullable, unique | Relasi ke akun pengguna |
| `nim` | varchar(20), unique | Nomor Induk Mahasiswa |
| `nama` | varchar(100) | Nama lengkap |
| `email` | varchar(255), unique | Email mahasiswa |
| `program_studi` | varchar(100) | Program studi |
| `angkatan` | smallint unsigned | Tahun angkatan |
| `jenis_kelamin` | enum(L, P) | Jenis kelamin |
| `no_hp` | varchar(20), nullable | Nomor HP |
| `alamat` | text, nullable | Alamat |
| `ipk` | decimal(3,2), nullable | Indeks Prestasi Kumulatif |
| `status` | varchar(20) | `aktif`, `cuti`, `lulus`, `drop_out` |

Relasi: satu pengguna memiliki nol atau satu data mahasiswa dan dapat memiliki banyak token. Satu mahasiswa hanya terhubung ke satu akun.

Seeder membuat 3 akun demo dan 21 data mahasiswa.

## 6. Endpoint API

Base URL: `http://127.0.0.1:8000/api`

| Metode | Endpoint | Fungsi | Akses |
|---|---|---|---|
| POST | `/auth/register` | Registrasi akun | Publik |
| POST | `/auth/login` | Login dan menerbitkan token | Publik |
| GET | `/auth/me` | Profil pengguna login | Token |
| POST | `/auth/logout` | Logout sesi saat ini | Token |
| POST | `/auth/logout-all` | Logout seluruh sesi | Token |
| GET | `/students` | Daftar mahasiswa | `students:read` atau `students:read-own` |
| GET | `/students/{student}` | Detail mahasiswa | `students:read` atau `students:read-own` |
| POST | `/students` | Tambah mahasiswa | `students:create` |
| PUT/PATCH | `/students/{student}` | Ubah mahasiswa | `students:update` |
| DELETE | `/students/{student}` | Hapus mahasiswa | `students:delete` |

Parameter daftar mahasiswa:

| Parameter | Contoh | Fungsi |
|---|---|---|
| `page` | `1` | Halaman data |
| `per_page` | `10` | Jumlah data per halaman, maksimal 100 |
| `search` | `Budi` | Cari NIM, nama, atau email |
| `status` | `aktif` | Filter status |
| `program_studi` | `D4 Teknologi Rekayasa Perangkat Lunak` | Filter program studi |
| `angkatan` | `2024` | Filter angkatan |

Status code yang digunakan: `200`, `201`, `204`, `401`, `403`, `404`, dan `422`.

## 7. Validasi Input

| Field | Aturan |
|---|---|
| `nim` | Wajib, maksimal 20 karakter, unik |
| `nama` | Wajib, maksimal 100 karakter |
| `email` | Wajib, format email, maksimal 255 karakter, unik |
| `program_studi` | Wajib, maksimal 100 karakter |
| `angkatan` | Wajib, integer, antara 2000 dan tahun berjalan |
| `jenis_kelamin` | Wajib, `L` atau `P` |
| `no_hp` | Opsional, format `08` diikuti 8-12 digit |
| `alamat` | Opsional, maksimal 500 karakter |
| `ipk` | Opsional, numerik, antara 0 dan 4 |
| `status` | Opsional, salah satu `aktif`, `cuti`, `lulus`, `drop_out` |

Jika validasi gagal, API mengembalikan HTTP `422` beserta objek `errors` per field dengan pesan berbahasa Indonesia.

## 8. Panel Data

| Alamat | Keterangan |
|---|---|
| `/` | Halaman panel data |
| `/ui` | Alias halaman panel data |

Fitur panel:

1. Login dengan akun demo atau akun sendiri melalui API Sanctum.
2. Token disimpan di `sessionStorage` dan divalidasi melalui `/auth/me`.
3. Tabel data dengan pencarian, filter status, filter program studi, filter angkatan, dan paginasi.
4. Modal tambah, detail, ubah, dan konfirmasi hapus.
5. Kesalahan validasi ditampilkan per field berdasarkan respons HTTP 422.
6. Tombol tambah, ubah, dan hapus hanya muncul sesuai ability pengguna.
7. Tampilan responsif untuk layar kecil.

Perilaku per peran:

| Peran | Tampilan |
|---|---|
| Administrator | Seluruh data dan tombol tambah, ubah, hapus |
| Operator Akademik | Seluruh data dan tombol tambah, ubah tanpa hapus |
| Mahasiswa | Hanya data sendiri, tanpa tombol aksi |

## 9. Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Panel: `http://127.0.0.1:8000/`
API: `http://127.0.0.1:8000/api`

Akun demo (password semuanya `password`):

| Peran | Email | Keterangan |
|---|---|---|
| Administrator | `admin@poliwangi.ac.id` | Akses penuh |
| Operator Akademik | `operator@poliwangi.ac.id` | Tanpa hapus |
| Mahasiswa | `mahasiswa@poliwangi.ac.id` | Terhubung NIM `2023000001` |

Untuk mengembalikan data ke kondisi awal: `php artisan migrate:fresh --seed`.

## 10. Pengujian

### 10.1 Pengujian Otomatis

Pengujian menggunakan Pest dengan `RefreshDatabase` dan SQLite in-memory.

| Berkas | Jumlah | Cakupan |
|---|---:|---|
| `tests/Feature/AuthTest.php` | 9 | Registrasi, login, profil, logout, akses tanpa token |
| `tests/Feature/StudentCrudTest.php` | 12 | CRUD, pencarian, filter, paginasi, validasi |
| `tests/Feature/StudentAuthorizationTest.php` | 7 | Otorisasi per peran dan kepemilikan data |
| `tests/Feature/ExampleTest.php` | 1 | Pengujian dasar aplikasi |
| `tests/Unit/UserRoleTest.php` | 3 | Ability dan label peran |
| `tests/Unit/StudentStatusTest.php` | 2 | Label dan status aktif |
| `tests/Unit/StudentModelTest.php` | 3 | Casting enum dan atribut model |
| `tests/Unit/ExampleTest.php` | 1 | Pengujian dasar |

Perintah:

```bash
php artisan test --compact
```

Hasil: **38 test lulus, 172 assertion, 13,36 detik** (29 integration test dan 9 unit test).

### 10.2 Pengujian Manual dengan Insomnia

Collection tersedia pada `insomnia-collection.json` dan berisi 23 request untuk seluruh endpoint.

Persiapan:

1. Jalankan `php artisan serve`.
2. Impor collection: **File > Import > From File**.
3. Buat environment `SIPOLI Lokal`:

```json
{
  "base_url": "http://127.0.0.1:8000/api",
  "token_admin": "",
  "token_operator": "",
  "token_mahasiswa": "",
  "student_id": "4",
  "other_student_id": "4"
}
```

4. Login melalui request **Login Admin**, **Login Operator**, dan **Login Mahasiswa**.
5. Salin nilai `token` dari respons ke variabel `token_admin`, `token_operator`, dan `token_mahasiswa`.
6. Gunakan salah satu cara otorisasi: header `Authorization: Bearer {{token_admin}}` atau tab **Auth > Bearer Token**. Jangan aktifkan keduanya.

Skenario yang dijalankan dan hasilnya:

| Kategori | Skenario | Hasil | Status |
|---|---|---|---|
| Authentication | Registrasi akun baru | HTTP 201; `data.id` 4, `role` mahasiswa, ability `students:read-own` | Sesuai |
| Authentication | Login Administrator | HTTP 200; data Administrator, 4 ability | Sesuai |
| Authentication | Login Operator Akademik | HTTP 200; data Operator Akademik, 3 ability | Sesuai |
| Authentication | Login Mahasiswa | HTTP 200; data Antoni Mahasiswa, ability `students:read-own` | Sesuai |
| Authentication | Profil Administrator | HTTP 200; data Administrator, `student` bernilai `null` | Sesuai |
| Authentication | Profil Mahasiswa | HTTP 200; data mahasiswa NIM `2023000001` | Sesuai |
| Authentication | Logout lalu memakai token yang sama | HTTP 401; `Unauthenticated.` | Sesuai |
| Authorization | Operator menghapus data | HTTP 403; `Invalid ability provided.` | Sesuai |
| Authorization | Mahasiswa menambah data | HTTP 403; `Invalid ability provided.` | Sesuai |
| Authorization | Mahasiswa melihat daftar | HTTP 200; 1 data milik sendiri | Sesuai |
| Authorization | Mahasiswa membuka data lain | HTTP 403; `This action is unauthorized.` | Sesuai |
| CRUD | Daftar dengan paginasi | HTTP 200; `links` dan `meta` tersedia | Sesuai |
| CRUD | Tambah mahasiswa | HTTP 201; `id` 28, NIM `2024999999` | Sesuai |
| CRUD | Validasi body kosong | HTTP 422; 6 field error | Sesuai |
| CRUD | Ubah mahasiswa | HTTP 200; `ipk` 3,8 dan `status` cuti | Sesuai |
| CRUD | Hapus mahasiswa | HTTP 204 tanpa body | Sesuai |

Data uji yang dipakai: registrasi dengan nama `Jacky Chan`, tambah mahasiswa dengan nama `Mahasiswa Silha` dan email `mahasiswa.silha@example.com`, sedangkan ubah dan hapus memakai `student_id` `4`.

Skenario lain pada collection belum dilengkapi tangkapan layar, yaitu registrasi email duplikat, konfirmasi password tidak cocok, login password salah, logout seluruh sesi, akses tanpa token, pencarian, filter, detail, validasi nilai tidak valid, NIM atau email duplikat, dan data tidak ditemukan.

### 10.3 Bukti Pengujian

**Registrasi akun baru** — `POST /api/auth/register` dengan nama `Jacky Chan` dan email `jacky.chan@example.com` mengembalikan HTTP 201, `role` mahasiswa, dan ability `students:read-own`.

![Bukti registrasi akun](bukti/01-registrasi-201.png)

**Login Administrator** — `POST /api/auth/login` mengembalikan HTTP 200 dengan data Administrator dan empat ability.

![Bukti login Administrator](bukti/02-login-admin-200.png)

**Login Operator Akademik** — `POST /api/auth/login` mengembalikan HTTP 200 dengan data Operator Akademik dan tiga ability (`students:read`, `students:create`, `students:update`).

![Bukti login Operator Akademik](bukti/03-login-operator-200.png)

**Login Mahasiswa** — `POST /api/auth/login` mengembalikan HTTP 200 dengan data Antoni Mahasiswa dan ability `students:read-own`.

![Bukti login Mahasiswa](bukti/04-login-mahasiswa-200.png)

**Profil Administrator** — `GET /api/auth/me` dengan header `Authorization: Bearer {{token_admin}}` mengembalikan HTTP 200, data Administrator, dan `student` bernilai `null`.

![Bukti profil Administrator](bukti/05-profil-admin.png)

**Profil Administrator melalui tab Auth** — `token_admin` diisi pada tab **Auth > Bearer Token** dan menghasilkan HTTP 200 dengan data Administrator yang sama.

![Bukti profil Administrator melalui tab Auth](bukti/06-profil-admin-auth.png)

**Profil Mahasiswa** — `GET /api/auth/me` dengan `token_mahasiswa` mengembalikan HTTP 200 beserta data mahasiswa NIM `2023000001` atas nama `Antoni Mahasiswa`.

![Bukti profil Mahasiswa](bukti/07-profil-mahasiswa.png)

**Daftar mahasiswa** — `GET /api/students?page=1&per_page=10` mengembalikan HTTP 200 dengan `data`, `links`, dan `meta`.

![Bukti daftar mahasiswa](bukti/08-daftar-mahasiswa.png)

**Tambah mahasiswa** — `POST /api/students` mengembalikan HTTP 201 dengan `id` 28, NIM `2024999999`, dan nama `Mahasiswa Silha`.

![Bukti tambah mahasiswa](bukti/09-tambah-mahasiswa.png)

**Validasi kosong** — body `{}` menghasilkan HTTP 422 dengan pesan `NIM wajib diisi. (and 5 more errors)` dan enam field error.

![Bukti validasi kosong](bukti/10-validasi-422.png)

**Ubah mahasiswa** — `PATCH /api/students/4` hanya mengubah `ipk` menjadi 3,8 dan `status` menjadi `cuti`, respons HTTP 200.

![Bukti ubah mahasiswa](bukti/11-ubah-mahasiswa.png)

**Operator menghapus data** — `DELETE /api/students/4` dengan `token_operator` ditolak HTTP 403 `Invalid ability provided.`

![Bukti operator gagal menghapus](bukti/12-operator-hapus-403.png)

**Mahasiswa menambah data** — `POST /api/students` dengan `token_mahasiswa` ditolak HTTP 403 `Invalid ability provided.`

![Bukti mahasiswa gagal menambah](bukti/13-mahasiswa-tambah-403.png)

**Daftar milik mahasiswa** — `GET /api/students` dengan `token_mahasiswa` hanya mengembalikan satu data, NIM `2023000001`.

![Bukti daftar milik mahasiswa](bukti/14-mahasiswa-daftar-sendiri.png)

**Mahasiswa membuka data lain** — `GET /api/students/4` dengan `token_mahasiswa` ditolak HTTP 403 `This action is unauthorized.`

![Bukti mahasiswa gagal mengakses data lain](bukti/15-mahasiswa-akses-lain-403.png)

**Hapus mahasiswa** — `DELETE /api/students/4` dengan `token_admin` mengembalikan HTTP 204 tanpa body.

![Bukti hapus mahasiswa](bukti/16-hapus-204.png)

**Logout dan token dicabut** — pemakaian ulang `token_admin` setelah logout menghasilkan HTTP 401 `Unauthenticated.`

![Bukti logout dan token dicabut](bukti/17-logout-401.png)

**Pengujian otomatis** — `php artisan test --compact` menampilkan 38 test lulus dengan 172 assertion.

![Bukti pengujian unit dan integrasi](bukti/18-hasil-pest.png)

**Panel login** — halaman login dengan pilihan akun demo Administrator, Operator Akademik, dan Mahasiswa.

![Bukti halaman login panel](bukti/19-panel-login.png)

**Panel Administrator** — menampilkan 21 data, 4 program studi, 4 ability aktif, serta tombol tambah, ubah, dan hapus.

![Bukti panel Administrator](bukti/20-panel-admin.png)

**Panel Mahasiswa** — hanya menampilkan satu data milik sendiri, dengan 1 ability aktif dan tanpa tombol aksi.

![Bukti panel Mahasiswa](bukti/21-panel-mahasiswa.png)

### 10.4 Rekapitulasi

| Jenis Pengujian | Jumlah | Sesuai | Tidak Sesuai |
|---|---:|---:|---:|
| Manual Insomnia | 16 skenario | 16 | 0 |
| Unit testing | 9 test | 9 | 0 |
| Integration testing | 29 test | 29 | 0 |
| **Total otomatis** | **38 test** | **38** | **0** |

Seluruh 16 skenario manual yang tercatat telah dibuktikan dengan tangkapan layar dan sesuai dengan hasil yang diharapkan. Skenario lain pada collection belum dilengkapi tangkapan layar sehingga tidak dihitung.

## 11. Struktur Proyek

```text
app/
├── Enums/                 UserRole, StudentStatus
├── Http/
│   ├── Controllers/Api/   AuthController, StudentController
│   ├── Requests/          validasi autentikasi dan mahasiswa
│   └── Resources/         StudentResource, UserResource
├── Models/                Student, User
└── Policies/              StudentPolicy
database/                  migration, seeder, factory, database.sqlite
public/                    css/ui.css, js/ui.js
resources/views/ui/        index.blade.php
routes/                    api.php, web.php
tests/                     Feature, Unit, Pest.php, TestCase.php
bukti/                     tangkapan layar pengujian
insomnia-collection.json   collection pengujian manual
```

## 12. Catatan

- Password disimpan sebagai hash dan login/registrasi dibatasi `throttle:10,1`.
- Pengujian otomatis memakai SQLite in-memory agar database pengembangan tidak berubah.
- `php artisan migrate:fresh --seed` menghapus seluruh token, sehingga perlu login ulang sebelum pengujian manual.
- Nilai token pada laporan tidak ditampilkan; token disimpan pada environment Insomnia.
