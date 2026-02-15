# 🎓 Manajemen Siswa - Laravel CRUD

![Banner](.github/images/manajemen_siswa_banner.png)

Sistem Manajemen Siswa komprehensif yang dibangun menggunakan **Laravel 12**, **Tailwind CSS**, dan **Vite**. Proyek ini mencakup sistem CRUD yang tangguh untuk mengelola data siswa, data master kota dan jurusan, serta fitur ekspor laporan ke format PDF dan Excel.

## 🚀 Fitur Utama

- **CRUD Siswa Lengkap**: Kelola data siswa termasuk NIM, Nama, Jurusan, Kota, Jenis Kelamin, dan Tanggal Lahir.
- **Manajemen Data Master**: Modul khusus untuk mengelola data **Kota** dan **Jurusan**.
- **Soft Deletes (Tong Sampah)**: Fitur keamanan data untuk mencegah penghapusan permanen yang tidak disengaja, lengkap dengan fungsi *restore* dan *force-delete*.
- **Ekspor Data**:
  - 📄 **Ekspor PDF**: Menghasilkan laporan siswa profesional menggunakan `dompdf`.
  - 📊 **Ekspor Excel**: Mengekspor data ke format spreadsheet menggunakan `Laravel Excel`.
- **UI/UX Modern**: Dashboard bersih dan responsif yang dibangun dengan **Tailwind CSS**.
- **Autentikasi**: Sistem login dan manajemen profil yang aman menggunakan **Laravel Breeze**.
- **API Integrated**: Endpoint API siap pakai untuk integrasi data siswa.

## 🛠️ Tech Stack

- **Framework**: [Laravel 12](https://laravel.com/)
- **Frontend**: [Tailwind CSS](https://tailwindcss.com/), [Vite](https://vitejs.dev/)
- **Database**: MySQL / MariaDB
- **Auth**: [Laravel Breeze](https://laravel.com/docs/11.x/starter-kits#laravel-breeze)
- **Reporting**:
  - `barryvdh/laravel-dompdf` (PDF)
  - `maatwebsite/excel` (Excel)

## 📦 Instalasi

1. **Clone repository**:
   ```bash
   git clone https://github.com/Rifuroo/manajemen-siswa.git
   cd manajemen-siswa
   ```

2. **Instal dependensi**:
   ```bash
   composer install
   npm install
   ```

3. **Pengaturan Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database**:
   Update file `.env` dengan kredensial database Anda:
   ```env
   DB_DATABASE=manajemen_siswa
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan Migrasi**:
   ```bash
   php artisan migrate
   ```

6. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   npm run dev
   ```

## � Lisensi

Proyek ini adalah perangkat lunak sumber terbuka yang dilisensikan di bawah [lisensi MIT](https://opensource.org/licenses/MIT).

---
Dikembangkan oleh [Rifuroo](https://github.com/Rifuroo)
