# SIMfutsal — Sistem Informasi Manajemen Futsal

Panduan langkah demi langkah untuk menjalankan aplikasi **SIMfutsal**.

---

## Opsi 1: Menjalankan dengan Docker (Direkomendasikan)

### Prasyarat
- [Docker](https://docs.docker.com/get-docker/) & Docker Compose

### Langkah-langkah
1. **Clone repository**
   ```bash
   git clone https://github.com/afiffaizun/sim-futsal-app.git
   cd sim-futsal-app
   ```

2. **Sesuaikan environment (opsional)**
   Pastikan `APP_URL` di `docker-compose.yml` sesuai dengan alamat akses Anda (default: `http://localhost:8000` untuk lokal, atau domain HTTPS Anda jika memakai reverse proxy/Tailscale).

3. **Jalankan container**
   ```bash
   docker compose up -d --build
   ```

4. **Jalankan migrasi & seeder database (jika database masih kosong)**
   ```bash
   docker compose exec app php artisan migrate --seed
   ```

5. **Akses aplikasi**
   Buka browser dan kunjungi:
   ```
   http://localhost:8000
   ```

### Perintah Tambahan Docker
- Melihat log aplikasi: `docker compose logs -f app`
- Menghentikan container: `docker compose down`

---

## Opsi 2: Menjalankan Tanpa Docker (Lokal)

### Prasyarat
- PHP >= 8.2
- Composer
- MySQL / MariaDB

### Langkah-langkah
1. **Clone repository & masuk ke direktori**
   ```bash
   git clone https://github.com/afiffaizun/sim-futsal-app.git
   cd sim-futsal-app
   ```

2. **Install dependency PHP (jika belum ada folder `vendor`)**
   ```bash
   composer install
   ```

3. **Konfigurasi `.env`**
   Salin `.env.example` ke `.env` (jika belum ada), lalu sesuaikan koneksi database (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`):
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi & seeder database**
   ```bash
   php artisan migrate --seed
   ```

5. **Buat symlink storage (untuk upload gambar)**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan server**
   ```bash
   php artisan serve --port=8000
   ```
   Buka `http://localhost:8000` di browser.

---

## Opsi 3: Ekspos via Tailscale

Jika ingin mengakses aplikasi dari perangkat lain atau internet menggunakan Tailscale:

1. **Login Tailscale**
   ```bash
   sudo tailscale up
   ```

2. **Ekspos port `8000`**
   - **Privat** (hanya perangkat di jaringan Tailscale Anda):
     ```bash
     sudo tailscale serve --bg 8000
     ```
   - **Publik** (bisa diakses dari internet via HTTPS Tailscale):
     ```bash
     sudo tailscale funnel --bg 8000
     ```

3. **Sesuaikan `APP_URL`**
   Ubah `APP_URL` di `docker-compose.yml` (atau `.env`) menjadi URL `.ts.net` Anda (misalnya `https://nama-mesin.tailnet.ts.net`), lalu restart container:
   ```bash
   docker compose up -d
   ```

---

## Opsi 4: Menjalankan di Windows

### Cara A: Menggunakan Docker Desktop (Paling Praktis)
1. **Install [Docker Desktop for Windows](https://www.docker.com/products/docker-desktop/)** (pastikan WSL 2 aktif saat instalasi) dan buka aplikasinya hingga status **Engine running**.
2. **Buka PowerShell atau Command Prompt (CMD)**, lalu clone repository:
   ```powershell
   git clone https://github.com/afiffaizun/sim-futsal-app.git
   cd sim-futsal-app
   ```
3. **Jalankan container:**
   ```powershell
   docker compose up -d --build
   ```
4. **Jalankan migrasi & seeder database (jika database masih kosong):**
   ```powershell
   docker compose exec app php artisan migrate --seed
   ```
5. **Buka browser** dan akses `http://localhost:8000`.

---

### Cara B: Menggunakan Laragon / XAMPP (Tanpa Docker)
1. **Install [Laragon](https://laragon.org/download/)** atau **[XAMPP](https://www.apachefriends.org/)** (pastikan PHP >= 8.2 dan MySQL tersedia) serta **[Composer](https://getcomposer.org/download/)**.
2. **Start Apache & MySQL** dari panel Laragon/XAMPP.
3. **Buat database baru** di phpMyAdmin / HeidiSQL dengan nama `simfutsal`.
4. **Buka Terminal / PowerShell**, clone repository:
   ```powershell
   git clone https://github.com/afiffaizun/sim-futsal-app.git
   cd sim-futsal-app
   ```
5. **Install dependency PHP (jika folder `vendor` belum ada):**
   ```powershell
   composer install
   ```
6. **Konfigurasi `.env`:**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Buka file `.env` dan sesuaikan pengaturan database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=simfutsal
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. **Jalankan migrasi, seeder, dan storage link:**
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```
8. **Jalankan server Laravel:**
   ```powershell
   php artisan serve --port=8000
   ```
9. **Buka browser** dan akses `http://localhost:8000`.
