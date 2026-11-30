# LaporHAM — Platform Pengaduan Pelanggaran HAM & Aspirasi Publik

**LaporHAM** adalah aplikasi web *civic-tech* berbasis **Laravel** dan **PostgreSQL** yang dirancang untuk memfasilitasi pelaporan dugaan pelanggaran Hak Asasi Manusia (HAM) serta aspirasi publik secara aman, terstruktur, dan akuntabel. Proyek ini dikembangkan dalam rangka pemenuhan Tugas Akhir / Ujian Akhir Semester (UAS) dengan mengangkat tema **Asta Cipta: Penguatan Ideologi Pancasila, Demokrasi, dan Hak Asasi Manusia (HAM)** serta menerapkan standar keamanan aplikasi web **OWASP Top 10:2025**.

---

## 1. Fitur Utama & Pemisahan Peran (*Separation of Duties*)

Aplikasi memisahkan hak akses dan alur kerja secara ketat antara **Warga Pelapor (`warga`)** dan **Admin Verifikator (`admin`)**:

* **Portal Publik & Informasi:** Halaman beranda informatif mengenai alur pengaduan, pilar Asta Cipta, serta jaminan kerahasiaan identitas pelapor.
* **Portal Warga Pelapor (`role: warga`):**
  * Registrasi & autentikasi dengan kebijakan kata sandi kuat dan indikator kekuatan sandi *real-time*.
  * Pengajuan laporan pengaduan lengkap dengan kategori kasus, kronologi kejadian, dan unggahan bukti pendukung (`JPG`, `JPEG`, `PNG`, `PDF` maks. 2 MB) ke penyimpanan privat.
  * Pelacakan status tiket secara real-time (`Menunggu`, `Diproses`, `Selesai`, `Ditolak`) beserta linimasa catatan tindak lanjut dari verifikator.
  * Manajemen profil, pembaruan kata sandi, dan penghapusan akun mandiri.
* **Workspace Admin Verifikator (`role: admin`):**
  * Autentikasi berlapis dengan **Multi-Factor Authentication (MFA)** berbasis OTP 6 digit sebelum mengakses panel admin.
  * Dashboard verifikasi pengaduan dengan filter pencarian/status/kategori, ringkasan kasus, tautan kronologi lengkap, serta pembaruan status dan catatan tindak lanjut.
  * **Log Keamanan (SIEM):** Pemantauan aktivitas mencurigakan seperti percobaan login gagal, *lockout*, dan pelanggaran otorisasi (`403`).
  * **Strict Separation of Duties:** Akun `admin` diblokir dari rute pembuatan maupun daftar pengaduan warga (`/laporan-saya` dan `/laporan/buat`).

---

## 2. Arsitektur & Teknologi

* **Backend Framework:** Laravel 11 (PHP 8.3+)
* **Database:** PostgreSQL 18 (dengan kolom sensitif `nik` dan `phone` terenkripsi menggunakan `AES-256` Laravel Encrypted Casting)
* **Frontend:** Blade Template, Tailwind CSS, serta eksternal JavaScript (`public/js/password-strength.js`) untuk kepatuhan terhadap **Content-Security-Policy (CSP)** ketat
* **Security Auditing & Testing:** OWASP ZAP (Automated Scan & Manual Proxy Explore) dan `composer audit`

---

## 3. Struktur Repository & Branch Git

Repository ini menyimpan rekam jejak pengembangan dari versi rentan hingga versi teramankan:

* `v1-vulnerable` — Versi awal aplikasi fungsional yang memiliki 10 kategori celah keamanan OWASP Top 10:2025 sebagai *baseline* pengujian.
* `v2-patched` — Versi hasil remediasi seluruh celah keamanan (A01–A10), penambahan MFA admin, enkripsi data sensitif, dan logging keamanan.
* `v2.1-ui-polish` — Penyempurnaan antarmuka *civic-tech*, kepatuhan CSP ketat tanpa *inline script*, dan penguatan *Separation of Duties*.
* `master` — Branch utama stabil yang menggabungkan seluruh fitur, mitigasi keamanan, pemolesan UI, dan artefak pengujian pada folder `evidence/`.

```text
lapor-ham/
├── app/                    # Controller, Model, Policy, Middleware keamanan
├── database/               # Migrations & Seeders (akun default & data uji)
├── evidence/               # Artefak bukti pengujian OWASP ZAP & manual
│   ├── before/             # Screenshot, log, & laporan ZAP pada v1-vulnerable
│   └── after/              # Screenshot, log, & laporan ZAP setelah patching
├── public/
│   ├── images/             # Aset logo SVG kustom LaporHAM
│   └── js/                 # Skrip eksternal lolos CSP (password-strength.js)
├── resources/views/        # Template Blade (Publik, Auth, Portal Warga, Admin, Errors)
└── routes/web.php          # Definisi rute & middleware otorisasi
---

## 4. Panduan Instalasi & Menjalankan di Lokal

### Prasyarat Sistem
- PHP >= 8.3 dengan ekstensi `pgsql`, `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `bcmath`, `openssl`
- Composer
- PostgreSQL >= 15
- Node.js & NPM (opsional, untuk kompilasi aset Vite bila diperlukan)

### Langkah Instalasi

1. **Clone Repository 1. **Masuk ke Direktori Proyek & Install Dependensi** Install Dependensi**
   ```bash
   git clone https://github.com/Khalilfwz/lapor-ham.git lapor-ham
   cd lapor-ham
   composer install

---

## 5. Akun Pengujian Default (*Database Seeder*)

Gunakan kredensial berikut untuk menguji alur **Admin Verifikator** maupun **Warga Pelapor**:

| Peran | Nama Akun | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Admin Verifikator** | Admin Verifikator HAM | `admin@laporham.id` | `AdminHam#2026` | Memerlukan verifikasi kode OTP 6 digit pada `/admin/mfa` setelah login. |
| **Warga Pelapor 1** | Budi Santoso | `warga1@laporham.id` | `WargaHam#2026` | Memiliki data laporan awal untuk pengujian pelacakan & isolasi data (IDOR). |
| **Warga Pelapor 2** | Siti Aminah | `warga2@laporham.id` | `WargaHam#2026` | Digunakan untuk menguji isolasi akses antar pelapor. |

*(Catatan: Untuk kebutuhan demonstrasi lokal tanpa SMTP eksternal, kode OTP MFA admin dan tautan pemulihan kata sandi ditampilkan pada panel simulasi sesi / `storage/logs/laravel.log`).*

---

## 6. Ringkasan Implementasi Keamanan (OWASP Top 10:2025)

| Kode | Kategori OWASP Top 10:2025 | Mitigasi yang Diterapkan pada LaporHAM |
| :--- | :--- | :--- |
| **A01:2025** | Broken Access Control | Penerapan `ReportPolicy`, pengecekan kepemilikan tiket, middleware peran, serta *Separation of Duties* ketat antara `admin` dan `warga`. |
| **A02:2025** | Security Misconfiguration | Menonaktifkan `APP_DEBUG=false` dan menambahkan global HTTP Security Headers (`CSP`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`). |
| **A03:2025** | Software Supply Chain Failures | Audit berkala menggunakan `composer audit` dan penguncian versi dependensi melalui `composer.lock`. |
| **A04:2025** | Cryptographic Failures | Hashing kata sandi menggunakan Bcrypt serta enkripsi `AES-256` (`encrypted` cast) pada kolom `nik` dan `phone` di PostgreSQL. |
| **A05:2025** | Injection (SQLi & XSS) | Menggunakan *parameter binding* Eloquent ORM untuk pencarian/filter dan *auto-escaping* Blade `{{ ... }}` untuk mencegah Stored XSS. |
| **A06:2025** | Insecure Design | Pembatasan laju pengiriman pengaduan (`throttle:5,1`) dan *anti-enumeration* pada fitur lupa kata sandi. |
| **A07:2025** | Authentication Failures | Kebijakan kata sandi kompleks (`min:8`, huruf besar/kecil, angka), pembatasan percobaan login (*rate limiting* / *backoff*), dan MFA OTP 6 digit bagi admin. |
| **A08:2025** | Software or Data Integrity Failures | Validasi ketat tipe file & MIME (`mimes:jpg,jpeg,png,pdf`, maks. 2 MB), penamaan file acak, dan penyimpanan pada disk privat di luar `public/`. |
| **A09:2025** | Security Logging & Alerting Failures | Pencatatan terstruktur seluruh peristiwa keamanan (login gagal, pelanggaran `403`, verifikasi MFA) ke database `security_logs` & dashboard SIEM. |
| **A10:2025** | Mishandling of Exceptional Conditions | Penanganan pengecualian terpusat dengan halaman error kustom (`403`, `404`, `429`, `500`) tanpa membocorkan *stack trace* internal. |

---

## 7. Tim Pengembang

- **Khalil Fawwaz Assadel** — *Full-Stack Developer, Security Analyst & System Documentation*
- **Toni Valentino Oenarta** — *Quality Assurance Tester, Demo & Presentation*
