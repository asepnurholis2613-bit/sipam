# SIPAM - Sistem Informasi Pengaduan dan Aspirasi Masyarakat

Aplikasi web pelayanan publik berbasis **Laravel** dan **MySQL** yang dirancang untuk pemerintah kabupaten/kota dalam mengelola pengaduan fasilitas umum, keluhan masyarakat, serta aspirasi pembangunan daerah secara cepat, transparan, dan akuntabel.

Aplikasi ini dikembangkan untuk kebutuhan **Project Perkuliahan Pemrograman Web** dengan arsitektur yang rapi, mudah dipahami mahasiswa, dan siap dipresentasikan.

---

## 📌 1. Teknologi yang Digunakan

- **Backend**: Laravel 11 (PHP 8.2+)
- **Database**: MySQL / MariaDB (XAMPP) via Laravel Migration & Eloquent ORM
- **Frontend**: Laravel Blade Templating
- **Desain UI**: Bootstrap 5.3 + Bootstrap Icons
- **Visualisasi & Grafik**: Chart.js
- **Font**: Google Fonts (Poppins & Inter)
- **Arsitektur**: Model-View-Controller (MVC) murni tanpa framework frontend yang rumit (No React/Vue).

---

## 👥 2. Tiga (3) Role Pengguna

### 1. **Administrator**
- Login ke sistem.
- Memantau ringkasan statistik dan grafik pengaduan berbasis Chart.js.
- Melihat dan memfilter seluruh data pengaduan masyarakat se-daerah.
- Memverifikasi pengaduan masuk dan menentukan instansi serta petugas penanganan.
- Menolak pengaduan yang tidak memenuhi kriteria disertai alasan penolakan.
- Meminta informasi tambahan kepada pelapor.
- Mengelola data master instansi (Dinas PUPR, DLH, Dishub, Satpol PP, Dinkes, dll).
- Mengelola kategori pengaduan dan status keaktifan.
- Mengelola akun pengguna (Admin, Petugas, dan Masyarakat).
- Melihat dan mencetak laporan rekapitulasi data pengaduan dengan format resmi kop surat daerah.
- Meninjau dan memberikan tanggapan resmi terhadap aspirasi masyarakat.

### 2. **Petugas Teknis (Instansi OPD)**
- Login ke sistem.
- Melihat daftar pengaduan yang ditugaskan khusus kepadanya.
- Melihat rincian detail laporan, lokasi kejadian, dan bukti foto dari pelapor.
- Memberikan pesan tanggapan dan komunikasi langsung kepada pelapor.
- Memperbarui status penanganan (*Diproses*, *Menunggu Informasi*, *Selesai*).
- **Wajib** mengisi keterangan tindak lanjut pada setiap perubahan status.
- Mengunggah foto bukti pengerjaan/penyelesaian lapangan saat menyatakan pengaduan *Selesai*.

### 3. **Masyarakat (Pelapor)**
- Registrasi akun masyarakat mandiri (NIK 16 digit, Email, No. HP, Alamat).
- Login dan mengelola profil akun serta kata sandi.
- Mengirim pengaduan baru dengan nomor tiket otomatis: `SIPAM-2026-000001`.
- Mengunggah foto bukti kejadian (opsional).
- Mengirim aspirasi & usulan pembangunan daerah kepada dinas terkait.
- Melacak status perkembangan pengaduan secara real-time melalui nomor tiket (publik / akun).
- Melihat riwayat seluruh pengaduan dan aspirasi miliknya sendiri.
- Membaca tanggapan resmi petugas dan mengirim tanggapan balasan.

---

## 🚀 3. Fitur Utama Aplikasi

1. **Halaman Utama (Landing Page)**:
   - Identitas nama dan logo SIPAM.
   - Menu Beranda, Tentang, Cara Kerja, dan Lacak Pengaduan.
   - Headline utama: *"Suara Anda, Perubahan untuk Daerah Kita."*
   - Tombol cepat *Kirim Pengaduan* dan *Lacak Pengaduan*.
   - Counter statistik pengaduan real-time (Total, Diproses, Selesai, Total Aspirasi).
   - Penjelasan visual 4 langkah alur penanganan pengaduan.
   - Transparansi laporan pengaduan terbaru daerah.
2. **Formulir Pengaduan Terpadu**:
   - Judul laporan, pilihan kategori, tanggal kejadian, lokasi kejadian, deskripsi kronologi, dan unggah foto bukti.
   - Penomoran tiket otomatis unik berformat `SIPAM-TAHUN-NOMOR` (misal: `SIPAM-2026-000001`).
3. **Formulir Aspirasi Warga**:
   - Judul aspirasi, kategori bidang, instansi tujuan opsional, dan isi usulan.
   - Status peninjauan dan tanggapan resmi pemerintah daerah.
4. **Sistem Tracking Pengaduan Real-Time**:
   - Dapat dilacak oleh masyarakat umum hanya dengan memasukkan nomor tiket.
   - Menampilkan identitas pengaduan, status badge berwarna, instansi penanggung jawab, nama petugas teknis, kronologi riwayat perkembangan, tanggapan petugas, dan foto bukti penyelesaian.
5. **Aturan Status Pengaduan Terstruktur**:
   - `Menunggu Verifikasi` (Pengaduan baru diajukan).
   - `Diproses` (Telah diverifikasi admin dan ditugaskan ke petugas lapangan).
   - `Menunggu Informasi` (Memerlukan data tambahan dari pelapor).
   - `Selesai` (Penanganan lapangan rampung, **wajib** disertai keterangan penyelesaian tuntas dan bukti foto).
   - `Ditolak` (Pengaduan ditolak admin, **wajib** disertai alasan penolakan).
6. **Dashboard Interaktif Berdasarkan Role**:
   - **Dashboard Admin**: Kartu statistik, 2 grafik Chart.js (Donut Chart status & Bar Chart kategori), tabel pengaduan terbaru dengan fitur pencarian dan filter status.
   - **Dashboard Petugas**: Total ditugaskan, belum diproses, sedang diproses, selesai, dan tabel tugas pengaduan.
   - **Dashboard Masyarakat**: Total pengaduan saya, sedang diproses, selesai, riwayat aspirasi, dan tombol aksi cepat.
7. **Laporan & Rekapitulasi Data**:
   - Filter berdasarkan rentang tanggal kejadian, instansi, kategori, dan status.
   - Halaman pratinjau cetak (*Print Document*) resmi lengkap dengan kop instansi dan tanda tangan pengesahan.

---

## 🗄️ 4. Struktur Database MySQL

Database relasional dirancang menggunakan **Laravel Migration** dengan *foreign key constraints*:

1. `departments` (Data instansi / OPD penanggung jawab).
2. `categories` (Kategori pengaduan terhubung dengan instansi default).
3. `users` (Pengguna sistem: Admin, Petugas per dinas, dan Masyarakat ber-NIK).
4. `complaints` (Tabel utama pengaduan, nomor tiket, status, pelapor, dan petugas).
5. `complaint_histories` (Riwayat perkembangan log audit setiap perubahan status & tindak lanjut).
6. `complaint_responses` (Pesan tanggapan dan komunikasi dua arah petugas - masyarakat).
7. `aspirations` (Usulan dan aspirasi masyarakat kepada pemerintah daerah).

---

## 🔑 5. Akun Demo untuk Pengujian / Dosen Penguji

Tersedia akun demo yang telah terdaftar melalui database seeder:

| Role | Nama Pengguna | Alamat Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Administrator SIPAM | `admin@sipam.go.id` | `password` | Mengelola seluruh pengaduan & master data |
| **Petugas** | Budi Santoso, S.T. | `petugas@sipam.go.id` | `password` | Petugas Dinas Pekerjaan Umum (DPUPR) |
| **Petugas** | Siti Rahmawati, S.Si. | `petugas.dlh@sipam.go.id` | `password` | Petugas Dinas Lingkungan Hidup (DLH) |
| **Petugas** | Agus Pratama, S.Tr.Tra. | `petugas.dishub@sipam.go.id` | `password` | Petugas Dinas Perhubungan (DISHUB) |
| **Masyarakat** | Ahmad Hidayat | `masyarakat@sipam.go.id` | `password` | Warga masyarakat (KTP terverifikasi) |
| **Masyarakat** | Dewi Lestari | `dewi@gmail.com` | `password` | Warga masyarakat |

> 💡 **Fitur Cepat:** Pada halaman login, tersedia tombol **"Akun Demo Cepat"** untuk mengisi email dan kata sandi secara otomatis dalam 1 kali klik.

---

## ⚙️ 6. Cara Instalasi & Menjalankan Aplikasi

### Persyaratan Sistem:
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `fileinfo`, `gd`, `zip`, `mbstring` aktif)
- MySQL / MariaDB (XAMPP)
- Composer 2.x
- Web Browser (Chrome, Firefox, Edge)

### Langkah-langkah Instalasi:

1. **Clone Repository / Buka Folder Project**:
   ```bash
   cd c:/xampp/htdocs/SIPAM
   ```

2. **Install Dependensi Composer**:
   ```bash
   composer install
   ```

3. **Salin File Environment**:
   ```bash
   cp .env.example .env
   ```

4. **Konfigurasi Database di `.env`**:
   Pastikan pengaturan database di file `.env` mengarah ke MySQL lokal Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sipam
   DB_USERNAME=root
   DB_PASSWORD=
   DB_COLLATION=utf8mb4_unicode_ci
   ```

5. **Buat Database MySQL**:
   Buka phpMyAdmin (`http://localhost/phpmyadmin`) atau terminal MySQL, lalu buat database:
   ```sql
   CREATE DATABASE sipam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

7. **Jalankan Migrasi & Seeder Database**:
   ```bash
   php artisan migrate --seed
   ```
   *(Perintah ini akan membuat seluruh tabel dan mengisikan data master instansi, kategori, akun demo, serta contoh pengaduan).*

8. **Jalankan Server Aplikasi**:
   ```bash
   php artisan serve
   ```
   Buka browser dan akses aplikasi melalui:
   **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🧪 7. Pengujian Fitur (Testing)

Aplikasi telah dilengkapi unit & feature testing otomatis untuk memverifikasi keamanan hak akses role, alur pengaduan, nomor tiket otomatis, dan aturan penyelesaian:

```bash
php artisan test --filter=SipamTest
```

---

## 📁 8. Keamanan Aplikasi

- **Role-Based Access Control (RBAC)**: Middleware `RoleMiddleware` membatasi akses URL secara ketat sesuai role.
- **Isolasi Data Pengguna**: Warga masyarakat hanya dapat melihat pengaduan miliknya sendiri, dan petugas hanya dapat mengelola pengaduan yang ditugaskan kepadanya.
- **Password Hashing**: Menggunakan algoritma Bcrypt bawaan Laravel.
- **CSRF Protection**: Melindungi seluruh formulir dari serangan *Cross-Site Request Forgery*.
- **Validasi Input**: Validasi ketat format NIK (16 digit angka), ekstensi file gambar (JPG, PNG), dan ukuran maksimal berkas.

---

## 👨‍🎓 Project Perkuliahan
**Mata Kuliah**: Pemrograman Web / Rekayasa Perangkat Lunak  
**Aplikasi**: SIPAM (Sistem Informasi Pengaduan dan Aspirasi Masyarakat)  
**Tahun Akademik**: 2026
