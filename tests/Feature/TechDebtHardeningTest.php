<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TechDebtHardeningTest extends TestCase
{
    use RefreshDatabase;

    private function makeCitizen(string $email = 'warga-debt@example.com'): User
    {
        return User::create([
            'name' => 'Warga Penguji',
            'email' => $email,
            'password' => Hash::make('Password123'),
            'role' => 'warga',
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function validPayload(string $title = 'Laporan Uji Tech Debt'): array
    {
        return [
            'nik' => '3171041505920003',
            'phone' => '081234567890',
            'caseTitle' => $title,
            'category' => 'Kebebasan Berekspresi & Pers',
            'eventDate' => '2026-10-14',
            'location' => 'Gambir, Jakarta Pusat, DKI Jakarta',
            'chronology' => 'Kronologi pengujian generator ticket_code dan transaksi.',
        ];
    }

    public function test_store_report_generates_dynamic_year_cryptographic_ticket_code(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();

        $response = $this->actingAs($user)->post('/laporan', $this->validPayload());

        $response->assertRedirect();
        $report = Report::firstOrFail();

        $expectedYear = now()->year;
        $this->assertMatchesRegularExpression(
            '/^LHM-' . $expectedYear . '-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{8}$/',
            $report->ticket_code
        );
        $this->assertDatabaseHas('report_histories', [
            'report_id' => $report->id,
            'status' => 'pending',
            'admin_note' => 'Laporan diterima sistem.',
        ]);
    }

    public function test_store_report_after_deletion_does_not_collide_or_depend_on_count(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();
        $year = now()->year;

        $first = Report::create([
            'user_id' => $user->id,
            'ticket_code' => "LHM-{$year}-001",
            'reporter_nik' => '3171041505920003',
            'reporter_phone' => '081234567890',
            'title' => 'Laporan Lama 1',
            'category' => 'Pelayanan Publik & Diskriminasi',
            'incident_date' => '2026-10-01',
            'incident_location' => 'Jakarta Pusat',
            'description' => 'Data awal untuk simulasi penghapusan.',
            'evidence_path' => null,
            'status' => 'pending',
        ]);

        $second = Report::create([
            'user_id' => $user->id,
            'ticket_code' => "LHM-{$year}-002",
            'reporter_nik' => '3171041505920003',
            'reporter_phone' => '081234567890',
            'title' => 'Laporan Lama 2',
            'category' => 'Hak Lingkungan & Agraria',
            'incident_date' => '2026-10-02',
            'incident_location' => 'Bandung',
            'description' => 'Data kedua agar count() + 1 akan bentrok jika masih dipakai.',
            'evidence_path' => null,
            'status' => 'pending',
        ]);

        // Hapus laporan pertama sehingga Report::count() kembali menjadi 1.
        $first->delete();
        $this->assertSame(1, Report::count());

        $response = $this->actingAs($user)->post('/laporan', $this->validPayload('Laporan Baru Setelah Hapus'));
        $response->assertRedirect();

        $this->assertSame(2, Report::count());
        $created = Report::where('title', 'Laporan Baru Setelah Hapus')->firstOrFail();

        $this->assertNotSame($second->ticket_code, $created->ticket_code);
        $this->assertMatchesRegularExpression(
            '/^LHM-\d{4}-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{8}$/',
            $created->ticket_code
        );
    }

    public function test_store_report_uses_2027_prefix_when_year_changes(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();

        Carbon::setTestNow('2027-01-02 10:00:00');
        try {
            $response = $this->actingAs($user)->post('/laporan', $this->validPayload('Laporan Awal 2027'));
            $response->assertRedirect();

            $report = Report::where('title', 'Laporan Awal 2027')->firstOrFail();
            $this->assertMatchesRegularExpression(
                '/^LHM-2027-[23456789ABCDEFGHJKLMNPQRSTUVWXYZ]{8}$/',
                $report->ticket_code
            );
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_nginx_conf_has_single_non_always_build_cache_control_and_data_location(): void
    {
        $path = base_path('docker/nginx.conf');
        $this->assertFileExists($path);

        $config = (string) file_get_contents($path);

        $this->assertSame(
            1,
            preg_match('/location\s+\/build\/\s*\{(?<body>[^}]*)\}/', $config, $buildMatch),
            'Block location /build/ not found in docker/nginx.conf'
        );
        $buildBody = $buildMatch['body'];

        $this->assertSame(1, preg_match_all('/add_header\s+Cache-Control\b[^;]*;/i', $buildBody, $cacheMatches));
        $cacheDirective = $cacheMatches[0][0];
        $this->assertSame('add_header Cache-Control "public, max-age=31536000, immutable";', $cacheDirective);
        $this->assertStringNotContainsString('always', $cacheDirective);
        $this->assertStringContainsString('add_header X-Content-Type-Options "nosniff" always;', $buildBody);
        $this->assertStringContainsString('try_files $uri =404;', $buildBody);

        $this->assertSame(
            1,
            preg_match('/location\s+\/data\/\s*\{(?<body>[^}]*)\}/', $config, $dataMatch),
            'Block location /data/ not found in docker/nginx.conf'
        );
        $dataBody = $dataMatch['body'];
        $this->assertStringContainsString('add_header Cache-Control "public, max-age=86400";', $dataBody);
        $this->assertStringContainsString('add_header X-Content-Type-Options "nosniff" always;', $dataBody);
        $this->assertStringContainsString('try_files $uri =404;', $dataBody);

        $dataPos = strpos($config, 'location /data/');
        $rootPos = strpos($config, 'location / {');
        $this->assertNotFalse($dataPos);
        $this->assertNotFalse($rootPos);
        $this->assertLessThan($rootPos, $dataPos, 'location /data/ must appear before location /');
    }
}