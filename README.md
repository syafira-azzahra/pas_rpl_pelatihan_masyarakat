# PelatihanKu — Sistem Pendaftaran Pelatihan Masyarakat

Aplikasi web berbasis arsitektur *3-tier* (HTML/CSS/JS, PHP, MySQL) untuk mengelola pendaftaran pelatihan masyarakat, validasi kuota otomatis, verifikasi peserta, presensi, dan rekapitulasi laporan secara terpusat.

- **Nama:** Syafira Az-Zahra
- **NPM:** 24400304013 (Proyek 13 — Tema 3)
- **Mata Kuliah:** Rekayasa Perangkat Lunak (Semester 5)
- **Program Studi:** Teknik Komputer, Fakultas Teknik, Universitas Borneo Tarakan

## Teknologi yang Digunakan
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP (Apache via Laragon 5)
- **Database:** MySQL (`db_pelatihan_masyarakat`)

## Cara Menjalankan di Lokal (Laragon)
1. Salin folder source code ke direktori `C:\laragon\www\pelatihanku`.
2. Jalankan **Laragon** dan klik **Start All** (Apache & MySQL aktif).
3. Buka **HeidiSQL / phpMyAdmin**, buat database baru bernama `db_pelatihan_masyarakat`, lalu impor file `.sql` dari folder `04_PRODUK_SOURCE/`.
4. Buka browser dan akses `http://localhost/pelatihanku`.

## Akun Uji Coba
- **Admin:** *(isi email/username & password admin)*
- **Panitia:** *(isi email/username & password panitia)*
- **Peserta:** *(bisa daftar akun baru langsung dari halaman registrasi)*

## Struktur Folder Pengumpulan
- `01_LAPORAN/` — Laporan PAS RPL lengkap (PDF)
- `02_REQUIREMENT/` — Analisis kebutuhan (`FR` & `NFR`)
- `03_UML_ARSITEKTUR/` — Diagram UML & Arsitektur (`draw.io` / PNG)
- `04_PRODUK_SOURCE/` — Source code aplikasi & file database `.sql`
- `05_TEST_EVIDENCE/` — 8 bukti screenshot pengujian (`TC-01` s.d. `TC-08`)
- `06_RISK_MAINTENANCE/` — *Risk Register* & *Change Request* (`CR-01`)
- `07_GIT_EVIDENCE/` — Bukti screenshot Git & GitHub
- `08_PRESENTASI/` — Slide presentasi (PDF) & tautan video demo
- `09_REFLEKSI/` — Refleksi individu (PDF)

## Tautan Video Demonstrasi
- *(tempel link YouTube Unlisted / Google Drive di sini setelah diunggah)*