# MODUL PRAKTIKUM
# BLOOMÉ FLORIST
## Implementasi Website dan REST API Menggunakan PHP Native dan MySQL

---

# BAB I — PENDAHULUAN

## 1.1 Deskripsi Project

BLOOMÉ FLORIST merupakan aplikasi website toko bunga yang dirancang untuk menampilkan katalog produk bunga dan membantu pengelolaan informasi produk.

Aplikasi ini terdiri dari dua bagian utama:

1. Website BLOOMÉ FLORIST sebagai antarmuka pengguna.
2. REST API BLOOMÉ FLORIST sebagai layanan pengelolaan data produk.

## 1.2 Tujuan Praktikum

Setelah menyelesaikan praktikum, mahasiswa diharapkan mampu:

1. Memahami penggunaan PHP Native.
2. Menghubungkan PHP dengan database MySQL.
3. Membuat website dinamis.
4. Mengimplementasikan sistem registrasi dan login.
5. Membuat dashboard pengelolaan informasi produk.
6. Memahami konsep REST API.
7. Mengimplementasikan operasi CRUD.
8. Melakukan pengujian API menggunakan Postman.

## 1.3 Perangkat Lunak

Perangkat yang diperlukan:

- Windows 10 atau Windows 11.
- XAMPP.
- Visual Studio Code.
- Google Chrome.
- Postman.
- phpMyAdmin (tersedia melalui XAMPP).

---

# BAB II — PERSIAPAN LINGKUNGAN KERJA

## 2.1 Instalasi XAMPP

1. Unduh XAMPP dari https://www.apachefriends.org/.
2. Jalankan installer.
3. Ikuti proses instalasi.
4. Buka XAMPP Control Panel.
5. Aktifkan Apache.
6. Aktifkan MySQL.

Pastikan kedua layanan menunjukkan status aktif.

## 2.2 Instalasi Visual Studio Code

1. Unduh dari https://code.visualstudio.com/.
2. Install aplikasi.
3. Buka Visual Studio Code.
4. Pilih File > Open Folder.
5. Buka folder project BLOOMÉ FLORIST.

## 2.3 Instalasi Postman

1. Unduh Postman dari https://www.postman.com/downloads/.
2. Install aplikasi.
3. Buka Postman.
4. Login atau gunakan opsi penggunaan tanpa akun apabila tersedia.

## 2.4 Menempatkan Project

Salin folder `bloome-florist` ke dalam direktori:

`C:\xampp\htdocs\`

Pastikan struktur project tersedia.

---

# BAB III — KONFIGURASI DATABASE

## 3.1 Menjalankan phpMyAdmin

1. Aktifkan Apache dan MySQL di XAMPP.
2. Buka browser.
3. Kunjungi `http://localhost/phpmyadmin/`.
4. Pilih menu Import.
5. Pilih file database SQL yang disertakan bersama project.
6. Klik Import.

Database yang digunakan:

`bloome_florist`

Catatan: File SQL harus disertakan oleh pembuat project. Jangan membuat database kosong jika tersedia file export database yang sudah berisi struktur dan data.

## 3.2 Memeriksa Tabel Database

Pastikan terdapat tabel:

- `products`
- `users`

Tabel products menyimpan data produk, seperti:

- id
- name
- category
- price
- stock
- image
- description

Tabel users menyimpan data akun pengguna, seperti:

- id
- name
- email
- password
- created_at (jika tersedia pada struktur database).

## 3.3 Konfigurasi Koneksi Database

Buka:

`config/database.php`

Pastikan konfigurasi koneksi sesuai dengan database lokal.

Contoh konfigurasi PDO:

```php
<?php

$host = "localhost";
$dbname = "bloome_florist";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Koneksi database gagal.");
}
```

Jika menggunakan konfigurasi berbeda, sesuaikan dengan kondisi XAMPP masing-masing.

---

# BAB IV — MENJALANKAN WEBSITE

## 4.1 Struktur Website

Buka folder `website`.

Halaman utama yang tersedia:

- `index.php`
- `detail.php`
- `register.php`
- `login.php`
- `logout.php`
- `dashboard.php`

Folder tambahan:

- `includes/`
- `assets/css/`
- `assets/js/`

## 4.2 Menjalankan Homepage

Buka browser:

`http://localhost/bloome-florist/website/`

Pastikan halaman utama menampilkan katalog produk.

## 4.3 Menguji Detail Produk

1. Buka halaman homepage.
2. Pilih salah satu produk.
3. Klik tombol detail.
4. Pastikan informasi produk ditampilkan dengan benar.

Informasi yang diperiksa:

- Nama produk.
- Kategori.
- Harga.
- Stok.
- Gambar.
- Deskripsi.

## 4.4 Menguji Registrasi

1. Buka halaman register.
2. Isi nama.
3. Masukkan email.
4. Masukkan password.
5. Konfirmasi registrasi.

Pastikan akun berhasil tersimpan di tabel users.

Password harus disimpan menggunakan password_hash(), bukan dalam bentuk teks biasa.

## 4.5 Menguji Login

1. Buka halaman login.
2. Masukkan email yang telah didaftarkan.
3. Masukkan password.
4. Klik Login.

Pastikan pengguna berhasil diarahkan menuju dashboard.

## 4.6 Menguji Dashboard

Pastikan dashboard menampilkan:

- Statistik produk.
- Jumlah kategori.
- Total stok.
- Informasi stok menipis.
- Daftar produk.
- Informasi profil pengguna.

## 4.7 Menguji Logout

1. Klik tombol Logout.
2. Pastikan pengguna kembali ke halaman website.
3. Coba membuka dashboard secara langsung.
4. Pastikan pengguna yang belum login tidak dapat mengakses dashboard.

## 4.8 Menguji Responsive Design

Gunakan Chrome DevTools:

1. Buka website.
2. Tekan F12.
3. Aktifkan Device Toolbar.
4. Uji tampilan desktop, tablet, dan mobile.

Pastikan navigasi, katalog, formulir, dan dashboard tetap nyaman digunakan.

---

# BAB V — MEMAHAMI REST API

## 5.1 Pengertian REST API

REST API merupakan mekanisme komunikasi antara aplikasi menggunakan HTTP request dan response.

Dalam project BLOOMÉ FLORIST, REST API digunakan untuk mengelola data produk melalui format JSON.

## 5.2 Struktur Folder API

```text
api/
│
├── config/
│   └── response.php
│
├── products/
│   ├── index.php
│   ├── detail.php
│   ├── create.php
│   ├── update.php
│   └── delete.php
│
└── .htaccess
```

## 5.3 Memahami HTTP Method

| Method | Fungsi |
|---|---|
| GET | Mengambil data |
| POST | Menambahkan data |
| PUT | Memperbarui data |
| DELETE | Menghapus data |

---

# BAB VI — IMPLEMENTASI REST API

## 6.1 Konfigurasi API

Buka folder:

`api/config/`

Periksa file `response.php`.

Pastikan konfigurasi response JSON dan fungsi pendukung sesuai dengan source code project.

Periksa juga `.htaccess` jika digunakan.

## 6.2 Endpoint GET All Products

File:

`api/products/index.php`

Fungsi:

Mengambil seluruh produk dari database.

URL:

`http://localhost/bloome-florist/api/products/index.php`

Method:

GET

Hasil yang diharapkan:

- Status 200 OK.
- Success bernilai true.
- Data produk ditampilkan dalam format JSON.

## 6.3 Endpoint GET Product by ID

File:

`api/products/detail.php`

Fungsi:

Mengambil satu produk berdasarkan ID.

URL:

`http://localhost/bloome-florist/api/products/detail.php?id=1`

Method:

GET

Pengujian:

- Gunakan ID yang tersedia.
- Gunakan ID yang tidak tersedia.

Hasil yang diharapkan:

- ID tersedia: 200 OK.
- ID tidak ditemukan: 404 Not Found.

## 6.4 Endpoint POST Create Product

File:

`api/products/create.php`

Fungsi:

Menambahkan produk baru.

URL:

`http://localhost/bloome-florist/api/products/create.php`

Method:

POST

Contoh JSON:

```json
{
    "name": "Premium Rose Bouquet",
    "category": "Bouquet",
    "price": 250000,
    "stock": 15,
    "image": "premium-rose.jpg",
    "description": "Premium bouquet with beautiful fresh roses."
}
```

Hasil yang diharapkan:

- Status 201 Created.
- Success bernilai true.
- Produk tersimpan di database.

## 6.5 Endpoint PUT Update Product

File:

`api/products/update.php`

Fungsi:

Mengubah data produk berdasarkan ID.

URL:

`http://localhost/bloome-florist/api/products/update.php?id=1`

Method:

PUT

Contoh JSON:

```json
{
    "name": "Premium Rose Bouquet",
    "category": "Bouquet",
    "price": 275000,
    "stock": 20,
    "image": "premium-rose.jpg",
    "description": "Updated premium bouquet with fresh roses."
}
```

Hasil yang diharapkan:

- Status 200 OK.
- Success bernilai true.
- Data produk berhasil diperbarui.

## 6.6 Endpoint DELETE Product

File:

`api/products/delete.php`

Fungsi:

Menghapus produk berdasarkan ID.

URL:

`http://localhost/bloome-florist/api/products/delete.php?id=1`

Method:

DELETE

Hasil yang diharapkan:

- Status 200 OK.
- Success bernilai true.
- Produk terhapus dari database.

Peringatan: Gunakan produk percobaan agar tidak menghapus data asli.

---

# BAB VII — PENGUJIAN MENGGUNAKAN POSTMAN

## 7.1 Membuat HTTP Request

1. Buka Postman.
2. Pilih New.
3. Pilih HTTP Request.
4. Pilih HTTP method sesuai kebutuhan.
5. Masukkan URL endpoint.
6. Klik Send.

## 7.2 Pengujian GET

Method: GET

URL:

`http://localhost/bloome-florist/api/products/index.php`

Pastikan daftar produk muncul dalam format JSON.

## 7.3 Pengujian GET by ID

Method: GET

URL:

`http://localhost/bloome-florist/api/products/detail.php?id=1`

Pastikan detail produk ditampilkan.

## 7.4 Pengujian POST

1. Pilih POST.
2. Masukkan URL create.
3. Pilih Body.
4. Pilih raw.
5. Pilih JSON.
6. Masukkan data produk.
7. Klik Send.

Pastikan produk berhasil ditambahkan.

## 7.5 Pengujian PUT

1. Pilih PUT.
2. Masukkan URL update beserta ID.
3. Pilih Body > raw > JSON.
4. Masukkan data yang ingin diperbarui.
5. Klik Send.

Pastikan perubahan tersimpan.

## 7.6 Pengujian DELETE

1. Pilih DELETE.
2. Masukkan URL delete beserta ID.
3. Klik Send.

Pastikan produk berhasil dihapus.

## 7.7 Tabel Pengujian

| No. | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | GET All Products | 200 OK |
| 2 | GET Product by ID | 200 OK |
| 3 | GET ID tidak ditemukan | 404 |
| 4 | POST Create Product | 201 Created |
| 5 | POST data tidak valid | 422 |
| 6 | PUT Update Product | 200 OK |
| 7 | PUT ID tidak ditemukan | 404 |
| 8 | DELETE Product | 200 OK |
| 9 | DELETE ID tidak ditemukan | 404 |

---

# BAB VIII — PENYELESAIAN DAN DOKUMENTASI

## 8.1 Pemeriksaan Akhir

Pastikan:

1. Website dapat dibuka.
2. Database terhubung.
3. Register dan login berfungsi.
4. Dashboard dapat diakses setelah login.
5. GET All Products berhasil.
6. GET Product by ID berhasil.
7. POST berhasil.
8. PUT berhasil.
9. DELETE berhasil.

## 8.2 Bukti Dokumentasi

Siapkan screenshot:

- Homepage.
- Detail produk.
- Register.
- Login.
- Dashboard.
- Pengujian GET.
- Pengujian GET by ID.
- Pengujian POST.
- Pengujian PUT.
- Pengujian DELETE.

## 8.3 Kesimpulan

BLOOMÉ FLORIST merupakan project aplikasi website yang dibangun menggunakan PHP Native dan MySQL, serta dilengkapi REST API untuk pengelolaan data produk.

Melalui project ini, mahasiswa mempelajari implementasi website dinamis, koneksi database, autentikasi, operasi CRUD, dan pengujian REST API menggunakan Postman.

---

# SELESAI

Seluruh tahap praktikum telah disusun mulai dari persiapan perangkat, konfigurasi database, menjalankan website, implementasi REST API, hingga pengujian menggunakan Postman.