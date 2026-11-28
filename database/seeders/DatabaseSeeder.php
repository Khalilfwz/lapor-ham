<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\SecurityLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin Account
        $admin = User::create([
            'name' => 'Admin Verifikator HAM',
            'email' => 'admin@laporham.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Seed Citizen Accounts (for IDOR cross-account testing)
        $warga1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'warga1@laporham.id',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        $warga2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'warga2@laporham.id',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);

        // 3. Seed Sample Report 1 (Belonging to Budi Santoso)
        $report1 = Report::create([
            'user_id' => $warga1->id,
            'ticket_code' => 'LHM-2026-001',
            'reporter_nik' => '3171041505920003',
            'reporter_phone' => '081234567890',
            'title' => 'Pembubaran Paksa Forum Aspirasi Publik Mahasiswa',
            'category' => 'Kebebasan Berpendapat & Berkumpul',
            'incident_date' => '2026-10-14',
            'incident_location' => 'Depan Gedung DPRD DKI Jakarta, Jakarta Pusat',
            'description' => 'Forum diskusi terbuka mengenai keterbukaan informasi publik dan demokrasi lokal dibubarkan tanpa surat perintah resmi pada pukul 15.30 WIB, disertai penyitaan pengeras suara dan intimidasi verbal terhadap peserta.',
            'evidence_path' => null,
            'status' => 'diproses',
        ]);

        ReportHistory::create([
            'report_id' => $report1->id,
            'admin_id' => null,
            'status' => 'pending',
            'admin_note' => 'Laporan pengaduan berhasil dikirim oleh pelapor dan tercatat dalam sistem LaporHAM.',
        ]);

        ReportHistory::create([
            'report_id' => $report1->id,
            'admin_id' => $admin->id,
            'status' => 'diproses',
            'admin_note' => 'Berkas pengaduan telah diverifikasi awal dan sedang ditelaah oleh Tim Pemantauan Hak Sipil.',
        ]);

        // 4. Seed Sample Report 2 (Confidential report belonging to Siti Aminah)
        $report2 = Report::create([
            'user_id' => $warga2->id,
            'ticket_code' => 'LHM-2026-002',
            'reporter_nik' => '3273086408950007',
            'reporter_phone' => '081398765432',
            'title' => '[RAHASIA] Intimidasi Saksi & Ancaman Penggusuran Paksa Warga',
            'category' => 'Hak atas Rasa Aman & Tempat Tinggal',
            'incident_date' => '2026-11-02',
            'incident_location' => 'Kampung Sawah RT 04/RW 02, Sukmajaya, Depok',
            'description' => 'Pelapor merupakan saksi kunci sengketa lahan warga yang mengalami penguntitan dan ancaman langsung terhadap keselamatan keluarga pada malam hari. Pelapor memohon perlindungan penuh atas data pribadi NIK dan nomor kontak aktif.',
            'evidence_path' => null,
            'status' => 'pending',
        ]);

        ReportHistory::create([
            'report_id' => $report2->id,
            'admin_id' => null,
            'status' => 'pending',
            'admin_note' => 'Laporan rahasia diterima sistem dan menunggu peninjauan prioritas oleh Admin Verifikator HAM.',
        ]);

        // 5. Initial Security Audit Log Entry
        SecurityLog::create([
            'user_id' => $admin->id,
            'event_type' => 'SYSTEM_SEEDED',
            'ip_address' => '127.0.0.1',
            'description' => 'Initial LaporHAM database seeded with admin, citizen test accounts, and sample reports.',
        ]);
    }
}