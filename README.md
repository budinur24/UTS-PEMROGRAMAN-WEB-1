# BLOOMÉ FLORIST
### Website E-Commerce dan REST API

## 1. Deskripsi Project

BLOOMÉ FLORIST merupakan aplikasi berbasis web untuk menampilkan dan mengelola katalog produk toko bunga. Aplikasi menyediakan halaman katalog, detail produk, autentikasi pengguna, serta dashboard untuk melihat informasi produk dan stok.

Project ini terdiri dari dua bagian:
- **Project 1:** Website BLOOMÉ FLORIST.
- **Project 2:** REST API untuk pengelolaan data produk.

## 2. Teknologi yang Digunakan

- PHP Native
- MySQL
- HTML, CSS, JavaScript
- Bootstrap 5.3.3
- XAMPP
- Postman

## 3. Fitur Website

1. Homepage dan katalog produk.
2. Detail produk.
3. Registrasi pengguna.
4. Login dan logout.
5. Dashboard pengguna.
6. Informasi jumlah produk, kategori, dan stok.
7. Tampilan responsive.

## 4. Fitur REST API

REST API digunakan untuk mengakses dan mengelola data produk melalui HTTP request dengan format JSON.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/products/index.php` | Mengambil seluruh produk |
| GET | `/api/products/detail.php?id=1` | Mengambil detail produk |
| POST | `/api/products/create.php` | Menambahkan produk |
| PUT | `/api/products/update.php?id=1` | Memperbarui produk |
| DELETE | `/api/products/delete.php?id=1` | Menghapus produk |

## 5. Database

Nama database: `bloome_florist`

Tabel utama:
- `products`: menyimpan informasi produk, kategori, harga, stok, gambar, dan deskripsi.
- `users`: menyimpan informasi akun pengguna.

## 6. Cara Menjalankan Project

1. Install dan buka XAMPP.
2. Aktifkan Apache dan MySQL.
3. Letakkan folder project di dalam `htdocs`.
4. Buat atau import database `bloome_florist` melalui phpMyAdmin.
5. Sesuaikan konfigurasi database pada `config/database.php`.
6. Buka website melalui:

   `http://localhost/bloome-florist/website/`

7. Pengujian REST API dilakukan melalui Postman menggunakan URL lokal:

   `http://localhost/bloome-florist/api/`

## 7. Hasil Pengujian

Pengujian REST API dilakukan menggunakan Postman.

Operasi yang telah diuji:
- GET All Products.
- GET Product by ID.
- POST Create Product.
- PUT Update Product.
- DELETE Product.

Seluruh operasi CRUD telah berhasil diuji pada lingkungan lokal.

### 7.1 Tampilan Website

#### Halaman Utama
![Halaman Utama](screenshoot/Halaman%20utama.png)

#### Header
![Header](screenshoot/header.png)

#### Halaman Koleksi
![Halaman Koleksi](screenshoot/Halaman%20koleksi.png)

#### Produk
![Produk](screenshoot/Produk.png)

#### Kategori Produk
![Kategori Produk](screenshoot/kategori%20produk.png)

#### Detail Produk
![Detail Produk](screenshoot/detail%20produk.png)

#### Halaman About Us
![Halaman About Us](screenshoot/Halaman%20about%20us.png)

#### Footer
![Footer](screenshoot/Footer.png)

#### Halaman Registrasi
![Halaman Registrasi](screenshoot/Halaman%20registrasi.png)

#### Halaman Login
![Halaman Login](screenshoot/Halaman%20login.png)

#### Dashboard
![Dashboard](screenshoot/Dashboard.png)

#### Profil
![Profil](screenshoot/profil.png)

### 7.2 Pengujian REST API dengan Postman

#### GET All Produk
![GET All Produk](screenshoot/GET%20ALL%20PRODUK.jpeg)

#### GET Produk by ID
![GET Produk by ID](screenshoot/GET%20PRODUK%20by%20ID.jpeg)

#### POST Create Produk
![POST Create Produk](screenshoot/POST%20CREATE%20%20produk.jpeg)

#### PUT Update Produk
![PUT Update Produk](screenshoot/PUT%20UPGRADE%20produk.jpeg)

#### DELETE Produk
![DELETE Produk](screenshoot/DELETE%20produk.jpeg)

## 8. Kesimpulan

Project BLOOMÉ FLORIST berhasil dikembangkan menjadi aplikasi website yang terhubung dengan database MySQL serta memiliki REST API untuk pengelolaan produk.

Project ini menerapkan konsep CRUD (Create, Read, Update, Delete) menggunakan PHP Native dan MySQL.