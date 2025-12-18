# GIS Desa Bawu (Sistem Informasi Geografis)

![Laravel](https://img.shields.io/badge/Laravel-10.x-red?style=flat-square&logo=laravel)
![Leaflet](https://img.shields.io/badge/Leaflet-JS-green?style=flat-square&logo=leaflet)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-blue?style=flat-square&logo=tailwindcss)

Sistem Informasi Geografis (SIG) untuk pemetaan dan profil Desa Bawu, dikembangkan menggunakan Laravel dan Leaflet JS. Aplikasi ini menyediakan peta interaktif untuk menampilkan batas wilayah, lokasi penting, dan data profil desa.

## 📋 Fitur Utama

- **Peta Interaktif**: Visualisasi batas wilayah Desa Bawu dan lokasi kategori tertentu.
- **Admin Panel**: Dashboard untuk mengelola data profil desa, kategori lokasi, dan titik lokasi.
- **Manajemen Profil Desa**: CRUD data profil desa termasuk deskripsi, koordinat (GeoJSON support/Polygon), dan warna wilayah.
- **Autentikasi**: Sistem login aman untuk administrator.

## 🛠️ Prasyarat Sistem

Pastikan Anda telah menginstal software berikut:

- [PHP](https://www.php.net/) >= 8.2
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) & NPM
- Database MySQL (Rekomendasi menggunakan [Laragon](https://laragon.org/) di Windows)

## 📥 Cara Clone & Instalasi

Ikuti langkah-langkah berikut untuk mengunduh dan menjalankan project di komputer lokal Anda.

### 1. Download Source Code
Anda bisa menggunakan **Git** atau mendownload file **ZIP**.

**Opsi A: Menggunakan Git (Disarankan)**
Buka terminal (Git Bash / CMD) di folder tujuan (misal: `C:\laragon\www`), lalu jalankan:
```bash
git clone https://github.com/username/Gis-Bawu.git
cd Gis-Bawu
```
*(Catatan: Ganti URL di atas dengan URL repository GitHub Anda yang sebenarnya)*

**Opsi B: Download ZIP**
1. Klik tombol **Code** berwarna hijau di halaman GitHub ini.
2. Pilih **Download ZIP**.
3. Ekstrak file ZIP ke folder web server Anda (misal: `C:\laragon\www\Gis-Bawu`).

### 2. Install Dependencies
Buka terminal di dalam folder project dan jalankan perintah berikut untuk menginstall library PHP dan JavaScript:
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
Salin file konfigurasi contoh `.env.example` ke `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dengan text editor dan sesuaikan pengaturan database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bawu_gis
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Setup Database
Generate kunci aplikasi dan jalankan migrasi database beserta data awal (seeding):
```bash
php artisan key:generate
php artisan migrate:fresh --seed
```

## 🚀 Cara Menjalankan Aplikasi

Untuk menjalankan aplikasi secara penuh, Anda perlu membuka dua terminal:

1. **Terminal 1 (Menjalankan Server Laravel):**
   ```bash
   php artisan serve
   ```
   *Server akan berjalan di `http://127.0.0.1:8000`*

2. **Terminal 2 (MenCompile Aset Frontend):**
   ```bash
   npm run dev
   ```
   *Proses ini akan mengawasi perubahan pada file CSS/JS secara real-time.*

## 📖 Panduan Penggunaan

### 🌍 Halaman Depan (Public)
Akses: [http://127.0.0.1:8000](http://127.0.0.1:8000)

- **Navigasi Peta**: Gunakan mouse untuk zoom in/out dan geser peta.
- **Informasi Desa**: Batas wilayah desa akan terlihat dengan warna transparan. Klik wilayah tersebut untuk melihat deskripsi detail.
- **Lokasi Penting**: Ikon-ikon pada peta menunjukkan lokasi penting (sekolah, kantor desa, dll). Klik ikon untuk melihat detail lokasi.
- **Filter**: Gunakan menu legenda untuk menyembunyikan atau menampilkan kategori tertentu.

### 🔐 Panel Admin (Pengelola)
Akses: [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)

Gunakan akun default berikut untuk masuk:
- **Email**: `admin@admin.com`
- **Password**: `password`

Fitur Admin:
- **Dashboard**: Melihat ringkasan jumlah lokasi dan kategori.
- **Profil Desa**: Mengubah deskripsi desa, warna wilayah, dan koordinat batas wilayah (format JSON coordinate polygon).
- **Kategori**: Menambah, mengubah, atau menghapus kategori lokasi (contoh: Pendidikan, Kesehatan).
- **Lokasi**: Menambah titik lokasi baru. Anda bisa memilih titik koordinat langsung dengan mengklik peta saat menambah data.

## 📂 Struktur Folder

- `app/` - Core logic aplikasi (Models, Controllers).
- `database/` - Migrations dan Seeders.
- `public/` - File akses publik (index.php).
- `resources/views/` - Template HTML (Blade files).
- `routes/` - Definisi URL web.
- `storage/app/geojson/` - Tempat penyimpanan file GeoJSON batas desa.

## 🤝 Kontribusi

Kontribusi selalu diterima! Silakan Fork repository ini dan buat Pull Request untuk perbaikan atau fitur baru.

1. Fork Project
2. Buat Feature Branch (`git checkout -b fitur-baru`)
3. Commit Perubahan (`git commit -m 'Menambah fitur X'`)
4. Push ke Branch (`git push origin fitur-baru`)
5. Buka Pull Request

## 📄 Lisensi

Project ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
