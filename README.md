# RuangBaca - Portal Baca Artikel

**Nama:** Alvin Al Aziz | **NIM:** 312510044 | **Kelas:** I252A | **Mata Kuliah:** Pemrograman Web

## Deskripsi

RuangBaca adalah aplikasi web untuk membaca artikel, dibuat dengan PHP (OOP dan modular), routing `.htaccess`, MySQL, dan Tailwind CSS (mobile first).

## Fitur dan Hak Akses

| Fitur | Tamu | User | Admin |
|---|---|---|---|
| Baca, cari, filter, pagination | Ya | Ya | Ya |
| Daftar dan login | Ya | - | - |
| Tambah, ubah, hapus artikel | - | - | Ya |

## Struktur Direktori

```
artikel-web/
├── .htaccess        arahkan semua URL ke index.php
├── index.php        front controller dan daftar route
├── config.php       koneksi database
├── database.sql     tabel dan data awal
├── input.css        sumber Tailwind
├── class/           Router, Database, Auth, Article
├── module/          home, auth, artikel
├── template/        header, footer, filter, pagination
├── assets/          style.css hasil build
└── screenshots/
```

## Penjelasan Program

**Routing.** `.htaccess` mengarahkan setiap request (kecuali `assets/`) ke `index.php`. `Router` mencocokkan URL dengan pola, lalu memuat modulnya. Contoh: `/baca/3` memuat `module/home/baca.php` dengan parameter 3.

**OOP.** `Database` membungkus PDO, `Auth` mengurus login, registrasi, dan role, `Article` mengurus CRUD, pencarian, dan pagination (4 artikel per halaman), `Router` mengurus URL.

**Modular.** Logika tiap halaman dipisah di `module/`, sedangkan bagian yang dipakai berulang ada di `template/`.

**Keamanan.** Password di-hash (`password_hash`), query memakai prepared statement, output di-escape, form dilindungi token CSRF, dan halaman admin memeriksa role.

## Cara Menjalankan (XAMPP)

Kebutuhan: PHP 8.1+ dengan ekstensi pdo_mysql dan mbstring (sudah aktif di XAMPP).

1. Salin folder `artikel-web` ke `htdocs`.
2. Jalankan Apache dan MySQL, lalu impor `database.sql` lewat phpMyAdmin.
3. Sesuaikan `config.php` bila perlu.
4. Buka `http://localhost/artikel-web/`.

Untuk mengubah tampilan, build ulang CSS: `npm i tailwindcss @tailwindcss/cli` lalu `npx @tailwindcss/cli -i input.css -o assets/style.css --minify`.

## Akun Demo

| Role | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| User | user | user123 |

## Tautan

- Demo: [isi link hosting]
- Video YouTube: [isi link]
