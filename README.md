# 🥟 Risol Mayo Premium

Sistem pemesanan risol mayo berbasis web yang dibangun dengan **Laravel 11** dan **Midtrans** sebagai payment gateway.

## ✨ Fitur Utama

- 🛒 **Pemesanan Online** — Pilih menu risol, tambah ke keranjang, dan lakukan checkout
- 💳 **Pembayaran via Midtrans** — Mendukung transfer bank, GoPay, OVO, DANA, QRIS
- 🧾 **Struk Digital** — Tampilan struk pesanan bergaya thermal receipt
- 👤 **Multi Role** — Pelanggan, Penjual (Admin Dapur), dan Admin
- 📦 **Manajemen Pesanan** — Admin dapat memverifikasi dan mengubah status pembayaran
- 📋 **Riwayat Pesanan** — Pelanggan dapat melihat histori dan detail pesanan

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|-----------|----------|
| Laravel 11 | Backend & routing |
| Jetstream + Fortify | Autentikasi (bcrypt) |
| Midtrans Snap | Payment gateway |
| SQLite | Database |
| Tailwind CSS | Styling |
| Vite | Build tool frontend |

## 🔐 Algoritma yang Digunakan

| Algoritma | Digunakan untuk |
|-----------|----------------|
| **bcrypt** | Hashing password pengguna |
| **MD5** | Generate kode tiket/pesanan unik |
| **SHA-512** | Verifikasi webhook Midtrans |
| **CRC32** | Penentuan ikon kategori konsisten |
| **PRNG** | Nomor order unik berbasis timestamp |
| **SQL ORDER BY** | Pengurutan data menu & transaksi |

## ⚙️ Cara Instalasi

```bash
# 1. Clone repository
git clone https://github.com/USERNAME/risol-mayo-premium.git
cd risol-mayo-premium

# 2. Install dependensi PHP
composer install

# 3. Install dependensi Node.js
npm install

# 4. Buat file .env
cp .env.example .env
php artisan key:generate

# 5. Buat database & jalankan migrasi
touch database/database.sqlite
php artisan migrate --seed

# 6. Jalankan server
php artisan serve
npm run dev
```

## 🔑 Konfigurasi .env

```env
APP_NAME="Risol Mayo Premium"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite

MIDTRANS_SERVER_KEY=your-server-key
MIDTRANS_CLIENT_KEY=your-client-key
MIDTRANS_IS_PRODUCTION=false
```

## 👤 Akun Default (Setelah Seeder)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Penjual | eo@example.com | password |
| Pelanggan | user@example.com | password |

## 📸 Screenshot

> Tambahkan screenshot halaman utama, checkout, dan struk di sini

## 📄 Lisensi

Project ini dibuat untuk keperluan tugas kuliah.

---

Made with ❤️ by [Nama Anda]
