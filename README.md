# IPH-System — Dokumentasi Lengkap

Ringkasan singkat
- Nama proyek: IPH-System  
- Framework: Laravel (PHP 8.2+, Laravel 12.x pada composer.json)  
- Tujuan: Sistem pengelolaan dan pelaporan Indeks Produktivitas Hasil (IPH) mingguan dan bulanan dengan kemampuan input manual, import Excel, export (Excel/CSV) dan visualisasi grafik di frontend.

Daftar isi
1. Persyaratan sistem
2. Setup & pengembangan cepat
3. Struktur proyek & arsitektur
4. Model data & migrasi (ringkasan tabel penting)
5. Routes / Endpoint (ringkasan)
6. Alur use-case (deskriptif / sequence)
7. Fitur penting & file terkait
8. Testing, seeding & quality checks
9. Deployment & environment
10. Keamanan & best practices
11. Cara kontribusi

1. Persyaratan sistem
- PHP >= 8.2  
- Composer  
- MySQL / MariaDB (atau DB lain yang didukung oleh Laravel)  
- Node.js & npm (untuk asset build, Vite)  
- Ekstensi PHP umum: mbstring, PDO, OpenSSL, tokenizer, JSON, ctype, BCMath, fileinfo, gd/imagick (opsional)

2. Setup & pengembangan cepat
Langkah singkat untuk memulai development di mesin Linux:
```bash
git clone <repo-url> /home/zero/Documents/iph-system
cd /home/zero/Documents/iph-system

# PHP dependencies
composer install

# Copy env dan generate key
cp .env.example .env
php artisan key:generate

# Setup database (atur .env DATABASE_*)
php artisan migrate
php artisan db:seed    # jika ingin data sample

# Jalankan dev server
php artisan serve

# Frontend assets (opsional jika ada perubahan JS/CSS)
npm install
npm run dev
```

3. Struktur proyek & arsitektur
Sistem menggunakan arsitektur MVC khas Laravel dengan lapisan dan komponen berikut:

- Entry points:
  - public/index.php — entry HTTP
  - artisan — CLI

- Bootstrap & konfigurasi:
  - bootstrap/app.php
  - config/*.php (app, database, queue, filesystems, dsb.)

- Routing:
  - routes/web.php — route web dan auth
  - routes/api.php — (jika ada API terpisah; periksa repo)

- Controllers (contoh penting):
  - app/Http/Controllers/Admin/IphController.php — pengelolaan IPH (CRUD, export)
  - app/Http/Controllers/ExportController.php — logika export
  - app/Http/Controllers/GrafikController.php — penyedia data untuk grafik frontend
  - app/Http/Controllers/Frontend/BerandaController.php — controller halaman publik
  - app/Http/Controllers/AuthController.php — otentikasi

- Models:
  - app/Models/IphMingguan.php
  - app/Models/IphBulanan.php
  - app/Models/SiteSetting.php
  - (model lain bila ada)

- Views:
  - resources/views/layouts/*.blade.php
  - resources/views/admin/*.blade.php
  - resources/views/frontend/*.blade.php
  - resources/views/auth/*.blade.php

- Import / Export:
  - app/Imports/IphMingguanImport.php
  - app/Exports/ArrayExport.php

- Helpers & util:
  - app/helpers.php — fungsi utilitas seperti formatPresisi

- Database migrations:
  - database/migrations/*create_iph_*.php

- Public vendor:
  - public/vendor/ckeditor (editor WYSIWYG jika digunakan)

Arsitektur ringkas:
- Presentation Layer: Blade + Vite-built assets + JS charting (frontend).
- Application Layer: Controller & Request validation (mengatur alur, validasi, otorisasi).
- Domain Layer: Eloquent Models + Business logic kecil (formating, helper).
- Infrastructure Layer: Database (migrations/seeders), Storage (file import/export), paket pihak ketiga (Maatwebsite/Excel).

4. Model data & migrasi (ringkasan tabel penting)
Periksa folder database/migrations. Tabel utama:
- iph_mingguan
  - kolom umum: id, komoditas, nilai_iphs (decimal), minggu_ke, tanggal_mulai, tanggal_selesai, created_at, updated_at
- iph_bulanan
  - kolom umum: id, komoditas, nilai_iph (decimal), tahun, bulan, created_at, updated_at
- site_settings
  - kolom: key, value untuk konfigurasi publik

Catatan: Periksa migrasi yang menyesuaikan presisi decimal (contoh update_decimal_presisi) untuk memastikan akurasi angka desimal.

5. Routes / Endpoint (ringkasan)
- GET / — Beranda frontend (BerandaController@index)
- GET /grafik — Halaman grafik; data via GrafikController (AJAX)
- /admin/* — Area admin untuk CRUD IPH (IphController)
- POST /import/iph-mingguan — Endpoint import Excel (IphMingguanImport dipakai)
- GET /export/* — Export data (ExportController) ke Excel/CSV

(Lihat routes/web.php untuk daftar lengkap dan nama route)

6. Alur use-case (deskriptif, tanpa gambar)

Use-case: Admin memasukkan data IPH mingguan (manual)
1. Admin login ke area /admin (AuthController).
2. Admin mengakses form input IPH mingguan (route ke IphController@create).
3. User mengisi form: komoditas, tanggal/minggu, nilai (format sesuai formatPresisi).
4. Form dikirim ke IphController@store → Request melakukan validasi.
5. Controller menyimpan data ke tabel iph_mingguan melalui model IphMingguan::create().
6. Setelah berhasil, redirect ke daftar/halaman detail dan menampilkan pesan sukses.

Use-case: Import data IPH mingguan dari Excel
1. Admin membuka halaman import.
2. Mengunggah file Excel (.xlsx/.xls).
3. File dikirim ke endpoint import yang menggunakan app/Imports/IphMingguanImport.php.
4. Importer membaca baris, mem-validate baris per baris, memetakan kolom ke atribut model.
5. Data sukses diinsert atau update (sesuai implementasi import).
6. Sistem menampilkan ringkasan hasil import (baris sukses, baris gagal + pesan error).

Use-case: Export data ke Excel/CSV
1. Admin memilih filter (perioda, komoditas).
2. Mengklik export yang memanggil ExportController.
3. Controller mengumpulkan data (Eloquent query), lalu membungkus ke ArrayExport atau menggunakan Maatwebsite\Excel untuk menghasilkan file yang diunduh.

Use-case: Pengguna publik melihat grafik IPH
1. Pengunjung membuka halaman grafik (frontend).
2. Halaman memanggil endpoint API (GrafikController) via AJAX untuk data agregat (mis. IPH per bulan/komoditas).
3. Backend mengeksekusi query untuk meng-agregasi nilai sesuai parameter (tahun/komoditas).
4. Backend mengembalikan JSON terstruktur.
5. Frontend JS mengambil JSON dan menggambar chart (Chart.js / library serupa).

Sequence (deskriptif) contoh: Input manual IPH → tampil di grafik publik
- Admin → POST form → IphController@store → Model menyimpan ke DB → Event (opsional) / cache invalidation → Frontend AJAX (GrafikController) mengambil data baru → Chart memperbarui tampilan pengguna.

7. Fitur penting & file terkait (quick map)
- Otentikasi: routes/web.php + AuthController + views/auth/*.blade.php
- Dashboard Admin: resources/views/admin/dashboard.blade.php + Admin controllers
- CRUD IPH: app/Http/Controllers/Admin/IphController.php + views/admin/*
- Import Excel: app/Imports/IphMingguanImport.php
- Export Excel: app/Http/Controllers/ExportController.php + app/Exports/ArrayExport.php
- Grafik: app/Http/Controllers/GrafikController.php + resources/views/frontend/grafik.blade.php
- Helpers: app/helpers.php (formatPresisi)
- Seeder sample: database/seeders/IphMingguanSeeder.php, IphBulananSeeder.php, SiteSettingSeeder.php

8. Testing, seeding & quality checks
- PHPUnit config: phpunit.xml  
- Jalankan test: php artisan test atau vendor/bin/phpunit  
- Seeder: php artisan db:seed --class=IphMingguanSeeder (cek nama kelas seeder)
- Static analysis / linting: (opsional) gunakan PHPStan / Psalm dan phpcs

9. Deployment & environment
- File .env: atur DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_ENV, APP_URL, QUEUE_DRIVER jika perlu.
- Production steps umum:
  1. composer install --no-dev --optimize-autoloader
  2. npm install && npm run build
  3. php artisan migrate --force
  4. php artisan config:cache && php artisan route:cache && php artisan view:cache
  5. Setup supervisor (jika queue) dan cron (schedule)
  6. Pastikan permissions storage/ dan bootstrap/cache/ benar

10. Keamanan & best practices
- Validasi input di FormRequest / Controller sebelum menyimpan/import.
- Batasi ukuran upload file di php.ini / nginx config.
- Hindari menaruh credentials di repo. Gunakan secret manager di production.
- Gunakan prepared statements (Eloquent sudah menangani) dan sanitasi data yang akan ditampilkan.
- Terapkan rate limiting pada endpoint yang sensitif (login, import).
- Terapkan HTTPS, HSTS, header keamanan (CSP, X-Frame-Options, X-Content-Type-Options).
- Backup DB reguler; simpan export penting di storage yang aman.

11. Cara kontribusi
- Fork → Buat branch fitur/bugfix → Commit dengan pesan jelas → Buka Pull Request dengan deskripsi perubahan dan langkah verifikasi.
- Jalankan test suite sebelum PR.
- Sertakan migration/seed jika model/tabel baru diperlukan.

Lampiran: Perintah pemeriksaan cepat file penting
- Lihat daftar route:
```bash
php artisan route:list
```
- Lihat migration yang tersedia:
```bash
ls database/migrations | sort
```
- Jalankan analisa dependensi:
```bash
composer show -i
```

File & path referensi penting (cek di repo)
- config/app.php
- config/database.php
- routes/web.php
- app/Http/Controllers/Admin/IphController.php
- app/Http/Controllers/ExportController.php
- app/Http/Controllers/GrafikController.php
- app/Imports/IphMingguanImport.php
- app/Exports/ArrayExport.php
- app/helpers.php
- resources/views/admin/*.blade.php
- resources/views/frontend/*.blade.php
- database/migrations/*create_iph*.php
- database/seeders/*.php

Jika ingin dokumentasi lebih rinci per bagian berikut, pilih salah satu:
- A: Dokumentasi endpoint lengkap (parameter, response, contoh) untuk API/grafik/export.
- B: Diagram sequence use-case lebih terperinci + pseudo-code langkah backend.
- C: Dokumentasi model & skema tabel lengkap (kolom, tipe, nullable, index).
- D: Review keamanan + checklist per file (validator, upload, SQL, XSS).

Pilih A/B/C/D agar dokumentasi dilengkapi sesuai kebutuhan.
