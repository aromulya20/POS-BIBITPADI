# 🌾 Sistem Penjualan Bibit Padi

Sistem ini adalah aplikasi berbasis **Laravel + Livewire** yang digunakan untuk
mengelola penjualan bibit padi secara **realtime**, mulai dari manajemen produk,
transaksi penjualan, hingga dashboard analitik.

---

## 📌 Fitur Utama

### 🔐 Autentikasi
- akses system 
  email : admin@gmail.com
  pass  : admin123
  
- Login & Logout pengguna
- Hak akses **Admin**

### 📦 Manajemen Produk
- Tambah, ubah, hapus produk bibit padi
- Harga produk
- Stok produk (opsional)

### 💰 Transaksi Penjualan
- Input transaksi penjualan
- Multi produk dalam satu transaksi
- Perhitungan otomatis subtotal & total
- Nomor invoice otomatis
- Detail transaksi & cetak struk

### 📊 Dashboard Penjualan
- Total pendapatan
- Total transaksi
- Pendapatan hari ini
- Jumlah produk aktif
- Grafik tren penjualan 30 hari
- Produk terlaris
- Riwayat transaksi terbaru

---

## 🛠️ Teknologi yang Digunakan

- **Laravel 12**
- **Livewire 3**
- **Tailwind CSS**
- **Chart.js**
- **MySQL**
- **Alpine.js**

---

## ⚙️ Instalasi Sistem

### 1️⃣ Clone Repository
```bash
git clone https://github.com/username/penjualan-bibit-padi.git
cd penjualan-bibit-padi
2️⃣ Install Dependency
bash
Copy code
composer install
npm install
npm run build
3️⃣ Konfigurasi Environment
bash
Copy code
cp .env.example .env
php artisan key:generate
Atur database di file .env:

env
Copy code
DB_DATABASE=penjualan_bibit_padi
DB_USERNAME=root
DB_PASSWORD=
4️⃣ Migrasi Database
bash
Copy code
php artisan migrate
5️⃣ Jalankan Server
bash
Copy code
php artisan serve
Akses aplikasi di:

cpp
Copy code
http://127.0.0.1:8000
👤 Hak Akses Pengguna
🔑 Admin
Akses dashboard lengkap

Kelola produk

Melihat seluruh transaksi

Analisis penjualan

Membuat transaksi penjualan

Melihat riwayat transaksi

Cetak struk

🧭 Panduan Pengoperasian
➕ Menambah Produk
Login sebagai Admin

Masuk menu Produk

Klik Tambah Produk

Isi nama, harga, dan simpan

💳 Membuat Transaksi
Login sebagai Admin

Masuk menu Transaksi

Klik Transaksi Baru

Pilih produk & jumlah

Sistem menghitung otomatis

Simpan transaksi

📈 Melihat Dashboard
Login ke sistem

Masuk menu Dashboard Penjualan

Pantau:

Grafik penjualan

Produk terlaris

Transaksi terbaru

🧾 Cetak Struk
Buka detail transaksi

Klik Cetak Struk

Struk siap dicetak

🗂️ Struktur Folder Penting
text
Copy code
app/
 ├─ Livewire/
 │   └─ Dashboard/
 │       └─ SalesDashboard.php
 ├─ Models/
 │   ├─ Product.php
 │   └─ Sale.php

resources/
 ├─ views/
 │   ├─ livewire/dashboard/
 │   │   └─ sales-dashboard.blade.php
 │   └─ layouts/
 │       └─ app.blade.php
🧹 Maintenance
Jika terjadi error tampilan atau data:

bash
Copy code
php artisan optimize:clear
🚀 Pengembangan Selanjutnya (Opsional)
Export PDF / Excel

Filter laporan penjualan

Grafik produk terlaris

Sistem stok otomatis

Multi role lanjutan

📄 Lisensi
Aplikasi ini dibuat untuk kebutuhan internal dan edukasi.
Silakan dikembangkan sesuai kebutuhan.

