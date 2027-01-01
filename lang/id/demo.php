<?php

return [
    'common' => [
        'reporter_name' => 'Warga Demo',
        'badge_short' => 'Mode Demo Portofolio',
        'nav_role' => 'Sesi Demo',
        'demo_disclaimer_title' => 'Mode demo portofolio',
        'demo_disclaimer_body' => 'Sesi ini berjalan secara stateless di cookie terenkripsi tanpa menulis ke database maupun disk server. Pendaftaran akun, reset kata sandi, profil, dan panel admin dinonaktifkan. Jangan masukkan NIK, nomor telepon, atau laporan asli.',
    ],

    'login' => [
        'meta_title' => 'Masuk Demo Warga — LaporHAM',
        'badge' => 'Pratinjau Interaktif Terkendali',
        'panel_title' => 'Coba Alur Warga LaporHAM',
        'panel_subtitle' => 'Masuk dalam 1 klik sebagai Warga Demo untuk menjelajahi daftar tiket, detail pelacakan, dan simulasi pembuatan pengaduan tanpa menyimpan data asli.',
        'assurance_1' => 'Sesi demo berlaku 30 menit dan tersimpan hanya di cookie browser terenkripsi.',
        'assurance_2' => 'Tidak ada penulisan ke tabel database maupun unggahan file ke server.',
        'assurance_3' => 'Kode tiket simulasi memakai prefiks SIM dan data sensitif selalu disamarkan.',
        'heading' => 'Masuk sebagai Warga Demo',
        'subtitle' => 'Tidak perlu email atau kata sandi. Gunakan sesi simulasi sekali klik untuk meninjau alur pengaduan.',
        'submit' => 'Masuk sebagai Warga Demo',
        'reset_disabled' => 'Pemulihan kata sandi dinonaktifkan selama mode demo portofolio.',
        'register_disabled' => 'Pendaftaran akun baru dinonaktifkan selama mode demo portofolio.',
    ],

    'index' => [
        'notice_title' => 'Ruang Simulasi Terisolasi',
        'notice_body' => 'Menampilkan 3 laporan contoh statis serta hingga :max laporan simulasi terbaru yang Anda buat di sesi cookie ini (berakhir otomatis setelah 30 menit).',
        'seed_tag' => 'Contoh',
        'custom_tag' => 'Simulasi Anda',
    ],

    'create' => [
        'meta_title' => 'Buat Laporan Simulasi — LaporHAM',
        'badge' => 'Simulasi Cookie Tanpa Database',
        'title' => 'Buat Pengaduan Simulasi',
        'subtitle' => 'Uji alur pengaduan secara aman. Data disimpan sementara di cookie browser terenkripsi (maksimal :max laporan terbaru, FIFO) dan tidak dikirim ke database.',
        'warning_line' => 'Peringatan: Jangan masukkan NIK/KTP, nomor telepon, atau kronologi asli. Gunakan data fiktif untuk pratinjau.',
        'encryption_badge' => 'Disamarkan sebelum disimpan ke cookie',
        'nik_placeholder' => 'Contoh fiktif: 3171000000001234',
        'phone_placeholder' => 'Contoh fiktif: 081200001234',
        'byte_hint' => 'Batas :max byte UTF-8 (emoji memakai 4 byte).',
        'byte_counter' => ':used / :max B',
        'evidence_default' => 'Format: JPG, JPEG, PNG, atau PDF (Maks. 2 MB) — Hanya simulasi: berkas tidak diunggah maupun disimpan ke server.',
        'submit_button' => 'Simpan Laporan Simulasi',
        'guide_title' => 'Batasan Mode Demo',
        'guide_cookie_title' => 'Penyimpanan Cookie (FIFO)',
        'guide_cookie_body' => 'Hanya maksimal :max laporan simulasi terbaru yang disimpan di cookie sesi Anda. Saat kuota penuh, laporan simulasi terlama akan tergantikan.',
        'guide_upload_title' => 'Lampiran Hanya Simulasi',
        'guide_upload_body' => 'Tipe dan ukuran berkas tetap divalidasi, tetapi berkas fisik dan nama file asli tidak pernah disimpan ke disk maupun cookie.',
        'guide_privacy_title' => 'Data Sensitif Disamarkan',
        'guide_privacy_body' => 'NIK dan nomor telepon langsung disamarkan sebelum masuk cookie sehingga tidak ada identitas mentah yang tersimpan.',
    ],

    'show' => [
        'seed_badge' => 'Laporan Contoh Statis',
        'custom_badge' => 'Laporan Simulasi Sesi Anda',
        'identity_subtitle' => 'Data Simulasi Tersamarkan',
        'identity_badge' => 'Demo',
        'identity_note' => 'Pada mode demo, NIK dan nomor telepon disamarkan sebelum disimpan ke cookie sesi. Tidak ada data warga asli yang dikirim ke database.',
        'evidence_badge' => 'Simulasi',
        'evidence_simulated_label' => 'Lampiran simulasi (:ext)',
        'evidence_verified_note' => 'Berkas fisik tidak diunggah ke server. Unduhan berikut berupa berkas teks penanda simulasi.',
        'evidence_download' => 'Unduh Penanda Simulasi',
    ],

    'seeds' => [
        'system_received' => 'Laporan simulasi diterima sistem.',
        'seed_1_title' => 'Pembatasan Akses Liputan Forum Diskusi Warga',
        'seed_1_location' => 'Kecamatan Menteng, Jakarta Pusat',
        'seed_1_description' => 'Data contoh portofolio: laporan simulasi mengenai pembatasan akses jurnalis warga saat mendokumentasikan forum diskusi publik di ruang terbuka.',
        'seed_1_review' => 'Verifikasi awal selesai. Tim simulasi sedang meninjau kelengkapan kronologi dan penanda lampiran.',
        'seed_2_title' => 'Ketimpangan Akses Layanan Administrasi Dasar',
        'seed_2_location' => 'Kecamatan Coblong, Kota Bandung',
        'seed_2_description' => 'Data contoh portofolio: laporan simulasi mengenai kendala akses layanan publik bagi warga rentan tanpa pendampingan informasi yang memadai.',
        'seed_2_review' => 'Laporan diteruskan dalam simulasi mediasi layanan untuk memastikan standar aksesibilitas.',
        'seed_2_resolved' => 'Simulasi tindak lanjut selesai: rekomendasi perbaikan prosedur layanan telah dicatat.',
        'seed_3_title' => 'Dampak Limbah Terhadap Kualitas Air Permukiman',
        'seed_3_location' => 'Kecamatan Sukolilo, Kota Surabaya',
        'seed_3_description' => 'Data contoh portofolio: laporan simulasi terkait dugaan pencemaran saluran air sekitar permukiman dan permintaan uji kualitas lingkungan.',
        'seed_3_review' => 'Menunggu penelaahan lanjutan dalam antrean simulasi.',
    ],

    'evidence_download' => [
        'body' => "LAPORHAM — PENANDA LAMPIRAN SIMULASI\nTiket: :ticket\nTipe Berkas Tervalidasi: :ext\n\nDokumen ini dihasilkan secara dinamis di memori untuk mode demo portofolio.\nTidak ada berkas fisik yang diunggah, disimpan di disk server, atau dikirim ke database.\n",
    ],

    'validation' => [
        'max_bytes' => 'Panjang teks tidak boleh melebihi :max byte UTF-8.',
    ],

    'messages' => [
        'login_success' => 'Anda masuk sebagai Warga Demo. Sesi berlaku selama 30 menit di cookie terenkripsi.',
        'logout_success' => 'Sesi demo telah diakhiri dan data simulasi sementara dibersihkan.',
        'login_required' => 'Silakan masuk sebagai Warga Demo terlebih dahulu untuk mengakses ruang simulasi.',
        'session_expired' => 'Sesi demo 30 menit telah berakhir. Silakan masuk kembali untuk melanjutkan pratinjau.',
        'created' => 'Laporan simulasi berhasil dicatat dengan kode tiket :ticket.',
    ],
];