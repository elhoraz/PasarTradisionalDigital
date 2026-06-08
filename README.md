# 🛒 E-Commerce / Marketplace Platform (UAS Database)

Aplikasi marketplace berbasis web yang komprehensif, dikembangkan menggunakan **CodeIgniter 4**. Proyek ini mensimulasikan platform e-commerce (*C2C - Consumer to Consumer* atau *B2C - Business to Consumer*) di mana pengguna dapat mendaftar sebagai penjual untuk menjajakan barang, atau sebagai pembeli untuk melakukan transaksi. Aplikasi ini dilengkapi dengan manajemen keranjang, proses *checkout*, pelacakan pesanan, sistem ulasan (*rating & review*), serta integrasi *payment gateway* (Midtrans) via Webhook.

---

## 🚀 Daftar Fitur Lengkap Berdasarkan Peran (Role)

Aplikasi ini mengadopsi *Role-Based Access Control* (RBAC) dengan 3 peran utama:

### 1. 👨‍💻 Administrator (Admin)
Admin adalah pengelola utama sistem yang bertugas mengawasi jalannya platform.
- **Dashboard Analitik**: Ringkasan total pendapatan, jumlah transaksi, pengguna aktif, dengan fitur **Export to Excel**.
- **Verifikasi Penjual (Seller KYC)**: Meninjau pendaftaran penjual baru. Admin dapat menyetujui (*Verify*) atau menolak (*Reject*) aplikasi toko.
- **Manajemen Kategori Produk**: Membuat (Create), membaca (Read), mengubah (Update), dan menghapus (Delete) kategori untuk klasifikasi produk.
- **Manajemen Metode Pembayaran**: Mengatur opsi pembayaran apa saja yang tersedia bagi pembeli (contoh: Transfer Bank, e-Wallet).
- **Monitoring Transaksi Global**: Memantau seluruh aktivitas transaksi di platform dari awal hingga selesai.
- **Manajemen Pengguna (User Management)**: Mengelola semua akun (Admin, Seller, Buyer) termasuk CRUD dan *banning* pengguna jika diperlukan.

### 2. 🏪 Penjual (Seller/Pedagang)
Penjual adalah pengguna yang membuka toko dan memasarkan produk.
- **Dashboard Toko**: Ringkasan performa toko, pesanan masuk, dan total penjualan dengan fitur **Export to Excel**.
- **Manajemen Katalog Produk**: Menambahkan produk (nama, deskripsi, harga, stok, gambar, kategori), mengubah informasi produk, dan menghapusnya (CRUD penuh).
- **Manajemen Pesanan (Order Management)**: 
  - Menerima notifikasi pesanan baru.
  - Memperbarui status pesanan (misal: "Diproses", "Dikirim").
- **Pemantauan Ulasan (Review)**: Melihat dan memantau penilaian serta komentar (*rating & review*) yang diberikan pelanggan untuk produk yang telah dibeli.
- **Pengaturan Profil Toko & Pencairan**: Mengubah nama toko, alamat, dan mengatur **Rekening Bank** yang digunakan untuk pencairan dana hasil penjualan.

### 3. 🛍️ Pembeli (Buyer/Pembeli)
Pembeli adalah pengguna yang mencari dan membeli barang.
- **Eksplorasi & Pencarian Produk**: Menjelajahi katalog produk, menggunakan filter kategori, dan melihat detail produk.
- **Keranjang Belanja (Cart)**:
  - Menambahkan item ke keranjang.
  - Mengubah kuantitas produk sebelum *checkout*.
  - Menghapus item dari keranjang.
- **Sistem *Checkout***: Menghitung total belanja, memilih metode pembayaran, dan memproses pesanan.
- **Manajemen Transaksi Personal**:
  - Simulasi Pembayaran / Integrasi Midtrans.
  - Mengunggah bukti pembayaran (jika manual transfer).
  - Melacak status pesanan secara *real-time* ("Menunggu Pembayaran", "Diproses", "Dikirim").
  - **Konfirmasi Barang Diterima** (menyelesaikan transaksi).
  - **Pembatalan Pesanan** (jika belum diproses).
- **Sistem Ulasan (Rating & Review)**: Memberikan bintang (1-5) dan komentar teks pada produk setelah transaksi selesai.
- **Pengaturan Profil**: Memperbarui nama, email, nomor telepon, dan alamat pengiriman.

---

## 🗄️ Struktur Entitas Database Utama (Models)

Sistem ini didukung oleh database relasional yang kuat dengan model-model utama berikut:
- **Users**: Menyimpan kredensial login (Email, Password, Role).
- **Sellers & Buyers**: Tabel ekstensi dari *Users* yang menyimpan profil spesifik (Alamat Toko, Rekening Bank, dll).
- **Categories**: Klasifikasi produk (Elektronik, Pakaian, dll).
- **Products**: Data barang jualan berelasi dengan *Seller* dan *Category*.
- **Carts**: Penyimpanan keranjang belanja *temporary* berelasi dengan *Buyer* dan *Product*.
- **Transactions & TransactionDetails**: *Master-Detail* pencatatan pesanan (Faktur, Total Harga, Status Pembayaran, Pengiriman).
- **PaymentMethods**: Referensi opsi pembayaran.
- **Reviews**: Sistem *feedback* berelasi dengan *Product*, *Buyer*, dan *Transaction*.

---

## 🛠️ Teknologi & Stack (Tech Stack)

- **Backend**: [CodeIgniter 4.7+](https://codeigniter.com/) (PHP 8.2+)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap (atau custom CSS)
- **Payment API**: Midtrans PHP (`midtrans/midtrans-php` ^2.6)
- **Testing**: PHPUnit (`phpunit/phpunit` ^10.5)

---

## 📦 Panduan Instalasi (Lokal / Development)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di mesin lokal Anda.

### Persyaratan Sistem:
- **PHP** versi 8.2 atau lebih baru.
- Ekstensi PHP yang aktif: `intl`, `mbstring`, `json`, `mysqlnd`, `curl`.
- **Composer** terinstal.
- **MySQL / MariaDB** (melalui XAMPP, Laragon, atau Docker).

### Langkah Instalasi:

1. **Clone Repositori**
   ```bash
   git clone <URL_REPOSITORI_ANDA>
   cd uasdatabase
   ```

2. **Install Dependensi Composer**
   Pastikan Anda berada di direktori root proyek, lalu jalankan:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**
   - Salin file `env` bawaan menjadi `.env` (file *hidden*).
   - Buka `.env` di teks editor Anda.
   - Atur environment ke *development*:
     ```env
     CI_ENVIRONMENT = development
     ```
   - Atur konfigurasi Database MySQL Anda:
     ```env
     database.default.hostname = localhost
     database.default.database = nama_database_anda
     database.default.username = root
     database.default.password = password_database_anda
     database.default.DBDriver = MySQLi
     ```

4. **Migrasi Database & Seeder**
   *(Gunakan file SQL ekspor jika tersedia, atau migrasi jika sudah dibuat)*
   ```bash
   php spark migrate
   ```

5. **Menjalankan Local Development Server**
   ```bash
   php spark serve
   ```
   Aplikasi Anda kini dapat diakses di **`http://localhost:8080`**.

---

## 💳 Setup Integrasi Webhook Midtrans (Untuk Testing Lokal)

Karena sistem ini menggunakan *Webhook* Midtrans untuk menerima notifikasi pembayaran (*Server-to-Server*), server lokal (`localhost:8080`) Anda perlu diekspos ke internet publik.

1. **Gunakan Ngrok** (Tersedia file `ngrok.exe` di direktori proyek untuk Windows):
   ```bash
   ./ngrok.exe http 8080
   ```
2. **Salin URL Forwarding Ngrok** (contoh: `https://abcd-123.ngrok.app`).
3. **Konfigurasi di Dashboard Midtrans (Sandbox)**:
   - Masuk ke Dashboard Midtrans Anda -> *Settings* -> *Configuration*.
   - Pada kolom **Payment Notification URL**, masukkan URL Ngrok Anda ditambah path webhook:
     `https://abcd-123.ngrok.app/api/midtrans/notification`
   - Simpan pengaturan. Kini Midtrans dapat mengirim status pembayaran langsung ke aplikasi lokal Anda secara otomatis!

---

## 📝 Lisensi
Dibuat menggunakan Framework [CodeIgniter 4](https://codeigniter.com) berlisensi MIT. Silakan gunakan untuk keperluan pembelajaran dan pengembangan e-commerce lebih lanjut.
