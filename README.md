# 🏡 Kimmy Kost Putri - Backend API

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

## 📖 Tentang Proyek

**Project-KimmyKos** adalah layanan RESTful API *backend* yang dibangun menggunakan framework **Laravel**. API ini bertugas untuk menyediakan data dinamis bagi aplikasi *frontend* (Next.js) dari layanan penyewaan **Kimmy Kost Putri**. 

Sistem ini mengelola data inti seperti daftar lokasi cabang kos, galeri foto fasilitas, hingga ulasan/testimoni dari para penghuni.

## ✨ Fitur Utama (API Endpoints)

Proyek ini menyediakan beberapa *endpoint* API publik yang dikonsumsi oleh *frontend*:

- `GET /api/locations` : Mengambil daftar cabang lokasi Kimmy Kost beserta detail fasilitasnya (jumlah lantai, kamar, dan deskripsi).
- `GET /api/gallery` : Mengambil daftar aset foto untuk ditampilkan pada komponen *grid gallery* di website.
- `GET /api/testimonials` : Mengambil daftar ulasan jujur beserta *rating* dari penghuni setia.

## 🚀 Persyaratan Sistem

Sebelum menjalankan proyek ini, pastikan sistem kamu memiliki:
- PHP >= 8.2
- Composer
- MySQL / MariaDB / SQLite

## 🛠️ Instalasi & Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan API ini di *local machine* (komputer) kamu:

1. **Clone repository ini**
   ```bash
   git clone [https://github.com/teguhaldianto/project-kimmykos.git](https://github.com/teguhaldianto/project-kimmykos.git)
   cd project-kimmykos
   ```

2. **Install dependensi PHP melalui Composer**
   ```bash
   composer install
   ```

3. **Siapkan file Environment**
   Duplikat file `.env.example` menjadi `.env`.
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   Buka file `.env` dan sesuaikan kredensial database kamu:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kimmy_kos_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan Migrasi dan Seeder**
   *(Langkah ini akan membuat tabel di database dan mengisi data awal / dummy data)*
   ```bash
   php artisan migrate --seed
   ```

7. **Jalankan Development Server**
   ```bash
   php artisan serve
   ```
   API sekarang dapat diakses melalui `http://localhost:8000`.

## 📂 Struktur Proyek Terkait API

- **Controllers:** `app/Http/Controllers/Api/` (Berisi logika bisnis untuk Location, Gallery, dan Testimonial).
- **Models:** `app/Models/` (Representasi tabel database).
- **Migrations:** `database/migrations/` (Skema pembentukan tabel).
- **Routes:** `routes/api.php` (Pendaftaran rute API endpoint).

## 🔒 Lisensi

Proyek ini adalah perangkat lunak sumber terbuka (open-sourced software) di bawah lisensi [MIT license](https://opensource.org/licenses/MIT).

---
*Didesain dan dikembangkan untuk mendukung kenyamanan hunian mahasiswi di tahun 2026 💕*
