# FlipPlay

FlipPlay adalah platform penemuan katalog media (Anime, Manga, Drama, dan Light Novel) berbasis **Laravel 12 REST API** dan **Vanilla ES Modules + Tailwind CSS v4** yang terintegrasi penuh dengan autentikasi **JWT (HS256 stateful revocation)**, otorisasi berbasis **Role (`user` & `creator`)**, **Creator Studio**, upload file cover menggunakan **`FormData`**, serta konfigurasi CORS dan API Base URL terpusat.

---

## Prasyarat Sistem

- PHP 8.2+ (dengan ekstensi `pdo_mysql` untuk aplikasi utama, dan `pdo_sqlite` untuk menjalankan test otomatis)
- Composer
- MySQL 8+
- Node.js 18+ dan npm (untuk kompilasi Tailwind CSS v4)

---

## Instalasi & Cara Menjalankan Project

1. Buat database MySQL bernama `flipplay`.
2. Salin file `.env.example` menjadi `.env`, lalu sesuaikan kredensial MySQL (`DB_USERNAME`, `DB_PASSWORD`) serta variabel `FRONTEND_API_BASE_URL` bila diperlukan:

```sh
cp .env.example .env
```

3. Jalankan perintah instalasi, migrasi + seeder, symlink storage publik, build CSS, dan server lokal:

```sh
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

4. Buka aplikasi di browser pada alamat **`http://127.0.0.1:8000`**.

---

## Konfigurasi Base URL API Terpusat

Base URL API frontend dikelola secara terpusat melalui environment variable di `.env` (lihat `.env.example`):

- **`.env` / `.env.example`**: `FRONTEND_API_BASE_URL=/api` (dapat diubah ke URL penuh seperti `http://127.0.0.1:8000/api` jika frontend dan backend dijalankan lintas port/origin bersama `CORS_ALLOWED_ORIGINS`).
- **`config/app.php`**: membaca `env('FRONTEND_API_BASE_URL', '/api')` ke `config('app.api_base_url')`.
- **Blade Head (`resources/views/partials/head.blade.php` & `home.blade.php`)**: menyuntikkan `<meta name="flipplay-api-base-url" content="{{ config('app.api_base_url') }}">`.
- **`public/js/api-config.js` & `public/js/api-client.js`**: seluruh request HTTP frontend menggunakan helper `buildApiUrl()` dari satu sumber konfigurasi tersebut.

---

## Akun Demo Siap Pakai (Hasil `php artisan migrate --seed`)

Seeder otomatis menyiapkan akun berikut agar project dapat langsung diuji tanpa konfigurasi manual:

| Akun | Email | Password | Role | Kegunaan |
| --- | --- | --- | --- | --- |
| Regular User | `collector@flipplay.test` | `Password123!` | `user` | Menguji pembatasan akses (Creator Studio disembunyikan & ditolak `403`) |
| Creator | `creator@flipplay.test` | `Password123!` | `creator` | Mengakses Creator Studio, tambah konten, dan upload cover `FormData` |

> **Catatan Promosi Role Manual (Opsional):** Setiap registrasi baru melalui `/register` atau `POST /api/register` selalu mendapatkan role `user`. Untuk mempromosikan akun hasil registrasi baru menjadi `creator` secara manual, gunakan `php artisan tinker`:
>
> ```php
> $creator = App\Models\User::where('email', 'creator@example.test')->firstOrFail();
> $creator->forceFill(['role' => 'creator'])->save();
> ```

---

## Halaman Frontend & Alur Demo Modul 6

| Route Web | Halaman | Keterangan |
| --- | --- | --- |
| `GET /` | Halaman Utama | Menampilkan Hero Carousel, pencarian judul, filter Aura/Tipe di Vibe Grid, tombol Login/Register, atau info user + Logout + menu **Creator Studio** (khusus `role: creator`). |
| `GET /register` | Registrasi | Mendaftarkan pengguna baru (`role: user`), menampilkan loading state & pesan error validasi (`422`), lalu mengarahkan ke `/login`. |
| `GET /login` | Login | Mengirim kredensial ke `POST /api/login`, menyimpan token JWT ke `localStorage`, lalu mengarahkan ke halaman utama (`/`). |
| `GET /creator-studio` | Creator Studio (Katalog) | Hanya dapat diakses oleh `role: creator`. Menampilkan grid katalog konten milik creator, preview & link URL file API, upload ulang cover `FormData`, hapus konten, serta menolak `role: user` (`403`) dan guest/pasca-logout (`401`). |
| `GET /creator-studio/create` | Tambah Konten Baru | Hanya dapat diakses oleh `role: creator`. Menyediakan formulir terpisah untuk menambahkan konten baru dan mengunggah cover via `FormData`. |

### Urutan Pengujian Alur Demo

1. Buka `/register`, daftarkan akun baru (`role: user`), lalu login melalui `/login`.
2. Pastikan token JWT tersimpan di `localStorage` (`flipplay_jwt_token`), katalog tampil di `/`, dan menu **Creator Studio tidak muncul**.
3. Coba akses langsung `/creator-studio` sebagai `role: user` — form disembunyikan dan API menolak dengan **HTTP 403 Forbidden**.
4. Klik **Logout** (`POST /api/logout` dipanggil dan token dihapus), lalu login di `/login` menggunakan akun `creator@flipplay.test` (`Password123!`).
5. Di halaman utama (`/`), menu **Creator Studio** kini muncul di header dan sidebar. Buka `/creator-studio`.
6. Isi form **Tambah Konten Baru** beserta file gambar cover (JPG/PNG/WebP maks. 2 MB) dan klik **Simpan & Unggah Konten** (menggunakan `FormData`).
7. Klik link **Lihat File Gambar dari URL API** untuk memastikan file dapat diakses melalui URL publik `/storage/media/...`, lalu buka halaman utama (`/`) untuk melihat konten baru langsung tampil di Vibe Grid.
8. Klik **Logout** di Creator Studio: token dicabut di server & dihapus di client, workspace langsung tertutup, dan percobaan akses/klik **Uji Ulang Request Protected** ditolak dengan **HTTP 401 Unauthorized**.

---

## Dokumentasi Endpoint API

Seluruh endpoint berada di bawah prefix `/api` dan menggunakan header `Accept: application/json`. Endpoint yang membutuhkan autentikasi wajib menyertakan header `Authorization: Bearer <token>`.

| Method | Endpoint | Auth | Role | Deskripsi |
| --- | --- | --- | --- | --- |
| `POST` | `/api/register` | Tidak | Public | Mendaftarkan pengguna baru (otomatis mendapat role `user`) dan mengembalikan token JWT (`201`, error validasi `422`). |
| `POST` | `/api/login` | Tidak | Public | Memverifikasi email & password pengguna dan mengembalikan token JWT beserta profil user (`200`, gagal `401`). |
| `GET` | `/api/me` | Ya (`Bearer JWT`) | `user`, `creator` | Mengambil data profil & role pengguna yang sedang terautentikasi. |
| `POST` | `/api/logout` | Ya (`Bearer JWT`) | `user`, `creator` | Mencabut (revoke) token JWT aktif dari tabel `api_tokens` sehingga tidak bisa dipakai lagi. |
| `GET` | `/api/media` | Tidak | Public | Mengambil daftar seluruh media di katalog; mendukung filter query `?search=` dan `?type=`. |
| `GET` | `/api/media/{media}` | Tidak | Public | Mengambil detail satu item media beserta daftar user yang mengoleksinya. |
| `GET` | `/api/creator/media` | Ya (`Bearer JWT`) | `creator` | Mengambil daftar konten media yang dibuat oleh creator yang sedang login (`401` tanpa token, `403` untuk role `user`). |
| `POST` | `/api/creator/media` | Ya (`Bearer JWT`) | `creator` | Menambahkan item media baru milik creator yang sedang login (`201`, error validasi `422`). |
| `GET` | `/api/creator/media/{media}` | Ya (`Bearer JWT`) | `creator` | Mengambil detail satu item media milik creator yang sedang login (`404` jika milik orang lain). |
| `PUT/PATCH` | `/api/creator/media/{media}` | Ya (`Bearer JWT`) | `creator` | Memperbarui metadata media milik creator yang sedang login (`422` jika duplikat judul+tipe). |
| `DELETE` | `/api/creator/media/{media}` | Ya (`Bearer JWT`) | `creator` | Menghapus item media milik creator yang sedang login (`204 No Content`). |
| `POST` | `/api/creator/media/{media}/image` | Ya (`Bearer JWT`) | `creator` | Mengunggah file cover menggunakan `multipart/form-data` (`FormData` field `image`: JPG/JPEG/PNG/WebP, maks. 2 MB) dan memperbarui URL gambar media. |
| `POST` | `/api/media` | Ya (`Bearer JWT`) | `creator` | Membuat media baru (endpoint kompatibilitas Modul 4 dengan proteksi creator). |
| `PUT/PATCH` | `/api/media/{media}` | Ya (`Bearer JWT`) | `creator` | Memperbarui media milik creator yang sedang login (kompatibilitas Modul 4). |
| `DELETE` | `/api/media/{media}` | Ya (`Bearer JWT`) | `creator` | Menghapus media milik creator yang sedang login (kompatibilitas Modul 4). |
| `GET` | `/api/users` | Tidak | Public | Menampilkan daftar pengguna beserta relasi koleksi media mereka. |
| `GET` | `/api/users/{user}/collection` | Tidak | Public | Menampilkan daftar koleksi media milik seorang pengguna. |
| `POST` | `/api/users/{user}/collection/{media}` | Tidak | Public | Menambahkan media ke koleksi pengguna (`201`, atau `409 Conflict` jika sudah ada). |
| `DELETE` | `/api/users/{user}/collection/{media}` | Tidak | Public | Menghapus media dari koleksi pengguna (`200`, atau `404` jika tidak terdaftar). |

---

## Pengujian dengan Postman & Automated Test

### Postman Collection

Import file [`postman/FlipPlay.postman_collection.json`](./postman/FlipPlay.postman_collection.json) ke Postman:

1. Variabel `base_url` sudah disiapkan ke `http://127.0.0.1:8000`.
2. Anda dapat langsung menjalankan **Login seeded creator (`creator@flipplay.test`)** jika sudah menjalankan `php artisan migrate --seed`, atau menjalankan alur registrasi penuh (`Register user` → `Login user` → `Reject user from Creator Studio (403)` → `Register creator account` + promosi Tinker → `Login creator`).
3. Pada request **Upload media image**, pilih file gambar lokal (`.jpg`, `.png`, atau `.webp`, maks. 2 MB) pada field `formdata` key `image`.
4. Di akhir koleksi, jalankan **Logout creator** diikuti **Reject protected request after logout (401)** untuk memverifikasi pencabutan token JWT.

### PHPUnit Test Suite

Jalankan seluruh pengujian fitur API & halaman frontend:

```sh
php artisan test
```
