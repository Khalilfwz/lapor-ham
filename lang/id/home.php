<?php

return [
    'meta' => [
        'title' => 'LaporHAM — Portal Pengaduan HAM & Aspirasi Demokrasi',
    ],

    'nav' => [
        'aria_main' => 'Navigasi Utama',
        'aria_mobile' => 'Menu Navigasi Mobile',
        'home' => 'Beranda',
        'workflow' => 'Alur Pengaduan',
        'pillars' => 'Pilar Asta Cipta',
        'my_reports' => 'Laporan Saya',
        'admin_dashboard' => 'Dashboard Admin',
        'create_report' => 'Buat Laporan',
        'profile' => 'Profil',
        'profile_settings' => 'Pengaturan Profil',
        'account_section' => 'Layanan Akun',
        'main_section' => 'Navigasi Utama',
        'login' => 'Masuk',
        'register' => 'Daftar',
        'logout' => 'Keluar',
        'role_admin' => 'Admin Verifikator',
        'role_citizen' => 'Warga',
        'role_citizen_full' => 'Warga Pelapor',
        'open_menu' => 'Buka Menu',
        'close_menu' => 'Tutup Menu',
        'lang_switch_label' => 'Pilih Bahasa',
        'logo_alt' => 'Logo LaporHAM',
    ],

    'banner' => [
        'aria_label' => 'Pemberitahuan Mode Demo Portofolio',
        'title' => 'Mode Demo Portofolio (Akses Terbatas)',
        'body' => 'Fitur autentikasi, pengaduan, unggah bukti, dan panel admin dinonaktifkan. Dilarang memasukkan NIK, nomor telepon, atau laporan asli.',
    ],

    'hero' => [
        'image_alt' => 'Ilustrasi arsitektur gedung publik Indonesia saat senja',
        'title_line_1' => 'Suarakan Kebenaran,',
        'title_highlight' => 'Lindungi Hak Asasi',
        'title_line_2' => 'Manusia.',
        'subtitle' => 'Saluran pengaduan dugaan pelanggaran HAM dan aspirasi demokrasi yang akuntabel, independen, serta menjamin kerahasiaan identitas pelapor di seluruh Indonesia.',
        'cta_workflow' => 'Lihat Alur Pengaduan',
        'cta_report' => 'Buat Pengaduan Sekarang',
        'cta_pillars' => 'Pilar Asta Cipta',
        'trust_privacy' => 'Perlindungan Identitas Pelapor',
        'trust_verification' => 'Verifikasi Tim Independen',
        'trust_tracking' => 'Pelacakan Tiket Real-Time',
    ],

    'strip' => [
        'aria_label' => 'Ringkasan Keamanan dan Kapabilitas Platform',
        'locked' => [
            'pillars_value' => '3',
            'pillars_label' => 'Pilar Asta Cita',
            'pillars_sub' => 'Ideologi, Demokrasi & HAM',
            'steps_value' => '4',
            'steps_label' => 'Tahap Alur',
            'steps_sub' => 'Dari aduan hingga tindak lanjut',
            'mfa_value' => 'MFA',
            'mfa_label' => 'Keamanan Admin',
            'mfa_sub' => 'Verifikasi ganda & audit log',
            'demo_value' => 'Steril',
            'demo_label' => 'Mode Demo',
            'demo_sub' => 'Tanpa data warga asli',
        ],
        'open' => [
            'total_label' => 'Total Laporan',
            'total_sub' => 'Laporan terdaftar di sistem',
            'processing_label' => 'Sedang Diproses',
            'processing_sub' => 'Dalam penelaahan verifikator',
            'resolved_label' => 'Kasus Selesai',
            'resolved_sub' => 'Telah selesai ditindaklanjuti',
        ],
    ],

    'tracking' => [
        'heading' => 'Gerbang Pelacakan Tiket Pengaduan',
        'subtitle' => 'Pantau status penelaahan laporan secara transparan menggunakan kode tiket atau kata kunci.',
        'locked_title' => 'Pencarian Tiket & Pengajuan Aduan Dinonaktifkan',
        'locked_body' => 'Untuk menjaga keamanan dan privasi pada pratinjau publik mode demo portofolio, formulir pencarian tiket, detail laporan, dan pengajuan aduan baru dinonaktifkan sementara.',
        'search_label' => 'Kode tiket atau kata kunci laporan',
        'search_placeholder' => 'Kode tiket atau kata kunci (contoh: LHM-2026-001)...',
        'category_label' => 'Kategori Kasus',
        'submit' => 'Lacak Laporan',
        'reset' => 'Reset Pencarian',
        'invalid_query' => 'Parameter pencarian tidak valid. Gunakan huruf, angka, spasi, atau tanda baca standar (maksimal 100 karakter).',
        'privacy_note' => 'Data pribadi pelapor (NIK & telepon) disamarkan dari hasil pencarian publik.',
        'categories' => [
            'all' => 'Semua Kategori Kasus',
            'freedom' => 'Kebebasan Berpendapat & Berkumpul',
            'safety' => 'Hak atas Rasa Aman & Tempat Tinggal',
            'discrimination' => 'Diskriminasi & Intoleransi',
            'abuse' => 'Penyalahgunaan Wewenang',
            'civil_political' => 'Hak Sipil & Politik',
        ],
        'results_title' => 'Hasil Pelacakan Tiket Pengaduan',
        'results_count' => 'Ditemukan :count laporan',
        'results_for' => 'untuk kata kunci',
        'category_prefix' => 'Kategori:',
        'view_detail' => 'Lihat Detail',
        'not_found_title' => 'Tiket tidak ditemukan',
        'not_found_body' => 'Tidak ada laporan yang cocok dengan kode tiket atau kata kunci yang Anda masukkan.',
        'status' => [
            'pending' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
        ],
    ],

    'preview_ticket' => [
        'label' => 'Contoh Tiket Aktif',
        'code' => 'LHM-2026-001',
        'status' => 'Diproses',
        'title' => 'Pembubaran Paksa Forum Aspirasi Publik Mahasiswa',
        'category' => 'Kebebasan Berpendapat & Berkumpul',
        'date' => '14 Okt 2026',
        'step_1_title' => 'Laporan Diterima Sistem',
        'step_1_desc' => 'Berkas pengaduan tercatat dan mendapatkan nomor tiket.',
        'step_2_title' => 'Penelaahan Verifikator HAM',
        'step_2_desc' => 'Verifikasi awal selesai, sedang dalam proses pendalaman.',
    ],

    'workflow' => [
        'eyebrow' => 'Mekanisme Penanganan',
        'heading' => 'Alur Pengaduan 4 Tahap',
        'subtitle' => 'Proses transparan dan terukur dari penerimaan laporan hingga tindak lanjut.',
        'steps' => [
            '01' => [
                'title' => 'Tulis Laporan & Bukti',
                'desc' => 'Sampaikan kronologi kejadian, lokasi, dan dokumen pendukung secara aman.',
            ],
            '02' => [
                'title' => 'Verifikasi Independen',
                'desc' => 'Tim meninjau kelengkapan berkas dan menerbitkan nomor tiket pelacakan resmi.',
            ],
            '03' => [
                'title' => 'Investigasi & Mediasi',
                'desc' => 'Pendalaman fakta dan perlindungan saksi dilakukan sesuai koridor hukum.',
            ],
            '04' => [
                'title' => 'Pantau Tindak Lanjut',
                'desc' => 'Lacak pembaruan status dan catatan verifikator melalui nomor tiket.',
            ],
        ],
    ],

    'alerts' => [
        'dismiss' => 'Tutup pemberitahuan',
        'validation_heading' => 'Periksa kembali data Anda:',
        'success_label' => 'Berhasil',
        'status_label' => 'Informasi',
        'warning_label' => 'Peringatan',
        'error_label' => 'Terjadi kesalahan',
    ],

    'pillars' => [
        'eyebrow' => 'Landasan Nilai',
        'heading' => 'Tiga Pilar Asta Cita',
        'subtitle' => 'Landasan nilai yang menjaga keadilan, partisipasi warga, dan martabat manusia.',
        'items' => [
            [
                'label' => 'Pilar 01',
                'title' => 'Ideologi Pancasila',
                'desc' => 'Menjamin keadilan sosial bagi seluruh rakyat Indonesia tanpa diskriminasi sesuai amanat konstitusi dan UUD 1945.',
                'tags' => ['Toleransi', 'Kesetaraan Warga'],
            ],
            [
                'label' => 'Pilar 02',
                'title' => 'Demokrasi Partisipatif',
                'desc' => 'Membuka ruang publik yang aman dan terlindungi untuk kebebasan berpendapat dan partisipasi aktif masyarakat sipil.',
                'tags' => ['Kebebasan Berekspresi', 'Aspirasi Publik'],
            ],
            [
                'label' => 'Pilar 03',
                'title' => 'Perlindungan HAM',
                'desc' => 'Mekanisme respons cepat terhadap dugaan pelanggaran hak asasi, perlindungan saksi dan korban, serta keadilan restoratif.',
                'tags' => ['Perlindungan Saksi', 'Investigasi Terbuka'],
            ],
        ],
    ],

    'footer' => [
        'subtitle' => 'Sistem Pengaduan Pelanggaran HAM & Aspirasi Demokrasi Asta Cipta',
        'copyright' => '© 2026 LaporHAM Civic-Tech Portal. Perlindungan Data & Hak Sipil Warga Negara.',
    ],
];