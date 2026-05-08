# 🍲 Warung HMDTIF - Sistem Manajemen Menu Makanan

Sebuah aplikasi berbasis web yang dirancang untuk mengelola inventaris, harga, dan daftar menu makanan secara efisien. Sistem ini dibangun dengan menerapkan arsitektur **Model-View-Controller (MVC)** untuk memastikan pemisahan logika bisnis, pengelolaan data, dan antarmuka pengguna yang bersih dan terstruktur.

---

## 🛠️ Tumpukan Teknologi (Tech Stack)

Aplikasi ini dikembangkan menggunakan teknologi standar industri:
* **Framework:** Laravel (PHP)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3 (Blade Templating Engine)
* **Server Environment:** Laragon / Apache

---

## ✨ Fitur Utama

Sistem ini mencakup fungsionalitas esensial untuk manajemen data yang aman:
* **Autentikasi Terproteksi:** Sistem Login dan Registrasi staf dengan perlindungan keamanan *Cross-Site Request Forgery (CSRF)* dan enkripsi kata sandi menggunakan *Bcrypt*.
* **Manajemen Sesi (State Management):** Pembatasan akses menggunakan *Middleware* untuk membedakan visibilitas halaman antara tamu (Guest) dan staf yang terautentikasi (Auth).
* **Operasi CRUD Penuh:** Fungsionalitas *Create, Read, Update,* dan *Delete* untuk entitas menu makanan dengan validasi input yang ketat.
* **Graceful Degradation:** Penanganan *Empty State* pada antarmuka pengguna jika basis data dalam kondisi kosong, memastikan navigasi tetap berjalan tanpa *error*.
* **Method Spoofing:** Implementasi metode pengiriman standar RESTful API (`PUT` dan `DELETE`) yang ditranslasikan dari form HTML standar.

---

## 📋 Prasyarat Sistem

Sebelum menjalankan proyek ini di mesin lokal Anda, pastikan perangkat lunak berikut telah terinstal:
* PHP (Versi 8.1 atau lebih tinggi)
* Composer (Dependency Manager untuk PHP)
* MySQL Server (bisa menggunakan Laragon atau XAMPP)
* Git

---

## 🚀 Panduan Instalasi (Lokal)

Ikuti instruksi sistematis berikut untuk menjalankan aplikasi ini di lingkungan pengembangan (*localhost*):

1. **Kloning Repositori**
   Buka terminal dan jalankan perintah berikut:
   ```bash
   git clone <URL_REPOSITORI_GITHUB_ANDA_DI_SINI>
   cd praktikumbab10

2. **Instalasi Dependensi**
   Unduh semua paket library yang dibutuhkan oleh kerangka kerja Laravel:
   ```bash
   composer install

3. **Konfigurasi Lingkungan (Environment)**
   Gandakan file konfigurasi bawaan dan sesuaikan nama file menjadi .env:
   ```bash
   cp .env.example .env

4. **Pengaturan Basis Data**
   Buka file .env di teks editor, lalu sesuaikan kredensial koneksi basis data Anda:
   ```bash
   DB_CONNECTION=mysql
   B_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_praktikumbab10
   DB_USERNAME=root
   DB_PASSWORD=

5. **Pembuatan Kunci Aplikasi**
   Hasilkan token kriptografi (Application Key) untuk mengamankan sesi aplikasi:
   ```bash
   php artisan key:generate
   
6. **Migrasi Skema Tabel**
   Jalankan perintah ini untuk menyusun tabel users dan menu_warungs di dalam basis data:
   ```bash
   php artisan migrate

7. **Menjalankan Peladen (Server)**
   Nyalakan application server lokal:
   ```bash
   php artisan serve


## 👨‍💻 Pengembang
Raditya Ramadhan Eka Widhianto Program Studi Teknik Informatika, Universitas Brawijaya.
