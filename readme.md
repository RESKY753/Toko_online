# 🛒 PasarKita — E-Commerce Full-Stack (Laravel + Go)

Aplikasi e-commerce modern dengan arsitektur **Frontend dan Backend terpisah**. Frontend dibangun menggunakan Laravel dan Tailwind CSS, sedangkan Backend menggunakan Go, Gin, GORM, dan MySQL sebagai REST API.

Sistem dilengkapi dengan autentikasi JWT serta integrasi payment gateway Midtrans dalam mode Sandbox.

---

## 🛠️ Tech Stack

### Backend API
- **Go (Golang)** — Bahasa pemrograman backend.
- **Gin** — REST API framework.
- **GORM** — ORM untuk interaksi database.
- **MySQL** — Database management system.
- **JWT** — Autentikasi berbasis token.
- **Bcrypt** — Password hashing.

### Frontend
- **Laravel** — PHP framework.
- **Blade** — Template engine.
- **Tailwind CSS** — Styling UI.
- **Laravel HTTP Client** — Komunikasi dengan Go REST API.

### Payment Gateway
- **Midtrans Snap** — Integrasi pembayaran.
- **Midtrans Sandbox** — Simulasi transaksi pembayaran.

### Development Tools
- Laragon / XAMPP
- Composer
- Node.js & NPM
- Git
- Ngrok (untuk webhook lokal)

---

## 📋 Prasyarat Instalasi

Pastikan beberapa software berikut sudah terpasang sebelum menjalankan proyek.

| Software | Keterangan | Download |
|---|---|---|
| Git | Version control | [Download Git](https://git-scm.com/downloads) |
| Go | Bahasa pemrograman backend | [Download Go](https://go.dev/dl/) |
| Laragon | PHP, Composer, MySQL, dan lingkungan development | [Download Laragon](https://laragon.com/download/) |
| Midtrans | Akun pembayaran Sandbox | [Daftar Midtrans](https://dashboard.sandbox.midtrans.com/) |
| Ngrok | Tunnel untuk webhook lokal | [Download Ngrok](https://ngrok.com/download) |

> **Catatan:** Node.js dan NPM juga diperlukan untuk menjalankan Vite dan Tailwind CSS. Jika belum tersedia di instalasi Laragon, silakan instal secara terpisah.

---

## 🚀 Panduan Instalasi

### 1. Clone Repository

Buka terminal dan jalankan perintah berikut:

```bash
git clone https://github.com/RESKY753/Toko_online.git
```

Masuk ke direktori proyek:

```bash
cd NAMA-REPO
```

> Ganti `USERNAME/NAMA-REPO` sesuai repository GitHub milikmu.

### 2. Setup Database MySQL

1. Jalankan Laragon.
2. Klik **Start All** untuk mengaktifkan MySQL.
3. Buka phpMyAdmin, HeidiSQL, atau DBeaver.
4. Buat database baru dengan nama `toko_online`.

Jalankan SQL berikut:

```sql
CREATE DATABASE toko_online;
```

### 3. Setup Backend (Go API)

Masuk ke direktori backend Go:

```bash
cd backend
```

Install seluruh dependency:

```bash
go mod tidy
```

Buat file `.env` pada direktori backend (jika proyek menggunakan `godotenv`).

Contoh konfigurasi:

```env
# Database Configuration
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USER=root
DB_PASS=
DB_NAME=toko_online

# JWT Configuration
JWT_SECRET=rahasia_jwt_super_aman

# Server Configuration
PORT=8080

# Midtrans Configuration
MIDTRANS_SERVER_KEY=SB-Mid-server-XXXXXXXXXXXXXXXX
MIDTRANS_CLIENT_KEY=SB-Mid-client-XXXXXXXXXXXXXXXX
MIDTRANS_ENV=sandbox
```

> Sesuaikan nama variabel dengan konfigurasi yang digunakan di source code Go.

Jalankan backend:

```bash
go run main.go
```

Jika berhasil, server API akan berjalan pada:

```text
http://localhost:8080
```

**Catatan:** Jika GORM AutoMigrate sudah dikonfigurasi di aplikasi, tabel database akan dibuat secara otomatis saat backend pertama kali dijalankan.

### 4. Setup Frontend (Laravel)

Buka terminal baru, kemudian masuk ke direktori frontend:

```bash
cd frontend
```

Install dependency Laravel:

```bash
composer install
```

Install dependency Node.js:

```bash
npm install
```

Salin file konfigurasi `.env.example` menjadi `.env`.

**Windows CMD:**

```cmd
copy .env.example .env
```

**Linux / macOS / Git Bash:**

```bash
cp .env.example .env
```

Generate application key Laravel:

```bash
php artisan key:generate
```

Buka file `.env` Laravel dan tambahkan konfigurasi berikut:

```env
APP_URL=http://127.0.0.1:8000

# Go REST API
GO_API_URL=http://localhost:8080/api

# Midtrans Client Key
MIDTRANS_CLIENT_KEY=SB-Mid-client-XXXXXXXXXXXXXXXX
```

Jalankan Vite pada terminal pertama:

```bash
npm run dev
```

Kemudian jalankan Laravel pada terminal kedua:

```bash
php artisan serve
```

Akses aplikasi melalui browser:

**http://127.0.0.1:8000**

---

## 💳 Konfigurasi Midtrans Sandbox

Midtrans Sandbox digunakan untuk melakukan simulasi pembayaran tanpa menggunakan uang sungguhan.

### 1. Mendapatkan API Keys

1. Login ke [Midtrans Sandbox Dashboard](https://dashboard.sandbox.midtrans.com/).
2. Pastikan dashboard berada dalam mode **Sandbox**.
3. Masuk ke menu **Settings → Access Keys**.
4. Salin Server Key dan Client Key.

Masukkan API Keys sesuai lokasi berikut:

| API Key | Lokasi |
|---|---|
| Server Key | Backend Go (`.env`) |
| Client Key | Frontend Laravel (`.env`) |

> **Penting:** Jangan pernah menempatkan Server Key di frontend, JavaScript, atau repository publik GitHub.

### 2. Menjalankan Ngrok

Midtrans membutuhkan URL publik untuk mengirimkan notifikasi pembayaran ke aplikasi lokal.

Jalankan perintah berikut pada terminal baru:

```bash
ngrok http 8080
```

Setelah berhasil, Ngrok akan memberikan URL HTTPS, contohnya:

```text
https://a1b2-123-45-67-89.ngrok-free.app
```

### 3. Konfigurasi Webhook Midtrans

1. Buka Midtrans Sandbox Dashboard.
2. Masuk ke menu **Settings → Configuration**.
3. Cari bagian **Payment Notification URL**.
4. Masukkan URL Ngrok beserta endpoint webhook Go.

Contoh:

```text
https://a1b2-123-45-67-89.ngrok-free.app/api/midtrans/notification
```

5. Klik **Save**.

> Sesuaikan endpoint dengan route webhook yang benar-benar tersedia di backend Go.

### 4. Simulasi Pembayaran

Setelah aplikasi berjalan:

1. Buka aplikasi PasarKita.
2. Lakukan checkout produk.
3. Pilih metode pembayaran melalui Midtrans Snap.
4. Pilih metode pembayaran, misalnya Virtual Account atau QRIS.
5. Selesaikan simulasi pembayaran melalui Midtrans Payment Simulator.

Buka simulator melalui tautan berikut:

[Midtrans Payment Simulator](https://simulator.sandbox.midtrans.com/)

Jika pembayaran berhasil, Midtrans akan mengirimkan notifikasi ke endpoint webhook Go melalui Ngrok.

Backend kemudian memproses notifikasi dan memperbarui status pembayaran pesanan sesuai hasil transaksi.

---

## 📁 Ringkasan Endpoint REST API

Berikut beberapa endpoint utama yang tersedia pada Backend Go.

| Method | Endpoint | Keterangan | Authentication |
|---|---|---|---|
| POST | `/api/register` | Registrasi akun baru | ❌ |
| POST | `/api/login` | Login dan mendapatkan JWT | ❌ |
| GET | `/api/produks` | Melihat daftar produk | ❌ |
| GET | `/api/keranjangs` | Melihat keranjang pengguna | ✅ |
| POST | `/api/keranjangs` | Menambahkan produk ke keranjang | ✅ |
| PUT | `/api/users` | Memperbarui profil dan alamat pengguna | ✅ |
| PUT | `/api/users/password` | Mengganti password pengguna | ✅ |
| GET | `/api/pesanan` | Melihat riwayat pesanan | ✅ |
| GET | `/api/pesanan/:id` | Melihat detail pesanan | ✅ |
| POST | `/api/midtrans/notification` | Menerima webhook pembayaran Midtrans | ❌* |

**Keterangan:**
- ✅ Memerlukan autentikasi JWT.
- ❌ Tidak memerlukan autentikasi JWT.
- `*` Endpoint webhook tidak menggunakan JWT pengguna, tetapi wajib melakukan verifikasi keaslian notifikasi Midtrans.

---

## 🔐 Keamanan Aplikasi

Beberapa mekanisme keamanan yang digunakan:

- JWT untuk autentikasi pengguna.
- Bcrypt untuk hashing password.
- Pemisahan Server Key dan Client Key Midtrans.
- Validasi input pada backend.
- Verifikasi notifikasi pembayaran Midtrans.
- Pengelolaan konfigurasi sensitif melalui file `.env`.

**Penting:** Jangan mengunggah file `.env` yang berisi kredensial asli ke repository GitHub.

Pastikan `.env` sudah terdaftar di `.gitignore`.

---

## 👨‍💻 Developer
    
**Resky aditya PasarKita — E-Commerce Full-Stack**

Dibangun menggunakan kombinasi Laravel dan Go dengan arsitektur REST API untuk memisahkan frontend dan backend.

---

*© 2026 PasarKita. All Rights Reserved.*
