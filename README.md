# LaporHAM

Portal pengaduan dugaan pelanggaran HAM dan aspirasi demokrasi warga berbasis **Laravel 13**, dibangun sebagai proyek portofolio akademik dengan pendekatan **Secure SDLC**. Implementasi mencakup tiga pilar Asta Cita (Ideologi Pancasila, Demokrasi Partisipatif, dan Perlindungan HAM) serta arsitektur keamanan *fail-closed*.

**Live Demo (Mode Terbatas):** [lapor-ham-production.up.railway.app](https://lapor-ham-production.up.railway.app)

> **Status Pratinjau Publik — Mode Demo Portofolio:** Seluruh fitur autentikasi, pengajuan aduan, unggah bukti, pelacakan tiket, dan panel admin sengaja dinonaktifkan pada deployment publik. Halaman beranda menampilkan statistik `0` karena database demo dibiarkan steril. Jangan memasukkan NIK, nomor telepon, atau laporan asli pada pratinjau publik.

---

## Fitur Utama

* **Beranda Publik & Edukasi Asta Cita:** Menyajikan ringkasan tiga pilar (Ideologi Pancasila, Demokrasi Partisipatif, Perlindungan HAM) serta alur pelaporan empat tahap (Tulis Laporan & Bukti, Verifikasi Independen, Investigasi & Mediasi, Pantau Tindak Lanjut).
* **Pengaduan & Pelacakan Tiket** *(nonaktif saat Portfolio Lock)*: Pengajuan laporan baru, daftar riwayat laporan milik pengguna, detail status tiket, dan pengunduhan berkas bukti melalui controller terotorisasi tanpa mengekspos jalur penyimpanan lokal.
* **Autentikasi & Manajemen Akun** *(nonaktif saat Portfolio Lock)*: Registrasi, login/logout, lupa serta reset kata sandi berbasis token, dan pengelolaan profil serta kata sandi.
* **Panel Admin & Audit Keamanan** *(nonaktif saat Portfolio Lock)*: Dashboard pengelolaan laporan, pembaruan status tindak lanjut, autentikasi multi-faktor (MFA) admin dengan opsi kirim ulang kode, serta halaman log aktivitas keamanan.

---

## Arsitektur Keamanan & Secure SDLC

| Lapisan | Implementasi | Tujuan |
| --- | --- | --- |
| **Fail-Closed Portfolio Lock** | Middleware global `EnforcePortfolioLock`, `App\Support\PortfolioLock`, dan `config/portfolio.php` | Mengunci seluruh metode dan rute non-publik secara default di luar environment `local` dan `testing`, hanya mengizinkan `GET`/`HEAD` ke `/`, `/up`, dan `/robots.txt`. |
| **Anti-Enumerasi** | Respons seragam HTTP `404` (`{"message": ""}` untuk klien JSON) | Menyamakan respons rute terkunci dengan rute yang tidak ada agar tidak membocorkan daftar endpoint. |
| **Security Headers** | `SecurityHeadersMiddleware` | Menerapkan CSP ketat (`default-src 'self'`, `object-src 'none'`, `frame-ancestors 'none'`, `base-uri 'self'`, `form-action 'self'`, `upgrade-insecure-requests`), `Strict-Transport-Security: max-age=31536000` (khusus produksi + HTTPS), `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, dan `Permissions-Policy` (`geolocation=()` saat terkunci). |
| **Pencegahan Indexing** | Header `X-Robots-Tag: noindex, nofollow` dan `robots.txt` (`Disallow: /`) | Mencegah mesin pencari mengindeks deployment demo publik. |
| **Trusted Proxy Hardening** | `config/proxy.php` dan blok `$app->booted()` di `bootstrap/app.php` | Default `null` (*fail-closed*). Bitmask header hanya mempercayai `X-Forwarded-For`, `X-Forwarded-Proto`, dan `X-Forwarded-Port` dengan sengaja mengecualikan `X-Forwarded-Host` untuk mencegah *Host header injection*. |
| **Kontrol Aplikasi & Session** | Middleware `EnsureAdminRole`, `EnsureAdminMfaVerified`, `SecurityLogger`, dan penanganan `ThrottleRequestsException` (HTTP `429`) | Membatasi hak akses admin, mencatat pelanggaran batas permintaan (`RATE_LIMIT_EXCEEDED`), serta menjaga cookie session dengan flag `Secure`, `HttpOnly`, dan `SameSite=Lax`. |
| **Hardening Nginx & Container** | `fastcgi_param HTTP_PROXY ""`, `fastcgi_hide_header X-Powered-By`, dan tanpa rute sajian storage lokal | Mitigasi *httpoxy*, mencegah kebocoran versi server, dan memblokir akses langsung ke berkas privat (`/.env`, `/.git/HEAD`). |

Saat `PortfolioLock` dimatikan pada environment non-publik, `SecurityHeadersMiddleware` membuka `connect-src 'self' https://nominatim.openstreetmap.org` dan `geolocation=(self)` untuk mendukung fitur lokasi pelaporan.

---

## Tech Stack

* **Frontend:** Tailwind CSS v4 (`@tailwindcss/vite`), Vite 8, `laravel-vite-plugin`, Font lokal (`@fontsource/inter`, `@fontsource/plus-jakarta-sans`), dan `material-symbols` (di-import dalam `layer(base)` pada `resources/css/app.css` agar selaras dengan CSP ketat)
* **Backend:** PHP 8.x, Laravel 13
* **Ekstensi PHP Terverifikasi:** `PDO`, `pdo_pgsql`, `pdo_sqlite`, `pgsql`, `bcmath`, `intl`, `zip`
* **Container & Web Server:** Docker, Nginx, PHP-FPM
* **Hosting & Deployment:** Railway PaaS (auto-deploy dari branch `master`)
* **Testing:** PHPUnit / `php artisan test`

---

## Menjalankan Secara Lokal

Gunakan environment `APP_ENV=local` agar seluruh fitur aktif untuk pengujian dengan data fiktif (kompatibel di WSL Ubuntu, Linux, atau Laragon):

```bash
git clone [https://github.com/Khalilfwz/lapor-ham.git](https://github.com/Khalilfwz/lapor-ham.git)
cd lapor-ham
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan test
php artisan serve
```

Jika mengembangkan atau memodifikasi aset frontend secara lokal, jalankan `npm install && npm run build` (aset produksi hasil build tersimpan di `public/build`). Pastikan `TRUSTED_PROXIES` dibiarkan kosong saat dijalankan di lokal tanpa reverse proxy agar perilaku *fail-closed* tetap aktif.

---

## Konfigurasi Produksi (Railway)

| Variabel | Nilai pada Demo Publik | Keterangan |
| --- | --- | --- |
| `APP_ENV` | `production` | Mengaktifkan kebijakan produksi termasuk HSTS dan `upgrade-insecure-requests`. |
| `APP_KEY` | String `base64:...` (32 byte) | Disimpan privat di secret manager/vault, tidak pernah di-commit ke repositori. |
| `PORTFOLIO_LOCK_MODE` | `true` (atau kosong) | Default mengunci otomatis untuk semua `APP_ENV` selain `local` dan `testing`. |
| `TRUSTED_PROXIES` | `*` | Diperlukan di belakang edge proxy Railway agar `\$request->isSecure()` dan HSTS aktif; jangan diekspos tanpa proxy platform. |
| `SESSION_DRIVER` | `cookie` | Digunakan sementara selama demo stateless tanpa autentikasi. |
| `CACHE_STORE` | `file` | Digunakan sementara pada container demo satu replika. |

Perubahan variabel environment di Railway memerlukan redeploy karena konfigurasi di-cache saat container dijalankan.

---

## Pengujian & Verifikasi

* **Automated Test Suite (`php artisan test`):** `33 passed (145 assertions)`, mencakup:
  * `PortfolioLockTest`: memverifikasi allowlist `GET`/`HEAD`, pemblokiran seluruh endpoint sensitif lintas metode HTTP dengan status `404` beserta security headers, penyembunyian tautan sensitif di beranda, serta pembukaan rute autentikasi saat lock nonaktif.
  * `ProductionHardeningTest`: memverifikasi `robots.txt`, CSP/headers mode terkunci vs terbuka, tidak terdaftarnya rute sajian storage lokal, konfigurasi channel `SecurityLogger`, dan pengecualian `X-Forwarded-Host`.
* **Verifikasi Deployment Langsung:**
  * 28 pengujian endpoint aplikasi lintas metode (`GET`, `POST`, `PATCH`, `DELETE`) dan variasi ID integer/UUID seluruhnya mengembalikan `404` seragam.
  * Percobaan *path normalization* dan *front-controller bypass* (`/index.php/...`, percent-encoding, double slash, trailing slash) mengembalikan `404`.
  * Akses berkas sensitif (`/.env`, `/.env.example`, `/.git/HEAD`) mengembalikan `403`, dan berkas akar proyek lainnya mengembalikan `404`.
  * Header `HTTP/2 200`, redirect HTTP ke HTTPS (`301`), `Strict-Transport-Security`, CSP, `Permissions-Policy`, dan `X-Robots-Tag` terverifikasi aktif di URL produksi.

---

## Prasyarat Sebelum Mengaktifkan Fitur Penuh

Untuk mengubah aplikasi ini dari pratinjau portofolio terkunci menjadi layanan penuh yang siap menerima pengguna, komponen berikut wajib disiapkan terlebih dahulu:

1. **Database Persisten:** Menghubungkan instance PostgreSQL permanen, menjalankan migrasi, dan menyiapkan strategi backup.
2. **Session & Cache Terpusat:** Memindahkan `SESSION_DRIVER` dan `CACHE_STORE` dari `cookie`/`file` ke `database` atau `redis` agar sesi dapat dicabut dari sisi server dan rate limit tidak ter-reset saat redeploy.
3. **Layanan Email (SMTP):** Mengonfigurasi SMTP produksi untuk pengiriman kode MFA admin dan tautan reset kata sandi.
4. **Object Storage Privat:** Menyimpan berkas bukti laporan pada storage kompatibel S3 atau volume persisten privat, dengan akses unduh tetap melalui controller terotorisasi.
5. **Tata Kelola Data & Akses:** Menetapkan kebijakan retensi/privasi data pelapor, prosedur rotasi kunci dengan `APP_PREVIOUS_KEYS`, serta pembatasan akses staging (mis. Basic Auth atau Cloudflare Access) apabila digunakan untuk demo terbatas.

---

## Pembuat

Dikembangkan oleh **Khalil Fawwaz Assadel** ([@Khalilfwz](https://github.com/Khalilfwz)).