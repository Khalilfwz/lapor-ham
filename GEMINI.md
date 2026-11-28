# Project Context: LaporHAM (Laravel 11 + PostgreSQL 18 + Tailwind CSS)
- Selalu gunakan bahasa Indonesia untuk teks UI dan pesan validasi.
- Pertahankan proteksi keamanan OWASP Top 10:2025 (`v2-patched`): ReportPolicy, SecurityHeaders middleware, encrypted casting NIK/HP, Blade escaping `{{ }}`, throttle:5,1, dan admin MFA.
- Jangan mengubah file di dalam folder `evidence/before/` dan `evidence/after/`.