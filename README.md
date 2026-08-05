# 🥖 Smart Bakery
## Kelompok Gaje

### Anggota Kelompok
1. Arianto Muhaddzib Nashir (2413010688)
2. Galih Dwi Ariyanto (2413010694)
3. Jeremy Theodorus Meilano (2413010705)

## Sistem Kasir Toko Roti Berbasis Laravel

Smart Bakery merupakan aplikasi sistem kasir berbasis web yang digunakan untuk membantu proses operasional toko roti, mulai dari pengelolaan produk, kategori, stok, transaksi penjualan, pembayaran, hingga riwayat transaksi.

Aplikasi ini dibuat menggunakan framework **Laravel** sebagai project UAS Pemrograman Web.

---

# 🎯 Tujuan Project

Tujuan dibuatnya aplikasi Smart Bakery:

- Mempermudah proses transaksi penjualan toko roti
- Membantu pengelolaan data produk
- Membantu monitoring stok barang
- Mengurangi kesalahan pencatatan transaksi
- Menyediakan sistem kasir dengan hak akses berbeda antara Admin dan Kasir

---

# 🚀 Fitur Aplikasi

## 🔐 Authentication

Fitur autentikasi pengguna:

- Login
- Register
- Logout
- Multi Role User

Role pengguna:

- Admin
- Kasir

---

# 👨‍💼 Role Admin

Admin memiliki akses untuk mengelola data utama aplikasi.

Fitur Admin:

- Dashboard Admin
- Mengelola data produk
- Mengelola kategori produk
- Mengelola stok produk
- Mengelola pengguna
- Melihat data transaksi
- Melihat riwayat penjualan

---

# 🧑‍💻 Role Kasir

Kasir digunakan untuk melakukan transaksi penjualan.

Fitur Kasir:

- Dashboard Kasir
- Melihat daftar produk
- Pencarian produk
- Menambahkan produk ke keranjang
- Mengubah jumlah pembelian
- Menghapus produk dari keranjang
- Menghitung total pembayaran otomatis
- Melakukan pembayaran
- Melihat detail transaksi
- Melihat riwayat transaksi
- Rekomendasi produk AI

---

# 🛠 Teknologi Yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Laravel | Framework Backend |
| PHP | Bahasa Pemrograman |
| MySQL | Database |
| Bootstrap | Tampilan User Interface |
| Blade Template | Template Engine Laravel |
| Laravel Breeze | Authentication |
| Vite | Frontend Asset |
| XAMPP | Local Server |
| GitHub | Repository Project |

---

# 📂 Struktur Folder Project

```
smart-bakery-filament

├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
└── package.json
```

---

# ⚙️ Cara Instalasi Project

## 1. Clone Repository

```bash
git clone https://github.com/kampusriset/24g_laravel_sipakar_tokoroti.git
```

Masuk ke folder project:

```bash
cd smart-bakery-filament
```

---

## 2. Install Dependency Laravel

Install Composer:

```bash
composer install
```

Install Node Package:

```bash
npm install
```

---

# 🗄 Database

Project ini menggunakan database:

```
MySQL
```

Dengan nama database:

```
smart_bakery
```

---

## Membuat Database

1. Jalankan XAMPP
2. Aktifkan:
   - Apache
   - MySQL

3. Buka:

```
http://localhost/phpmyadmin
```

4. Buat database baru:

```
smart_bakery
```

---

# ⚙️ Konfigurasi Environment

Copy file:

```
.env.example
```

menjadi:

```
.env
```

Atur konfigurasi database pada file `.env`

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_bakery
DB_USERNAME=root
DB_PASSWORD=
```

---

# 🔑 Generate Application Key

Jalankan:

```bash
php artisan key:generate
```

---

# 🏗 Migrasi Database

Untuk membuat tabel database:

```bash
php artisan migrate
```

Untuk memasukkan data awal:

```bash
php artisan db:seed
```

atau:

```bash
php artisan migrate --seed
```

---

# ▶️ Menjalankan Project

## Jalankan Laravel Server

Terminal pertama:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

```
http://127.0.0.1:8000
```

---

## Jalankan Vite

Terminal kedua:

```bash
npm run dev
```

---

# 🔑 Akun Demo

## 👨‍💼 Admin

Email:

```
admin@gmail.com
```

Password:

```
password
```

Role:

```
Admin
```

---

## 🧑‍💻 Kasir

Email:

```
kasir@gmail.com
```

Password:

```
password
```

Role:

```
Kasir
```

---

# 🖼 Screenshot Aplikasi

Tambahkan screenshot aplikasi pada folder:

```
docs/
```

Contoh:

```
docs/

├── login.png
├── dashboard-admin.png
├── dashboard-kasir.png
├── transaksi.png
└── pembayaran.png
```

---

# 📌 Catatan

File berikut tidak disimpan dalam repository:

```
vendor/
node_modules/
.env
```

Karena file tersebut dapat dibuat ulang menggunakan proses instalasi.

---

# 👨‍💻 Developer

**Smart Bakery Laravel Project**

Project UAS Pemrograman Web

---

# 📄 License

Project ini dibuat untuk kebutuhan akademik dan pembelajaran.
=======
