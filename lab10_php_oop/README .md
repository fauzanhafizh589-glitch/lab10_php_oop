# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

| | |
|---|---|
| **Nama** | Fauzan Dwi Nur Hafizh |
| **NIM** | 312510180 |
| **Mata kuliah** | Pemrograman Web |
| **Praktikum** | 10 — PHP OOP dan Framework Modular |

## Daftar isi
1. [Deskripsi project](#1-deskripsi-project)
2. [Kebutuhan perangkat](#2-kebutuhan-perangkat)
3. [Instalasi dan konfigurasi](#3-instalasi-dan-konfigurasi)
4. [Struktur folder](#4-struktur-folder)
5. [Daftar route](#5-daftar-route)
6. [Pengerjaan soal praktikum](#6-pengerjaan-soal-praktikum)
7. [Langkah pengujian](#7-langkah-pengujian)
8. [Jawaban pertanyaan pemahaman](#8-jawaban-pertanyaan-pemahaman)
9. [Dokumentasi screenshot](#9-dokumentasi-screenshot)
10. [Kendala dan solusi](#10-kendala-dan-solusi)

---

## 1. Deskripsi project

Aplikasi CRUD Artikel berbasis PHP OOP dengan struktur modular. Komponen utamanya:

- **Class library** `Form` (pembuat form dinamis) dan `Database` (akses MySQL dengan prepared statement).
- **Front controller** `index.php` dengan **routing whitelist** dan halaman 404.
- **Template** header, sidebar, dan footer yang dipakai bersama.
- **URL rewrite** lewat `.htaccess` sehingga URL tidak perlu menulis `index.php`.

## 2. Kebutuhan perangkat

- PHP 8 atau lebih baru
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP atau Laragon)
- MySQL atau MariaDB
- Browser dan Visual Studio Code

## 3. Instalasi dan konfigurasi

1. Letakkan project di docroot dengan nama folder `lab10_php_oop`:
   - `C:\xampp\htdocs\lab10_php_oop` (XAMPP), atau
   - `C:\laragon\www\lab10_php_oop` (Laragon).

   Jika memakai Git: `git clone https://github.com/USERNAME/Lab10Web.git lab10_php_oop`
2. Start **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor `database.sql`.
   Ini membuat database `latihan_oop` dengan tabel `users` dan `artikel`.
4. Cek `config.php` dan sesuaikan jika perlu:
   ```php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan_oop"
   ];
   ```
5. Cek `RewriteBase` di `.htaccess`. Nilainya harus sama dengan nama folder (`/lab10_php_oop/`).
6. Buka `http://localhost/lab10_php_oop/`.

## 4. Struktur folder

```
lab10_php_oop/
├── .htaccess                 aturan URL rewrite
├── config.php                konfigurasi database
├── database.sql              skema database
├── index.php                 front controller dan router
├── class/
│   ├── Database.php          class library Database
│   ├── Form.php              class library Form
│   └── helpers.php           fungsi bantu (escape, redirect, flash, CSRF)
├── module/
│   └── artikel/
│       ├── _form.php         form dan validasi bersama (bukan route)
│       ├── index.php         daftar artikel
│       ├── tambah.php        tambah artikel
│       ├── ubah.php          ubah artikel
│       └── hapus.php         hapus artikel (POST)
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── mobil.php                 class Mobil
├── latihan1_mahasiswa.php    Latihan 1
├── latihan_produk.php        Pengayaan A
├── form_input.php            Latihan 2
├── test_koneksi.php          Latihan 3
└── simpan_user.php           integrasi Form + Database
```

## 5. Daftar route

| URL | File | Keterangan |
|---|---|---|
| `/lab10_php_oop/` | module/artikel/index.php | Route bawaan |
| `/lab10_php_oop/artikel/index` | module/artikel/index.php | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | module/artikel/tambah.php | Form tambah |
| `/lab10_php_oop/artikel/ubah?id=N` | module/artikel/ubah.php | Form ubah |
| `/lab10_php_oop/artikel/hapus` | module/artikel/hapus.php | Hapus, hanya POST dengan token CSRF |
| route lain | — | Halaman **404** |

---

## 6. Pengerjaan soal praktikum

### 6.1 Praktik class Mobil (modul 2.2)

**File:** `mobil.php`. **URL:** `/lab10_php_oop/mobil.php`

Class `Mobil` memiliki property `private` `warna`, `merk`, `harga`, constructor dengan nilai default, `gantiWarna()`, dan `tampilkanInfo()`. Dibuat dua object:

- `$mobilA = new Mobil()` memakai nilai default (Biru, BMW, 10.000.000).
- `$mobilB = new Mobil("Hijau", "Toyota", 250000000)`.

`$mobilA->gantiWarna("Merah")` hanya mengubah `$mobilA`. `$mobilB` tetap hijau.

### 6.2 Latihan 1: Class dan Object

**File:** `latihan1_mahasiswa.php`

| No | Soal | Pengerjaan |
|---|---|---|
| 1 | Class `Mahasiswa` dengan property nim, nama, programStudi | Tiga property `private` |
| 2 | Constructor untuk mengisi ketiga property | `__construct($nim, $nama, $programStudi)` |
| 3 | Method `tampilkanData()` dan `ubahProgramStudi()` | Keduanya ada di class |
| 4 | Tiga object berbeda dan bukti independen | `$m1`, `$m2`, `$m3` dibuat. Hanya `$m2->ubahProgramStudi("Teknik Elektro")` yang dipanggil. Data `$m1` dan `$m3` tidak berubah |

### 6.3 Latihan 2: Pengembangan Form

**Class:** `class/Form.php`. **Contoh pemakaian:** `form_input.php`

| No | Soal | Pengerjaan |
|---|---|---|
| 1 | Field tanggal lahir (input date) | `addField("tgl_lahir", "Tanggal Lahir", "date")` |
| 2 | Atribut `required` | Parameter ke-5 `addField`: `["required" => true]`. Dipakai pada field nama |
| 3 | Nilai default select atau textarea | `["value" => "..."]`. Contoh: textarea alamat dan radio jenis kelamin |
| 4 | Halaman penerima POST dengan escaping | `form_input.php` menampilkan data POST memakai `htmlspecialchars`. Password sengaja tidak ditampilkan |
| 5 | Uji semua jenis input, termasuk checkbox multi nilai | Checkbox memakai `name="hobi[]"`, hasilnya digabung dengan `implode(", ", ...)` |

Tipe field yang didukung: `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, `date`, `email`, `hidden`.

### 6.4 Latihan 3: Class Database

**Class:** `class/Database.php`. **Uji:** `test_koneksi.php`, `simpan_user.php`

| No | Soal | Pengerjaan |
|---|---|---|
| 1 | Buat database `latihan_oop` dan tabel `users` | `database.sql` |
| 2 | Instansiasi `Database` dan uji koneksi | `test_koneksi.php` menampilkan "Koneksi database berhasil." |
| 3 | Method membaca seluruh data user | `getAllUsers()` |
| 4 | Method insert dan delete dengan prepared statement | `insertUser()` dan `deleteUser()` memakai `prepare()`, `bind_param()`, `execute()` |
| 5 | Uji operasi dan tampilkan pesan berhasil atau gagal | `simpan_user.php` menampilkan "Data berhasil disimpan." atau pesan gagal |
| 6 | Jelaskan mengapa input tidak boleh digabung ke string SQL | Lihat jawaban di bawah |

**Jawaban nomor 6.** Jika input digabung langsung ke string SQL, penyerang dapat menyisipkan perintah SQL (SQL injection). Contoh: nilai `' OR '1'='1` mengubah arti query `WHERE`. Pada prepared statement, perintah SQL dan data dikirim terpisah, sehingga input selalu diperlakukan sebagai data, bukan sebagai bagian dari perintah.

### 6.5 Integrasi Form dan Database (modul bagian 6)

**File:** `simpan_user.php`

`Form` membuat elemen input, `Database` menyimpan data, dan pemrosesan POST dilakukan di halaman aplikasi. Validasi: nama wajib diisi dan email harus valid (`FILTER_VALIDATE_EMAIL`).

### 6.6 Tugas Integrasi Utama (modul bagian 10)

| No | Soal | Pengerjaan |
|---|---|---|
| 1 | Salin project CRUD ke `lab10_php_oop` | Project CRUD artikel dibuat di folder `lab10_php_oop` |
| 2 | Buat direktori `class`, `module`, `template` | Ketiganya ada |
| 3 | `Form.php` dan `Database.php` di `class/` | Ada di `class/` |
| 4 | Konfigurasi koneksi di `config.php` | Ada di `config.php`, dibaca oleh `Database` |
| 5 | Form tambah dan ubah memakai class `Form` | `module/artikel/_form.php` membangun form lewat `Form`, dipakai oleh `tambah.php` dan `ubah.php` |
| 6 | Koneksi dan operasi data memakai class `Database` | `getAllArtikel`, `getArtikel`, `insertArtikel`, `updateArtikel`, `deleteArtikel` |
| 7 | Halaman CRUD dikelompokkan ke module | `module/artikel/` |
| 8 | Template header, sidebar, footer | `template/header.php`, `sidebar.php`, `footer.php` |
| 9 | `index.php` sebagai front controller dengan routing whitelist | Array `$routes` di `index.php`. Route tidak terdaftar menghasilkan 404 |
| 10 | `.htaccess` agar URL tanpa `index.php` | `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` |
| 11 | Uji CRUD, navigasi, dan halaman tidak ditemukan | Lihat [bagian 7](#7-langkah-pengujian) |

Tambahan di luar modul: token CSRF pada form dan penghapusan, penghapusan hanya lewat POST, redirect dengan pesan flash setelah simpan, ubah, dan hapus, serta `BASE_URL` otomatis.

### 6.7 Latihan Pengayaan

| Bagian | Soal | Status | Pengerjaan |
|---|---|---|---|
| **A** | Class `Produk` (kode, nama, harga, stok), constructor, `ubahHarga()`, `tambahStok()`, `tampilkanInfo()`, visibility | Selesai | `latihan_produk.php`. Property `private`, perubahan hanya lewat method yang memvalidasi nilai |
| **B** | Form artikel (judul, kategori, status, tag, isi), validasi server-side, pesan error tanpa menghilangkan input | Sebagian | Form artikel memiliki judul, kategori, status, dan isi. **Field tag belum ada**. Validasi server-side dan pengembalian isian saat gagal sudah berjalan |
| **C** | Method baca artikel, insert, update, delete dengan prepared statement, uji tanda kutip | Selesai | Semua method ada di `Database.php`. Uji dengan judul `Tes 'kutip' "ganda"` |
| **D** | Modul kategori (index, tambah, ubah), menu sidebar, route whitelist | **Belum dikerjakan** | Pada project ini baru modul artikel yang dibuat. Pola yang sama dapat dipakai untuk modul kategori (lihat bagian 6.8) |

### 6.8 Cara menambah modul baru (misalnya kategori)

1. Buat tabel di `database.sql` dan method di `Database.php`.
2. Buat folder `module/kategori/` berisi `index.php`, `tambah.php`, `ubah.php`, `hapus.php`.
3. Daftarkan route di `$routes` pada `index.php`, misalnya `"kategori/index" => __DIR__ . "/module/kategori/index.php"`.
4. Tambahkan link di `template/sidebar.php`.

---

## 7. Langkah pengujian

| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `/lab10_php_oop/` | Daftar artikel tampil; jika kosong muncul "Belum ada data." |
| 2 | Klik Tambah Artikel, isi form, Simpan | Pesan hijau "Artikel berhasil ditambahkan." dan data di tabel |
| 3 | Isi judul dengan satu spasi, Simpan | Pesan error merah; isian lain tidak hilang |
| 4 | Klik Ubah, ganti data, Simpan | Form terisi data lama; pesan "Artikel berhasil diperbarui." |
| 5 | Klik Hapus lalu OK | Pesan "Artikel berhasil dihapus." |
| 6 | Judul berisi `'`, `"`, dan `<b>` | Tersimpan dan tampil sebagai teks biasa |
| 7 | Buka `/lab10_php_oop/admin/rahasia` | **404 - Modul atau halaman tidak ditemukan** |
| 8 | Buka `/lab10_php_oop/artikel/ubah?id=9999` | "Artikel tidak ditemukan." |
| 9 | Buka `/lab10_php_oop/test_koneksi.php` | "Koneksi database berhasil." |

---

## 8. Jawaban pertanyaan pemahaman

1. **Class dan object.** Class adalah cetak biru; object adalah hasil nyata darinya. `Mobil` adalah class, `$mobilA = new Mobil()` adalah object.
2. **Constructor.** Mengisi nilai awal object. `__construct()` dijalankan otomatis saat object dibuat dengan `new`.
3. **public, private, protected.** `public` dapat diakses dari luar dan dalam class; `private` hanya dari class yang mendeklarasikannya; `protected` dari class itu dan turunannya.
4. **`$this`.** Merujuk pada object yang sedang menjalankan method, sehingga method dapat mengakses property miliknya.
5. **Class library tidak langsung menghasilkan halaman.** File class hanya berisi deklarasi. Tidak ada kode yang berjalan sampai file dimuat dan object dibuat, sehingga class dapat dipakai ulang.
6. **Alur class Form.** `require_once` file, `new Form(action, label tombol)`, `addField()` untuk tiap field, lalu `displayForm()`.
7. **Tanggung jawab class Database.** Mengelola koneksi dan operasi data (baca, tambah, ubah, hapus) agar halaman aplikasi tidak menulis SQL sendiri.
8. **Konfigurasi dipisah dari Database.** Kredensial mudah diganti tanpa mengubah class, dan `config.php` bisa dikecualikan dari repository publik.
9. **Module dan template.** Module berisi halaman fitur per modul; template berisi layout yang dipakai bersama.
10. **Front controller.** Satu pintu masuk yang memuat class, membaca URL, memilih route, dan merakit template dengan modul.
11. **`.htaccess` meneruskan URL.** Jika request bukan file atau folder nyata, `RewriteRule` meneruskannya ke `index.php/<path>`.
12. **Whitelist route.** Agar hanya route terdaftar yang dapat dijalankan. Tanpanya, path file yang dibentuk dari input URL bisa membuka file yang tidak direncanakan.
13. **SQL injection dan prepared statement.** Input yang digabung ke string SQL bisa mengubah perintah. Prepared statement memisahkan perintah dari data, sehingga input diperlakukan sebagai data.
14. **Alur request.** Browser mengirim request, Apache menerapkan rewrite, `index.php` memilih route, header ditampilkan, modul berjalan memakai `Form` dan `Database`, footer ditampilkan, lalu HTML dikirim ke browser.

---

## 9. Dokumentasi screenshot

Simpan screenshot di folder `screenshots/` lalu tampilkan di sini dengan `![Keterangan](screenshots/nama-file.png)`.

| No | Screenshot |
|---|---|
| 1 | Kode class Mobil dan outputnya |
| 2 | Latihan 1 (object Mahasiswa independen) |
| 3 | Kode class Form |
| 4 | Penggunaan Form (`form_input.php`) |
| 5 | Koneksi database (`test_koneksi.php`) dan database di phpMyAdmin |
| 6 | Struktur direktori |
| 7 | Template (header, sidebar, footer) |
| 8 | Routing (`index.php`) dan `.htaccess` |
| 9 | Hasil pengujian CRUD (tambah, ubah, hapus, validasi, 404) |

## 10. Kendala dan solusi

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | Setelah aplikasi dibuka, tabel daftar artikel hanya menampilkan "Belum ada data." dan dikira ada kesalahan | Tabel `artikel` di database memang belum berisi data. Header, sidebar, dan footer sudah tampil, dan tidak ada pesan gagal koneksi, jadi aplikasi sebenarnya berjalan normal | Menambahkan data lewat menu **Tambah Artikel**. Setelah disimpan, artikel muncul di tabel dengan pesan "Artikel berhasil ditambahkan." |
| 2 | Bingung cara membuat database dan tabel sebelum aplikasi dijalankan | Aplikasi membaca data dari MySQL, sehingga database `latihan_oop` dan tabelnya harus ada lebih dulu | Mengimpor `database.sql` lewat phpMyAdmin (tab **Import**), lalu memeriksa bahwa tabel `users` dan `artikel` muncul di panel kiri. Sebelumnya Apache dan MySQL dipastikan sudah Start di XAMPP |
| 3 | Bingung apakah isi artikel harus berupa file yang diunggah | Modul tidak menyediakan fitur upload. Isi artikel diketik lewat form | Mengisi Judul, Kategori, Status, dan Isi langsung di form **Tambah Artikel**, lalu menyimpannya |
| 4 | Contoh `Database` pada modul menggabungkan input langsung ke string SQL | Pola tersebut berisiko SQL injection | Semua operasi yang menerima input memakai prepared statement (`prepare()`, `bind_param()`, `execute()`). Method `query()` hanya dipakai untuk SQL tanpa input pengguna |
| 5 | Router yang membentuk path file dari URL dapat membuka file yang tidak direncanakan | Path file dibentuk langsung dari input URL | Memakai array whitelist `$routes`. Route yang tidak terdaftar menghasilkan 404 |

### Kendala umum lain (hapus yang tidak dialami)

Baris di bawah ini hanya contoh. Pindahkan ke tabel di atas **hanya jika kamu benar-benar mengalaminya**, dan hapus sisanya.

| Kendala | Penyebab | Solusi |
|---|---|---|
| Apache gagal Start | Port 80 dipakai aplikasi lain | Matikan aplikasi yang bentrok atau ganti port Apache |
| Koneksi database gagal | MySQL belum Start atau `config.php` salah | Start MySQL dan cek username, password, serta nama database |
| URL `/artikel/tambah` menghasilkan 404 bawaan Apache | `.htaccess` tidak terbaca | Aktifkan `mod_rewrite`, set `AllowOverride All`, cek `RewriteBase`, lalu restart Apache |
| Class not found | File class belum dimuat atau path salah | Gunakan `require_once` dan `__DIR__` |
| Kode PHP tampil mentah di browser | File dibuka lewat `file://` | Buka lewat `http://localhost/...` |
