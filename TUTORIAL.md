# TUTORIAL LENGKAP PEMBUATAN PROJECT
# BLOOMÉ FLORIST
### Website dan REST API Menggunakan PHP Native & MySQL

---

# BAGIAN 1 — PERSIAPAN

## Tahap 1. Instalasi Perangkat Lunak

Sebelum memulai, siapkan perangkat berikut:

1. XAMPP — https://www.apachefriends.org/
2. Visual Studio Code — https://code.visualstudio.com/
3. Google Chrome — https://www.google.com/chrome/
4. Postman — https://www.postman.com/downloads/

### Langkah pengerjaan

1. Download dan install XAMPP.
2. Buka XAMPP Control Panel.
3. Jalankan Apache.
4. Jalankan MySQL.
5. Download dan install Visual Studio Code.
6. Download dan install Postman.
7. Buka browser Google Chrome.

### Target keberhasilan

Apache dan MySQL berhasil dijalankan tanpa error.

---

# BAGIAN 2 — MEMBUAT PROJECT

## Tahap 2. Membuat Folder Project

1. Buka File Explorer.
2. Masuk ke direktori `C:\xampp\htdocs`.
3. Buat folder baru dengan nama:

`bloome-florist`

4. Buka Visual Studio Code.
5. Pilih File → Open Folder.
6. Pilih folder `bloome-florist`.

## Tahap 3. Membuat Struktur Folder

Buat struktur berikut:

```text
bloome-florist/
│
├── config/
│   └── database.php
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
│
├── website/
│   ├── includes/
│   │   ├── navbar.php
│   │   ├── footer.php
│   │   └── sidebar.php
│   │
│   ├── index.php
│   ├── detail.php
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   └── dashboard.php
│
└── api/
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

Pastikan seluruh folder dan file berhasil dibuat.

---

# BAGIAN 3 — MEMBUAT DATABASE

## Tahap 4. Membuat Database MySQL

1. Buka XAMPP Control Panel.
2. Pastikan Apache dan MySQL aktif.
3. Buka browser.
4. Masukkan alamat:

`http://localhost/phpmyadmin/`

5. Pilih menu New.
6. Masukkan nama database:

`bloome_florist`

7. Klik Create.

## Tahap 5. Membuat Tabel Database

Buat dua tabel utama:

### A. Tabel products

Tabel ini digunakan untuk menyimpan data produk bunga.

Kolom yang diperlukan:

| Kolom | Tipe Data |
|---|---|
| id | INT, Primary Key, Auto Increment |
| name | VARCHAR(255) |
| category | VARCHAR(100) |
| price | DECIMAL(12,2) |
| stock | INT |
| image | VARCHAR(255) |
| description | TEXT |

### B. Tabel users

Tabel ini digunakan untuk menyimpan data akun pengguna.

| Kolom | Tipe Data |
|---|---|
| id | INT, Primary Key, Auto Increment |
| name | VARCHAR(255) |
| email | VARCHAR(255), Unique |
| password | VARCHAR(255) |
| created_at | TIMESTAMP |

Sesuaikan nama dan tipe kolom dengan file SQL atau struktur database yang disertakan bersama project.

### Target keberhasilan

Database `bloome_florist` memiliki tabel products dan users.

---

# BAGIAN 4 — KONFIGURASI PHP DAN DATABASE

## Tahap 6. Membuat Koneksi Database

Buka file:

`config/database.php`

Masukkan konfigurasi koneksi PDO sesuai pengaturan MySQL lokal.

Contoh:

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

Jika menggunakan password MySQL, sesuaikan variabel `$password`.

### Target keberhasilan

File koneksi database dapat digunakan oleh halaman website tanpa error koneksi.

---

# BAGIAN 5 — PEMBUATAN WEBSITE

## Tahap 7. Membuat Tampilan Homepage

File:

`website/index.php`

Tujuan:

Membuat halaman utama yang menampilkan katalog produk bunga.

Langkah pengerjaan:

1. Buka folder website.
2. Buka file index.php.
3. Masukkan source code homepage dari project.
4. Pastikan koneksi database sudah dipanggil.
5. Pastikan data produk diambil dari tabel products.
6. Pastikan navbar dan footer dipanggil melalui folder includes.
7. Simpan file.

Uji melalui browser:

`http://localhost/bloome-florist/website/`

### Target keberhasilan

Homepage menampilkan katalog produk dari database.

## Tahap 8. Membuat Halaman Detail Produk

File:

`website/detail.php`

Langkah pengerjaan:

1. Buat halaman detail produk.
2. Ambil ID produk dari parameter URL.
3. Gunakan query database untuk mencari produk berdasarkan ID.
4. Tampilkan nama, kategori, harga, gambar, stok, dan deskripsi.
5. Tampilkan pesan jika produk tidak ditemukan.
6. Pastikan navbar dan footer tetap digunakan.

Contoh URL:

`http://localhost/bloome-florist/website/detail.php?id=1`

### Target keberhasilan

Ketika produk dipilih, halaman menampilkan informasi produk yang sesuai.

## Tahap 9. Membuat Halaman Registrasi

File:

`website/register.php`

Langkah pengerjaan:

1. Buat form registrasi.
2. Tambahkan input nama.
3. Tambahkan input email.
4. Tambahkan input password.
5. Validasi seluruh input di PHP.
6. Periksa apakah email sudah terdaftar.
7. Gunakan password_hash() untuk menyimpan password.
8. Simpan data pengguna ke tabel users.
9. Arahkan pengguna ke halaman login setelah registrasi berhasil.

### Target keberhasilan

Pengguna berhasil mendaftarkan akun dan data tersimpan di database.

## Tahap 10. Membuat Halaman Login

File:

`website/login.php`

Langkah pengerjaan:

1. Buat form login.
2. Tambahkan input email dan password.
3. Cari akun berdasarkan email.
4. Verifikasi password menggunakan password_verify().
5. Jika benar, buat session pengguna.
6. Simpan informasi user ke session.
7. Arahkan pengguna menuju dashboard.

### Target keberhasilan

Pengguna dapat login menggunakan akun yang sudah didaftarkan.

## Tahap 11. Membuat Fitur Logout

File:

`website/logout.php`

Langkah pengerjaan:

1. Mulai session.
2. Kosongkan data session.
3. Hapus cookie session jika diperlukan.
4. Hancurkan session.
5. Arahkan pengguna kembali ke homepage.

### Target keberhasilan

Pengguna berhasil logout dan tidak dapat mengakses dashboard tanpa login.

## Tahap 12. Membuat Dashboard

File:

`website/dashboard.php`

Langkah pengerjaan:

1. Mulai session.
2. Periksa apakah pengguna sudah login.
3. Jika belum, arahkan ke login.
4. Hubungkan database.
5. Ambil jumlah seluruh produk.
6. Ambil jumlah kategori.
7. Hitung total stok.
8. Hitung produk dengan stok menipis.
9. Ambil daftar produk.
10. Ambil informasi profil pengguna.
11. Tampilkan seluruh informasi pada dashboard.
12. Hubungkan sidebar dan footer.

### Target keberhasilan

Dashboard menampilkan informasi statistik, produk, kategori, stok, dan profil pengguna.

## Tahap 13. Membuat Navbar dan Footer

File:

- `website/includes/navbar.php`
- `website/includes/footer.php`

Langkah pengerjaan:

1. Buat navbar website.
2. Tambahkan logo atau nama BLOOMÉ FLORIST.
3. Tambahkan menu navigasi.
4. Atur tampilan berdasarkan status login.
5. Buat footer website.
6. Hubungkan navbar dan footer ke halaman yang membutuhkan.

### Target keberhasilan

Navigasi dan footer tampil konsisten pada halaman website.

## Tahap 14. Finalisasi Tampilan Website

File:

- `assets/css/style.css`
- `assets/js/script.js`

Langkah pengerjaan:

1. Atur warna dan tipografi.
2. Atur layout homepage.
3. Atur kartu produk.
4. Atur halaman detail.
5. Atur halaman login dan registrasi.
6. Atur tampilan dashboard.
7. Tambahkan responsive design.
8. Uji tampilan desktop, tablet, dan mobile.

### Target keberhasilan

Seluruh halaman dapat ditampilkan dengan baik pada berbagai ukuran layar.

---

# BAGIAN 6 — MEMBUAT REST API

## Tahap 15. Membuat Struktur API

Pastikan folder api sudah memiliki struktur:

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

API menggunakan database yang sama dengan website, yaitu `bloome_florist`.

## Tahap 16. Membuat Konfigurasi API

Buka:

`api/config/response.php`

Masukkan kode konfigurasi response JSON sesuai source code project.

Pastikan konfigurasi mendukung pengiriman response JSON dengan header Content-Type yang benar.

Periksa juga file `.htaccess` jika digunakan.

### Target keberhasilan

File konfigurasi API dapat digunakan tanpa error PHP.

---

# BAGIAN 7 — MEMBUAT ENDPOINT CRUD

## Tahap 17. GET All Products

File:

`api/products/index.php`

Fungsi:

Mengambil seluruh data produk dari database.

URL:

`http://localhost/bloome-florist/api/products/index.php`

Method:

GET

Langkah:

1. Buka index.php.
2. Masukkan kode endpoint GET.
3. Hubungkan file database.
4. Jalankan query SELECT.
5. Ambil seluruh hasil query.
6. Kembalikan hasil dalam format JSON.
7. Simpan file.

### Target keberhasilan

Seluruh produk muncul dalam response JSON dengan status 200 OK.

## Tahap 18. GET Product by ID

File:

`api/products/detail.php`

Fungsi:

Mengambil satu produk berdasarkan ID.

URL:

`http://localhost/bloome-florist/api/products/detail.php?id=1`

Method:

GET

Langkah:

1. Ambil parameter ID.
2. Validasi ID.
3. Jalankan query SELECT berdasarkan ID.
4. Jika ditemukan, tampilkan detail produk.
5. Jika tidak ditemukan, tampilkan pesan 404.
6. Kembalikan response JSON.

### Target keberhasilan

Detail produk muncul berdasarkan ID yang dimasukkan.

## Tahap 19. POST Create Product

File:

`api/products/create.php`

Fungsi:

Menambahkan produk baru.

URL:

`http://localhost/bloome-florist/api/products/create.php`

Method:

POST

Langkah:

1. Ambil data JSON dari request.
2. Decode data JSON.
3. Validasi nama, kategori, harga, dan stok.
4. Jalankan query INSERT.
5. Simpan produk ke database.
6. Kembalikan response JSON.
7. Gunakan status 201 Created ketika berhasil.

### Target keberhasilan

Produk baru tersimpan di database.

## Tahap 20. PUT Update Product

File:

`api/products/update.php`

Fungsi:

Mengubah data produk berdasarkan ID.

URL:

`http://localhost/bloome-florist/api/products/update.php?id=1`

Method:

PUT

Langkah:

1. Ambil ID dari URL.
2. Validasi ID.
3. Periksa apakah produk tersedia.
4. Ambil data JSON.
5. Validasi data yang diterima.
6. Jalankan query UPDATE.
7. Kembalikan response JSON.

### Target keberhasilan

Data produk berhasil diperbarui.

## Tahap 21. DELETE Product

File:

`api/products/delete.php`

Fungsi:

Menghapus produk berdasarkan ID.

URL:

`http://localhost/bloome-florist/api/products/delete.php?id=1`

Method:

DELETE

Langkah:

1. Ambil ID dari URL.
2. Validasi ID.
3. Periksa keberadaan produk.
4. Jalankan query DELETE.
5. Kembalikan response JSON.
6. Tampilkan status 404 jika produk tidak ditemukan.

### Target keberhasilan

Produk berhasil dihapus dari database.

---

# BAGIAN 8 — PENGUJIAN POSTMAN

## Tahap 22. Persiapan Postman

1. Buka Postman.
2. Klik New.
3. Pilih HTTP Request.
4. Pilih method yang diperlukan.
5. Masukkan URL API.
6. Klik Send.
7. Periksa status dan response.

## Tahap 23. Pengujian GET All Products

Method: GET

URL:

`http://localhost/bloome-florist/api/products/index.php`

Klik Send.

Hasil yang diharapkan:

- Status 200 OK.
- Success bernilai true.
- Data produk muncul.

## Tahap 24. Pengujian GET Product by ID

Method: GET

URL:

`http://localhost/bloome-florist/api/products/detail.php?id=1`

Klik Send.

Hasil yang diharapkan:

- Status 200 OK jika produk tersedia.
- Status 404 jika produk tidak ditemukan.

## Tahap 25. Pengujian POST Create Product

Method: POST

URL:

`http://localhost/bloome-florist/api/products/create.php`

Langkah:

1. Pilih tab Body.
2. Pilih raw.
3. Pilih JSON.
4. Masukkan data berikut:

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

5. Klik Send.

Hasil yang diharapkan:

- Status 201 Created.
- Produk berhasil ditambahkan.

## Tahap 26. Pengujian PUT Update Product

Method: PUT

URL:

`http://localhost/bloome-florist/api/products/update.php?id=ID_PRODUK`

Ganti ID_PRODUK dengan ID hasil POST.

Pilih Body → raw → JSON.

Masukkan:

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

Klik Send.

Hasil yang diharapkan:

- Status 200 OK.
- Harga berubah menjadi 275000.
- Stok berubah menjadi 20.

## Tahap 27. Pengujian DELETE Product

Method: DELETE

URL:

`http://localhost/bloome-florist/api/products/delete.php?id=ID_PRODUK`

Ganti ID_PRODUK dengan ID produk percobaan.

Klik Send.

Hasil yang diharapkan:

- Status 200 OK.
- Produk berhasil dihapus.
- Produk tidak muncul lagi pada GET All Products.

PENTING: Jangan menghapus produk asli yang masih diperlukan.

---

# BAGIAN 9 — PENGUJIAN AKHIR

## Tahap 28. Checklist Website

- [ ] Homepage dapat dibuka.
- [ ] Produk tampil dari database.
- [ ] Detail produk dapat dibuka.
- [ ] Registrasi berhasil.
- [ ] Login berhasil.
- [ ] Dashboard dapat dibuka setelah login.
- [ ] Logout berhasil.
- [ ] Dashboard tidak dapat diakses tanpa login.
- [ ] Tampilan responsive.

## Tahap 29. Checklist REST API

- [ ] GET All Products berhasil.
- [ ] GET Product by ID berhasil.
- [ ] POST Create Product berhasil.
- [ ] PUT Update Product berhasil.
- [ ] DELETE Product berhasil.
- [ ] Pengujian ID tidak ditemukan berhasil.
- [ ] Pengujian data tidak valid berhasil.

## Tahap 30. Dokumentasi Hasil

Ambil screenshot:

1. Homepage.
2. Detail produk.
3. Register.
4. Login.
5. Dashboard.
6. GET All Products di Postman.
7. GET Product by ID di Postman.
8. POST Create Product di Postman.
9. PUT Update Product di Postman.
10. DELETE Product di Postman.

Simpan seluruh screenshot ke folder dokumentasi.

---

# BAGIAN 10 — PENYELESAIAN PROJECT

## Tahap 31. Backup Project

1. Buka folder `bloome-florist`.
2. Pastikan seluruh source code tersedia.
3. Buka phpMyAdmin.
4. Pilih database `bloome_florist`.
5. Klik Export.
6. Pilih format SQL.
7. Klik Export.
8. Simpan file database SQL.

## Tahap 32. Persiapan Pengumpulan

Siapkan:

- Folder source code.
- File database SQL.
- Screenshot hasil website.
- Screenshot hasil pengujian Postman.
- Dokumentasi project.

## HASIL AKHIR

Project BLOOMÉ FLORIST berhasil dibuat dengan dua bagian utama:

1. Website menggunakan PHP Native dan MySQL.
2. REST API dengan operasi CRUD menggunakan HTTP method GET, POST, PUT, dan DELETE.

Dengan menyelesaikan seluruh tahap di atas, mahasiswa telah mempraktikkan pembuatan website dinamis, pengelolaan database, autentikasi pengguna, pembuatan REST API, dan pengujian API menggunakan Postman.

**SELESAI — BLOOMÉ FLORIST**