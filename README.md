# RuangBaca - Portal Baca Artikel

**Nama:** [isi] | **NIM:** [isi] | **Kelas:** [isi] | **Mata Kuliah:** Pemrograman Web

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

## Screenshot

### Beranda

![Beranda](screenshots/01-beranda.png)

### Pencarian dan filter kategori

![Pencarian dan filter kategori](screenshots/02-pencarian.png)

### Pagination halaman 2

![Pagination halaman 2](screenshots/03-pagination.png)

### Membaca artikel

![Membaca artikel](screenshots/04-baca.png)

### Daftar akun

![Daftar akun](screenshots/05-daftar.png)

### Login

![Login](screenshots/06-login.png)

### Beranda setelah login sebagai user

![Beranda setelah login sebagai user](screenshots/07-user.png)

### User ditolak di halaman admin

![User ditolak di halaman admin](screenshots/08-akses-ditolak.png)

### Kelola artikel (Read)

![Kelola artikel (Read)](screenshots/09-admin.png)

### Form tambah (Create)

![Form tambah (Create)](screenshots/10-tambah.png)

### Hasil tambah

![Hasil tambah](screenshots/11-hasil-tambah.png)

### Form ubah (Update)

![Form ubah (Update)](screenshots/12-ubah.png)

### Hasil ubah

![Hasil ubah](screenshots/13-hasil-ubah.png)

### Konfirmasi hapus (Delete)

![Konfirmasi hapus (Delete)](screenshots/14-hapus.png)

### Hasil hapus

![Hasil hapus](screenshots/15-hasil-hapus.png)

### Tampilan mobile

![Tampilan mobile](screenshots/16-mobile.png)
