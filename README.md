
# ☕ TuretCoffe

Aplikasi web toko kopi online berbasis **PHP native + MySQL/MariaDB**. Pelanggan dapat melihat menu, memasukkan produk ke keranjang, dan melakukan pemesanan. Admin dapat mengelola user dan melihat laporan penjualan.

> Video demo: https://youtu.be/nlgBWdOp5Yc?si=eC1_1l3toL9UCYdS

## Daftar Isi
- [Fitur](#fitur)
- [Screenshot](#screenshot)
- [Teknologi](#teknologi)
- [Cara Menjalankan](#cara-menjalankan)
- [Akun Demo](#akun-demo)
- [Struktur Folder](#struktur-folder)
- [Struktur Database](#struktur-database)
- [Troubleshooting](#troubleshooting)

## Fitur

**Pelanggan (level 2)**
- Login dan logout
- Melihat daftar menu produk beserta kategori, harga, dan stok
- Detail produk, tambah ke keranjang, dan checkout
- Pilihan pembayaran: Tunai, Transfer Bank, QRIS
- Riwayat pesanan beserta status pesanan
- Ubah profil dan ganti tema (terang/gelap)

**Admin (level 1)**
- Semua fitur pelanggan
- Manajemen produk (tambah, ubah, hapus)
- Manajemen user (tambah, ubah, hapus)
- Mengubah status pesanan (pending, proses, selesai, batal)
- Halaman **Report**: statistik, grafik pendapatan, produk terlaris, rekap pesanan, cetak PDF, dan export Excel

## Screenshot

### Login
![Login](screenshots/01-login.png)

### Beranda (Pelanggan)
![Beranda](screenshots/02-home-pelanggan.png)

### Menu Produk
![Menu](screenshots/03-menu.png)

### Keranjang & Riwayat Pesanan
![Order](screenshots/04-order.png)

### Manajemen User (Admin)
![User](screenshots/06-user.png)

### Dashboard Laporan (Admin)
![Report](screenshots/07-report.png)

## Teknologi

| Komponen | Keterangan |
|---|---|
| Bahasa | PHP 8.x (mysqli) |
| Database | MySQL / MariaDB (diuji dengan MariaDB 10.4+) |
| Web server | Apache dengan `mod_rewrite` aktif (XAMPP direkomendasikan) |
| Front-end | Bootstrap 5.3, Bootstrap Icons, Chart.js, SheetJS (via CDN) |

> Halaman memuat Bootstrap, Chart.js, dan SheetJS dari CDN (jsDelivr), jadi **butuh koneksi internet** saat membuka aplikasi.

## Cara Menjalankan

### 1. Persiapan
Pasang **XAMPP** (atau Laragon/WAMP) dari https://www.apachefriends.org lalu jalankan modul **Apache** dan **MySQL** di XAMPP Control Panel.

### 2. Letakkan proyek di htdocs
Ekstrak proyek dan pastikan nama foldernya persis **`TuretCoffe`**, lalu letakkan di:

```
C:\xampp\htdocs\TuretCoffe        (Windows)
/opt/lampp/htdocs/TuretCoffe      (Linux)
```

> Nama folder harus `TuretCoffe` karena `.htaccess` dan redirect di kode memakai path `/TuretCoffe/`.

### 3. Impor database
1. Buka http://localhost/phpmyadmin
2. Buat database baru bernama **`db_turetcoffe`** (collation `utf8mb4_general_ci`)
3. Pilih database tersebut, buka tab **Import**, pilih file `db_turetcoffe.sql`, lalu klik **Go**

Atau lewat terminal:

```bash
mysql -u root -e "CREATE DATABASE db_turetcoffe"
mysql -u root db_turetcoffe < db_turetcoffe.sql
```

### 4. Cek konfigurasi database
Buka `proses/connect.php`. Nilai bawaan sesuai XAMPP, ubah bila setting MySQL Anda berbeda:

```php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_turetcoffe";
```

### 5. Pastikan mod_rewrite aktif
Di `httpd.conf` (XAMPP biasanya sudah aktif), pastikan baris ini tidak diawali `#`:

```
LoadModule rewrite_module modules/mod_rewrite.so
```

Dan pada konfigurasi direktori `htdocs`, set `AllowOverride All` agar `.htaccess` terbaca. Restart Apache setelah mengubah.

### 6. Buka aplikasi
Akses di browser:

```
http://localhost/TuretCoffe/
```

Anda akan diarahkan ke halaman login.

## Akun Demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@admin.com` | `admin` |
| Pelanggan | `pelanggan@pelanggan.com` | `pelanggan` |

> Password disimpan dalam hash MD5. Ganti akun dan password bawaan sebelum aplikasi dipakai secara publik.

## Struktur Folder

```
TuretCoffe/
├── index.php              # Router utama (parameter ?x=halaman)
├── main.php               # Layout utama (header, sidebar, konten)
├── config.php             # Session, timezone, helper cek login/admin
├── login.php              # Halaman login
├── home.php               # Beranda
├── menu.php               # Daftar produk
├── detail_produk.php      # Detail produk
├── order.php              # Keranjang & riwayat pesanan
├── checkout_produk.php    # Checkout
├── pesanan_sukses.php     # Konfirmasi pesanan
├── user.php               # Manajemen user (admin)
├── report.php             # Laporan (admin)
├── header.php / sidebar.php
├── .htaccess              # URL rewrite
├── db_turetcoffe.sql      # Dump database
├── proses/                # Logika backend (login, cart, checkout, CRUD, dll.)
├── assets/css/            # style.css, login.css
├── gambar/                # Gambar produk
├── payment/               # Logo metode pembayaran
└── screenshots/           # Screenshot untuk README
```

## Struktur Database

Database: `db_turetcoffe`

| Tabel | Fungsi |
|---|---|
| `tb_user` | Akun pengguna (`level` 1 = Admin, 2 = Pelanggan) |
| `tb_kategori` | Kategori produk |
| `tb_produk` | Data produk, harga, stok, gambar |
| `tb_produk_varian` | Varian berat/ukuran dan harga tambahan |
| `tb_pesanan` | Header pesanan (total, status, alamat, metode bayar) |
| `tb_detail_pesanan` | Item per pesanan |

## Troubleshooting

- **Halaman selain login menampilkan 404 atau error:** `mod_rewrite` belum aktif atau `AllowOverride` belum `All`. Lihat langkah 5.
- **"Koneksi database gagal":** MySQL belum berjalan, atau nama database/user/password di `proses/connect.php` tidak sesuai.
- **Tampilan tidak berstyle atau grafik kosong:** tidak ada koneksi internet, sehingga CDN gagal dimuat.
- **Gambar produk tidak muncul:** pastikan nama file di folder `gambar/` sama dengan kolom `gambar` di tabel `tb_produk`.
- **Redirect ke `/TuretCoffe/login` lalu 404:** folder proyek tidak bernama `TuretCoffe`.

## Pembuat

© 2026 Raihan Valentino Rokhim

# TuretWarteg
membangun website dengan menggunakan bootstrap versi 5

