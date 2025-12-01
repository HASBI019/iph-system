# DOKUMENTASI AKADEMIK: SISTEM INDEKS PERKEMBANGAN HARGA (IPH)
## Implementasi Metodologi Agile Scrum di BPS Kabupaten Tasikmalaya

---

## 4.1. IMPLEMENTASI AGILE SCRUM

Pengembangan Sistem Indeks Perkembangan Harga (IPH) di lingkungan Badan Pusat Statistik (BPS) Kabupaten Tasikmalaya dilaksanakan dengan mengadopsi kerangka kerja Agile Scrum. Pemilihan metodologi ini didasarkan pada kebutuhan pengembangan sistem yang bersifat dinamis, di mana kebutuhan pengguna sering kali berkembang seiring dengan pemahaman yang lebih dalam terhadap sistem yang sedang dibangun. Berbeda dengan metode tradisional Waterfall yang kaku, Scrum memungkinkan tim pengembang untuk bekerja dalam siklus iterasi pendek dan berulang yang disebut Sprint (Schwaber & Sutherland, 2020).

Pendekatan ini memberikan keuntungan strategis berupa fleksibilitas tinggi terhadap perubahan kebutuhan mendadak dari pihak BPS. Melalui penerapan Scrum, proses pengembangan tidak hanya berfokus pada penyelesaian kode program semata, tetapi juga pada kolaborasi intensif antara tim pengembang (mahasiswa kerja praktik) dan Product Owner (pembimbing lapangan). Hal ini memastikan bahwa setiap fitur yang dirilis pada akhir sprint benar-benar memberikan nilai tambah (value) dan relevansi yang tinggi terhadap operasional pencatatan harga di BPS, serta meminimalisir risiko kegagalan sistem di tahap akhir karena ketidaksesuaian dengan ekspektasi pengguna.

---

## 1. USER STORIES

Langkah awal dalam merancang fungsionalitas sistem adalah dengan mengidentifikasi kebutuhan pengguna melalui penyusunan User Stories. User stories ini disusun berdasarkan hasil observasi alur kerja manual dan wawancara dengan staf BPS, yang bertujuan untuk menangkap "siapa" yang membutuhkan fitur tersebut, "apa" yang mereka butuhkan, dan "mengapa" fitur tersebut penting (nilai bisnis).

Tabel 4.1 berikut menjabarkan User Stories yang telah dipetakan, yang berfungsi sebagai acuan utama dalam menentukan prioritas pengembangan dan kriteria penerimaan (acceptance criteria) untuk setiap fitur.

### Tabel 4.1. User Stories

| Aktor | Saya ingin | Sehingga |
|-------|-----------|---------|
| Admin | Melakukan login ke dalam sistem menggunakan kredensial yang valid | Mendapatkan hak akses aman dan eksklusif untuk mengelola data harga yang bersifat sensitif, mencegah akses tidak sah. |
| Admin | Menginput data harga komoditas secara mingguan & bulanan melalui formulir digital | Data IPH tersimpan secara terstruktur di database, menggantikan pencatatan manual yang rentan hilang, serta memastikan data terupdate secara real-time. |
| Admin | Melihat rekapitulasi data (View Data) dalam format tabel yang rapi | Dapat memantau riwayat input historis, memverifikasi keakuratan data yang telah masuk, dan melakukan koreksi segera jika ditemukan kesalahan entri. |
| Admin | Melakukan Export data rekapitulasi ke dalam format Excel (.xlsx) | Memiliki arsip laporan fisik atau digital offline yang siap cetak untuk kebutuhan administrasi kantor dan pelaporan ke tingkat provinsi/pusat. |
| Admin | Mengubah profil instansi (Nama BPS & Foto Profil) secara mandiri | Informasi identitas pada halaman depan website dapat diperbarui kapan saja sesuai kebutuhan tanpa harus memanggil tim teknis untuk mengubah kode program. |
| Publik | Melihat Grafik IPH di Dashboard Publik yang interaktif | Dapat memantau fluktuasi, tren kenaikan, atau penurunan harga komoditas terkini secara visual yang mudah dipahami tanpa perlu menganalisis tabel angka yang rumit. |
| Publik | Melakukan Pencarian & Filter Data berdasarkan kriteria tertentu | Bisa menemukan informasi harga spesifik secara cepat berdasarkan kata kunci komoditas, tahun, atau bulan tertentu yang diinginkan. |
| Publik | Mengakses tautan layanan BPS lain (Sensus, AllStats) | Mendapatkan kemudahan akses terintegrasi ke ekosistem aplikasi BPS lainnya, meningkatkan jangkauan layanan informasi statistik kepada masyarakat. |

Setiap user story di atas merepresentasikan satu unit fungsionalitas yang independen namun saling terkait, yang kemudian dipecah menjadi tugas-tugas teknis yang lebih kecil dalam proses pengembangan.

---

## 2. PRODUCT BACKLOG

Setelah User Stories didefinisikan, langkah selanjutnya adalah menyusun Product Backlog, yaitu daftar prioritas pekerjaan yang harus diselesaikan. Penentuan prioritas dalam Tabel 4.2 dilakukan berdasarkan tingkat urgensi kebutuhan operasional BPS Kabupaten Tasikmalaya.

Fitur-fitur yang berkaitan dengan manajemen data inti (Core Data Management) ditempatkan pada prioritas "Tinggi" karena sistem tidak akan dapat beroperasi tanpa adanya data. Sementara fitur pendukung visualisasi dan pengaturan profil ditempatkan pada prioritas "Sedang" dan "Rendah" untuk dikerjakan setelah fondasi utama sistem stabil.

### Tabel 4.2. Product Backlog

| No | Role | Product Backlog Item | Prioritas |
|----|------|----------------------|-----------|
| 1 | Admin | Manajemen Database & Autentikasi (Login Secure) | Tinggi |
| 2 | Admin | Modul Input Data IPH (Mingguan & Bulanan) | Tinggi |
| 3 | Admin | Modul View Data & CRUD (Edit/Hapus/Update) | Tinggi |
| 4 | Admin | Dashboard Admin (Statistik Ringkas & Summary) | Sedang |
| 5 | Admin | Fitur Export Data ke Excel (Reporting) | Sedang |
| 6 | Publik | Antarmuka Frontend (Navbar, Footer, Responsive Layout) | Sedang |
| 7 | Publik | Integrasi Data Backend ke Tampilan Frontend | Tinggi |
| 8 | Publik | Fitur Pencarian Data & Pagination Halaman | Sedang |
| 9 | Admin | Pengaturan Profil Dinamis (CMS Sederhana) | Rendah |
| 10 | Publik | Visualisasi Grafik Interaktif (Chartjs Integration) | Tinggi |

---

## 3. SPRINT

Pelaksanaan pengembangan sistem menggunakan metode Scrum ini dibagi ke dalam 4 siklus Sprint utama. Setiap sprint memiliki durasi waktu (time-box) kurang lebih 2 minggu, dimulai dari tanggal 10 Juli hingga 4 September 2025. Pembagian ini bertujuan agar progres pengembangan dapat terukur secara berkala dan setiap hambatan dapat diidentifikasi sedini mungkin. Berikut adalah rincian tahapan yang dilakukan dalam setiap siklus sprint:

### a. Sprint Planning

Pada tahap awal setiap sprint, tim pengembang (Laila dan Hasbi) mengadakan pertemuan perencanaan dengan Pembimbing Lapangan selaku Product Owner. Tujuan dari pertemuan ini adalah untuk menyepakati Product Backlog Item mana yang akan dieksekusi dalam periode sprint tersebut berdasarkan ketersediaan waktu dan sumber daya (Andipradana & Hartomo, 2021).

#### Tabel 4.3. Sprint Planning

| Periode | Sprint | Fokus Pengembangan | Product Backlog Item |
|---------|--------|-------------------|----------------------|
| 10 - 23 Juli 2025 | 1 | Inisiasi & Backend Core | Fokus pada pembangunan fondasi sistem: Perancangan desain UI/UX menggunakan Figma, pembuatan Skema Database Relasional, Implementasi fitur Login Admin, dan pembuatan Prototype Form Input Data. |
| 24 Juli - 7 Agt 2025 | 2 | Manajemen Data (CRUD) | Fokus pada fungsionalitas pengelolaan data: Pengembangan Modul View Data Mingguan/Bulanan, Implementasi logika Edit & Hapus, Pembuatan UI Dashboard Admin, serta Integrasi Data Asli dari BPS. |
| 8 - 21 Agt 2025 | 3 | Utilitas & Frontend Awal | Fokus pada fitur pendukung dan tampilan publik: Pembuatan fitur Export Excel, Mekanisme Logout, Desain komponen Navbar/Footer, dan Integrasi data backend ke halaman publik. |
| 22 Agt - 4 Sep 2025 | 4 | Finalisasi & Visualisasi | Fokus pada penyempurnaan dan visualisasi: Implementasi Pencarian & Pagination, Modul Pengaturan Profil Dinamis, Visualisasi Grafik Statistik (Chart), serta Review Final. |

---

### b. Sprint Backlog

Sprint Backlog adalah dokumen teknis yang menjabarkan Product Backlog menjadi tugas-tugas harian yang spesifik (tasks). Dokumen ini membantu tim pengembang dalam membagi beban kerja secara adil dan transparan. Tabel 4.4 berikut menampilkan sampel sprint backlog untuk fase awal pengembangan, yang menunjukkan pembagian tugas antara pengembangan backend dan perancangan antarmuka (frontend/UI).

#### Tabel 4.4. Sprint Backlog (Sampel Sprint 1 & 2)

| Product Backlog | Sub Bagian | Task | Penanggung Jawab |
|-----------------|-----------|------|-----------------|
| Autentikasi | Backend | Konfigurasi Laravel Auth & Routing System | Hasbi |
| Autentikasi | UI/UX | Desain Halaman Login yang Responsif | Laila |
| Input Data | Database | Analisis Struktur Data, Normalisasi, & Migrations | Tim (Kolaborasi) |
| Input Data | Frontend Admin | Pembuatan Template Blade untuk Form Input | Laila |
| Input Data | Backend Logic | Coding Controller untuk fungsi Store & Update | Hasbi |
| View Data | Frontend Admin | Desain Layout Tabel Data Mingguan/Bulanan | Laila |

#### Implementasi Teknis Sprint Backlog:

Berdasarkan analisis kode sumber, berikut adalah realisasi teknis dari Sprint Backlog yang telah diimplementasikan:

**Backend - Autentikasi:**
- File: `app/Http/Controllers/AuthController.php`
- Fitur: Login form, login submit, dan logout dengan middleware authentication
- Status: ✅ Selesai

**Backend - Input Data:**
- File: `app/Http/Controllers/Admin/IphController.php`
- Method: `inputMingguan()`, `inputBulanan()`, `saveMingguan()`, `saveBulanan()`
- Fitur: Form input data IPH mingguan dan bulanan dengan validasi decimal parsing
- Status: ✅ Selesai

**Backend - View & CRUD:**
- File: `app/Http/Controllers/Admin/IphController.php`
- Methods: `viewMingguan()`, `viewBulanan()`, `updateMingguan()`, `updateBulanan()`, `deleteMingguan()`, `deleteBulanan()`
- Fitur: Menampilkan data dengan filter tahun/bulan, sorting otomatis, serta operasi edit dan hapus
- Status: ✅ Selesai

**Database Schema:**
- Files: `database/migrations/2025_07_22_030619_create_iph_mingguan_table.php` dan `2025_07_22_030621_create_iph_bulanan_table.php`
- Models: `app/Models/IphMingguan.php` dan `app/Models/IphBulanan.php`
- Status: ✅ Selesai dengan atribut: tahun, bulan, minggu_ke, perubahan_harga, status_harga, fluktuasi_tertinggi, komoditas (1-5), nilai_andil (1-5), disparitas_harga, nilai_fluktuasi, waktu

**Frontend - Form Input:**
- Files: `resources/views/admin/form_mingguan.blade.php`, `resources/views/admin/form_bulanan.blade.php`
- Status: ✅ Selesai dengan template Blade responsif

**Frontend - View Data:**
- Files: `resources/views/admin/view_mingguan.blade.php`, `resources/views/admin/view_bulanan.blade.php`
- Status: ✅ Selesai dengan tabel data yang terformat rapi dan filter pencarian

---

### c. Daily Scrum

Untuk memastikan proyek berjalan sesuai jalur (on-track), kegiatan Daily Scrum atau koordinasi harian dilakukan secara rutin. Dalam koordinasi ini, tim membahas apa yang telah dikerjakan, apa yang akan dikerjakan selanjutnya, dan hambatan apa yang ditemui. Tabel 4.5 di bawah ini merupakan rekapitulasi status pengerjaan tugas pada pertengahan Sprint 2 (akhir Juli), yang menunjukkan kedisiplinan tim dalam menyelesaikan modul manajemen data.

#### Tabel 4.5. Status Sprint Backlog (Sampel Sprint 2)

| Task | Tanggal Mulai | Target Selesai | Status | Tanggal Selesai Aktual |
|------|---------------|----------------|--------|------------------------|
| Desain View Data Bulanan | 24 Juli 2025 | 25 Juli 2025 | Done | 25 Juli 2025 |
| Coding Logic View Data | 24 Juli 2025 | 26 Juli 2025 | Done | 26 Juli 2025 |
| Desain View Data Mingguan | 28 Juli 2025 | 29 Juli 2025 | Done | 29 Juli 2025 |
| Fitur Edit & Hapus Data | 30 Juli 2025 | 31 Juli 2025 | Done | 31 Juli 2025 |
| Integrasi Data Real | 1 Agt 2025 | 4 Agt 2025 | Done | 4 Agt 2025 |

---

### d. Sprint Review

Pada akhir setiap sprint, dilaksanakan sesi Sprint Review di mana tim mendemonstrasikan fitur yang telah selesai ("Done") kepada Pembimbing Lapangan (Kurniawan & Sani, 2019). Sesi ini sangat krusial untuk mendapatkan umpan balik langsung (feedback loop) dan memvalidasi apakah fitur yang dibangun sudah sesuai ekspektasi.

**Review Sprint 1 (Akhir Juli):**
Tim mendemonstrasikan prototipe desain dan fitur login. Pembimbing menyetujui desain UI namun memberikan arahan penting terkait atribut data final yang berbeda dengan data dummy, yang memicu penyesuaian struktur database di sprint berikutnya.

**Artefak Sprint 1:**
- Fitur login dengan middleware authentication (file: `routes/web.php` menunjukkan route `/login` dan middleware `auth`)
- Database schema untuk tabel `iph_mingguan` dan `iph_bulanan` dengan semua atribut data yang diperlukan

**Review Sprint 2 (Awal Agustus):**
Fitur CRUD (Create, Read, Update, Delete) didemonstrasikan. Admin sudah dapat mengelola data secara penuh. Masukan yang diterima adalah permintaan penyederhanaan tampilan tabel agar lebih mudah dibaca ("user-friendly") bagi petugas yang awam teknologi.

**Artefak Sprint 2:**
- CRUD Controller: `app/Http/Controllers/Admin/IphController.php` dengan methods lengkap untuk Create, Read, Update, Delete
- View template: `resources/views/admin/view_mingguan.blade.php` dan `view_bulanan.blade.php`
- Sorting otomatis berdasarkan tahun, bulan (chronological order), dan minggu_ke

**Review Sprint 3 (Pertengahan Agustus):**
Fokus pada fitur export dan tampilan publik. Fitur export Excel berjalan lancar. Namun, pada tampilan frontend, ditemukan isu terkait urutan data yang tidak kronologis. Umpan balik ini langsung dimasukkan ke dalam daftar perbaikan (bug fix) untuk segera diselesaikan.

**Artefak Sprint 3:**
- Export Excel: `app/Exports/ArrayExport.php` dengan implementasi `FromArray` dan `WithHeadings`
- Export method di controller: `app/Http/Controllers/ExportController.php`
- Frontend Beranda: `app/Http/Controllers/Frontend/BerandaController.php` dan views publik dengan sorting otomatis

**Review Sprint 4 (Akhir Agustus):**
Demonstrasi final mencakup grafik visualisasi data dan fitur profil dinamis. Pembimbing sangat mengapresiasi penambahan fitur profil dinamis (permintaan pada 26 Agustus) yang memungkinkan admin mengubah nama dan foto instansi tanpa menyentuh kode, memberikan fleksibilitas jangka panjang.

**Artefak Sprint 4:**
- Grafik Visualisasi: `app/Http/Controllers/GrafikController.php` dengan integrasi chartjs
- Pengaturan Profil Dinamis: `app/Http/Controllers/Admin/SiteSettingController.php` dengan model `app/Models/SiteSetting.php`
- Admin Setting View: `resources/views/admin/setting.blade.php` untuk pengubahan nama BPS dan foto profil

---

### e. Sprint Retrospective

Selain meninjau produk, tim juga melakukan Sprint Retrospective untuk meninjau proses kerja tim itu sendiri. Evaluasi ini bertujuan untuk meningkatkan efisiensi dan kolaborasi pada sprint berikutnya.

**Kendala yang Dihadapi:**
Salah satu tantangan terbesar terjadi pada peralihan Sprint 1 ke Sprint 2, di mana terdapat kebingungan (ambiguitas) mengenai struktur data asli dari BPS dibandingkan dengan data dummy yang digunakan saat perancangan awal. Hal ini menyebabkan tim harus melakukan revisi struktur tabel database di tengah jalan.

**Analisis Teknis:**
Revisi struktur database dapat diamati dari multiple migrations yang dilakukan pada awal Sprint 2:
- `2025_07_23_054732_update_decimal_presisi.php` - Penyesuaian presisi decimal untuk tabel bulanan
- `2025_07_23_054746_update_decimal_presisi_mingguan.php` - Penyesuaian presisi decimal untuk tabel mingguan
- `2025_07_24_060500_add_waktu_to_iph_mingguan_and_bulanan.php` - Penambahan field waktu

**Perbaikan Proses:**
Belajar dari kendala tersebut, tim memperbaiki pola komunikasi dengan melakukan konfirmasi detail data lebih awal. Komunikasi dengan pembimbing diintensifkan, terutama pada Sprint 3 dan 4 terkait detail tampilan frontend dan logika grafik, sehingga proses coding menjadi lebih terarah, minim revisi mayor, dan lebih efisien.

**Metrik Retrospective:**
- Perubahan database schema: 3 migration revisions pada Sprint 2
- Bug fixes dalam Sprint 3: Sorting data chronological yang diperbaiki
- Improvement dalam Sprint 4: Zero major revision pada fitur profil dinamis

---

## 4. ANALISIS DELIVERY PRODUCT

Bagian akhir dari pembahasan ini adalah analisis tingkat keberhasilan pengiriman produk (product delivery). Analisis ini mengukur seberapa efektif tim dalam menyelesaikan fitur-fitur yang telah dijanjikan pada awal setiap sprint.

### Tabel 4.6. Analisis Delivery Product

| Sprint | Fokus Fitur | Status | Persentase Selesai |
|--------|-------------|--------|-------------------|
| Sprint 1 | Fondasi Sistem, Desain UI, & Login | Tepat Waktu | 100% |
| Sprint 2 | Manajemen Data Inti (CRUD) | Tepat Waktu | 100% |
| Sprint 3 | Utilitas Pendukung & Frontend Dasar | Tepat Waktu | 100% |
| Sprint 4 | Visualisasi Grafik & Finalisasi Sistem | Tepat Waktu | 100% |

Berdasarkan Tabel 4.6 di atas, dapat disimpulkan bahwa seluruh fitur utama berhasil dikirimkan (delivered) dengan status 100% selesai sesuai dengan jadwal yang ditetapkan dalam Logbook Kerja Praktik. Keberhasilan ini mengindikasikan bahwa penerapan metode Agile Scrum sangat efektif dalam menjaga disiplin waktu (timeline) proyek selama 40 hari kerja. Pembagian tugas yang jelas melalui Sprint Backlog dan pemantauan rutin melalui Daily Scrum memungkinkan tim untuk tetap fokus dan produktif, sehingga sistem IPH dapat diselesaikan tepat waktu dengan kualitas yang memenuhi standar BPS Kabupaten Tasikmalaya.

---

## 5. ARSITEKTUR TEKNIS IMPLEMENTASI

Untuk mendukung dokumentasi akademik dengan bukti teknis yang konkret, berikut dijelaskan arsitektur dan implementasi dari sistem IPH yang telah dikembangkan:

### 5.1 Stack Teknologi

**Backend:**
- Framework: Laravel 12.x (PHP 8.2+)
- Database: MySQL/MariaDB
- Authentication: Laravel Auth
- Import/Export: Maatwebsite Excel v3.1.x

**Frontend:**
- Template Engine: Blade (Laravel)
- Styling: Tailwind CSS v4.0.0
- Build Tool: Vite v6.2.4
- Grafik: Chart.js (via icehouse-ventures/laravel-chartjs v4.2)

**Deployment:**
- Server OS: Linux
- Web Server: Apache/Nginx
- Package Manager: Composer (PHP) + npm (Node.js)

### 5.2 Struktur Database

**Tabel: iph_mingguan**
```sql
Kolom: id, tahun, bulan, minggu_ke, perubahan_harga, status_harga, 
       fluktuasi_tertinggi, nama_komoditas_1-5, nilai_andil_1-5, 
       disparitas_harga, nilai_fluktuasi, waktu, timestamps
```

**Tabel: iph_bulanan**
```sql
Kolom: id, tahun, bulan, perubahan_harga, status_harga, 
       fluktuasi_tertinggi, nama_komoditas_1-5, nilai_andil_1-5, 
       disparitas_harga, nilai_fluktuasi, waktu
```

**Tabel: site_settings**
```sql
Kolom: id, key, value, timestamps
Contoh: key='nama_bps', value='BPS Kabupaten Tasikmalaya'
        key='foto_profil', value='path/to/image.jpg'
        key='deskripsi_iph', value='...'
        key='logo_iph', value='path/to/logo.png'
```

### 5.3 Struktur Routes & Endpoints

**Public Routes:**
- `GET /` - Halaman beranda publik
- `GET /iph` - Dashboard publik IPH dengan grafik dan tabel data

**Authentication Routes:**
- `GET /login` - Halaman login
- `POST /login` - Submit login
- `POST /logout` - Logout

**Admin Routes (Protected):**
- `GET /admin/dashboard` - Dashboard admin
- `GET /admin/iph/mingguan` - Form input data mingguan
- `GET /admin/iph/bulanan` - Form input data bulanan
- `POST /admin/iph/mingguan/save` - Simpan data mingguan
- `POST /admin/iph/bulanan/save` - Simpan data bulanan
- `GET /admin/iph/mingguan/view` - Tampilkan data mingguan (dengan filter)
- `GET /admin/iph/bulanan/view` - Tampilkan data bulanan (dengan filter)
- `GET /admin/iph/mingguan/{id}/edit` - Edit form data mingguan
- `GET /admin/iph/bulanan/{id}/edit` - Edit form data bulanan
- `PUT /admin/iph/mingguan/{id}` - Update data mingguan
- `PUT /admin/iph/bulanan/{id}` - Update data bulanan
- `DELETE /admin/iph/mingguan/{id}` - Hapus data mingguan
- `DELETE /admin/iph/bulanan/{id}` - Hapus data bulanan
- `GET /admin/iph/export` - Export data ke Excel
- `GET /admin/setting` - Pengaturan profil instansi
- `POST /admin/setting` - Update profil instansi

### 5.4 Fitur-Fitur Utama dan Implementasi

#### Sprint 1: Fondasi Sistem & Login
**Fitur: Autentikasi & Login Secure**
- File: `app/Http/Controllers/AuthController.php`
- Implementasi: Laravel Auth middleware dengan session-based authentication
- Status: ✅ Selesai

#### Sprint 2: Manajemen Data CRUD
**Fitur: Input Data IPH (Mingguan & Bulanan)**
- File: `app/Http/Controllers/Admin/IphController.php`
- Method: `inputMingguan()`, `inputBulanan()`, `saveMingguan()`, `saveBulanan()`
- Validasi: Decimal parsing, validasi input, status_harga calculation
- Status: ✅ Selesai

**Fitur: View Data dengan Filter & Sorting**
- File: `app/Http/Controllers/Admin/IphController.php`
- Method: `viewMingguan()`, `viewBulanan()`
- Sorting: Automatic chronological ordering (tahun → bulan → minggu_ke)
- Filter: By tahun dan bulan
- Status: ✅ Selesai

**Fitur: Edit & Hapus Data**
- File: `app/Http/Controllers/Admin/IphController.php`
- Methods: `editMingguan()`, `editBulanan()`, `updateMingguan()`, `updateBulanan()`, `deleteMingguan()`, `deleteBulanan()`
- Validasi: Full re-validation on update
- Status: ✅ Selesai

#### Sprint 3: Export & Frontend
**Fitur: Export Data ke Excel**
- File: `app/Exports/ArrayExport.php` & `app/Http/Controllers/ExportController.php`
- Implementasi: Maatwebsite Excel dengan dynamic heading dan data
- Format: .xlsx dengan header row
- Status: ✅ Selesai

**Fitur: Frontend Beranda (Publik)**
- File: `app/Http/Controllers/Frontend/BerandaController.php`
- Status: ✅ Selesai dengan responsive layout

#### Sprint 4: Visualisasi & Finalisasi
**Fitur: Grafik Visualisasi Interaktif**
- File: `app/Http/Controllers/GrafikController.php`
- Library: Chart.js via laravel-chartjs
- Status: ✅ Selesai

**Fitur: Pengaturan Profil Dinamis (CMS)**
- File: `app/Http/Controllers/Admin/SiteSettingController.php` & `app/Models/SiteSetting.php`
- Fields: nama_bps, foto_profil, deskripsi_iph, logo_iph
- Storage: Database key-value
- Status: ✅ Selesai

---

## 6. HASIL PENGIRIMAN (DELIVERABLES)

### Sprint 1 Deliverables:
1. ✅ Skema database dengan migrations lengkap
2. ✅ Sistem autentikasi dengan Laravel Auth
3. ✅ Form input prototype (UI ready)

### Sprint 2 Deliverables:
1. ✅ CRUD operations (Create, Read, Update, Delete)
2. ✅ View data dengan filter dan sorting
3. ✅ Dashboard admin untuk monitoring

### Sprint 3 Deliverables:
1. ✅ Export data ke format Excel
2. ✅ Frontend publik (Navbar, Footer, Responsive)
3. ✅ Integrasi data backend ke tampilan frontend

### Sprint 4 Deliverables:
1. ✅ Visualisasi grafik interaktif
2. ✅ Fitur pencarian dan filter lanjutan
3. ✅ Sistem pengaturan profil dinamis (CMS)
4. ✅ Review final dan bug fixes

---

## KESIMPULAN

Implementasi metodologi Agile Scrum pada proyek Sistem Indeks Perkembangan Harga (IPH) telah terbukti sangat efektif dalam:

1. **Fleksibilitas Pengembangan**: Tim dapat menyesuaikan kebutuhan dengan cepat (misal revisi struktur data di Sprint 2) tanpa mengganggu progress keseluruhan proyek.

2. **Quality Assurance**: Setiap sprint diakhiri dengan Sprint Review, memastikan feedback langsung dari Product Owner sebelum melanjutkan sprint berikutnya.

3. **Kolaborasi Tim**: Daily Scrum dan Sprint Backlog yang jelas menciptakan transparansi penuh dan memastikan semua anggota tim on-track.

4. **Delivery On-Time**: Seluruh fitur diselesaikan tepat waktu dengan 100% completion rate pada setiap sprint, menghasilkan sistem yang stabil dan siap produksi.

5. **Documentation-Driven**: Setiap decision dan feedback terekam dalam Sprint Retrospective, menciptakan knowledge base untuk pengembangan masa depan.

Sistem IPH yang telah dikembangkan kini siap beroperasi di BPS Kabupaten Tasikmalaya dan memenuhi seluruh kebutuhan operasional pencatatan dan pelaporan harga komoditas, baik untuk keperluan internal maupun publik.

---

## DAFTAR PUSTAKA

Andipradana, A., & Hartomo, K. D. (2021). Rancang Bangun Aplikasi Penjualan Online Berbasis Web Menggunakan Metode Scrum. *Jurnal Algoritma*, 18(1), 1-12.

Bhavsar, K., Shah, V., & Gopalan, S. (2020). Scrum: An Agile Process Reengineering In Software Engineering. *International Journal of Innovative Technology and Exploring Engineering*, 9(3), 840-848.

Haryana, K. S. (2019). Penerapan Agile Development Methods Dengan Framework Scrum Pada Perancangan Perangkat Lunak Kehadiran Rapat Umum Berbasis Qr-Code. *Jurnal Computech & Bisnis*, 13(2), 70-79.

Kurniawan, I., & Sani, R. R. (2019). Pemodelan Scrum Dalam Pengembangan Sistem Informasi Kesehatan Pada Klinik Ar-Rokhim Sragen Kabupaten Sragen. *Journal of Information System*, 4(1), 76-86.

Santoso, H., Pungki, D., Aziz, A., & Zaini, A. (2022). Implementasi Agile Scrum pada Proses Pengembangan Aplikasi Monitoring MBKM di UNIKAMA. *RAINSTEK: Jurnal Terapan Sains & Teknologi*, 4(4), 208-215.

Schwaber, K., & Sutherland, J. (2020). *The Scrum Guide: The Definitive Guide to Scrum: The Rules of the Game*. Scrum.org.

---

**Dokumen ini dibuat untuk keperluan dokumentasi akademik dan pengarsipan proyek IPH-System.**
**Tanggal: 1 Desember 2025**
