<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ReportsProfileLocaleTest extends TestCase
{
    use RefreshDatabase;

    private function makeCitizen(string $email = 'warga@example.com'): User
    {
        return User::create([
            'name' => 'Warga Penguji',
            'email' => $email,
            'password' => Hash::make('Password123'),
            'role' => 'warga',
        ]);
    }

    private function makeReport(User $owner, string $ticket = 'LHM-2026-001'): Report
    {
        return Report::create([
            'user_id' => $owner->id,
            'ticket_code' => $ticket,
            'reporter_nik' => '3171012345678901',
            'reporter_phone' => '081234567890',
            'title' => 'Laporan Pembatasan Aspirasi Mahasiswa',
            'category' => 'Kebebasan Berekspresi & Pers',
            'incident_date' => '2026-10-14',
            'incident_location' => 'Jakarta Pusat',
            'description' => 'Kronologi pengujian sistem.',
            'evidence_path' => null,
            'status' => 'pending',
        ]);
    }

    public function test_reports_and_profile_pages_default_to_indonesian(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();
        $report = $this->makeReport($user);

        $pages = [
            route('reports.index') => 'Laporan Pengaduan Saya',
            route('reports.create') => 'Buat Pengaduan Baru',
            route('reports.show', $report->id) => 'Detail &amp; Kronologi Peristiwa',
            route('profile.edit') => 'Profil &amp; Keamanan Akun',
        ];

        foreach ($pages as $url => $expectedText) {
            $response = $this->actingAs($user)->get($url);
            $response->assertOk();
            $response->assertSee('<html lang="id"', false);
            $response->assertSee($expectedText, false);
        }
    }

    public function test_reports_and_profile_render_english_and_preserve_lang_and_option_values(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();
        $report = $this->makeReport($user);

        $index = $this->actingAs($user)->get('/laporan-saya?lang=en');
        $index->assertOk();
        $index->assertSee('<html lang="en"', false);
        $index->assertSee('My Submitted Reports');
        $index->assertSee('href="' . route('reports.create', ['lang' => 'en']) . '"', false);
        $index->assertSee('href="' . route('reports.show', ['id' => $report->id, 'lang' => 'en']) . '"', false);
        $index->assertSee('name="lang" value="en"', false);
        $index->assertSee('value="diproses"', false);

        $create = $this->actingAs($user)->get('/laporan/buat?lang=en');
        $create->assertOk();
        $create->assertSee('<html lang="en"', false);
        $create->assertSee('Submit a New Report');
        $create->assertSee('action="' . route('reports.store', ['lang' => 'en']) . '"', false);
        $create->assertSee('value="Kebebasan Berekspresi &amp; Pers"', false);
        $create->assertSee('Freedom of Expression &amp; Press', false);

        $show = $this->actingAs($user)->get('/laporan/' . $report->id . '?lang=en');
        $show->assertOk();
        $show->assertSee('<html lang="en"', false);
        $show->assertSee('Incident Details &amp; Chronology', false);
        $show->assertSee('href="' . route('reports.index', ['lang' => 'en']) . '"', false);

        $profile = $this->actingAs($user)->get('/profil?lang=en');
        $profile->assertOk();
        $profile->assertSee('<html lang="en"', false);
        $profile->assertSee('Profile &amp; Account Security', false);
        $profile->assertSee('action="' . route('profile.update', ['lang' => 'en']) . '"', false);
        $profile->assertSee('action="' . route('profile.password', ['lang' => 'en']) . '"', false);
        $profile->assertSee('action="' . route('profile.destroy', ['lang' => 'en']) . '"', false);
        $profile->assertDontSee('data-toggle-password', false);
        $profile->assertSee('data-password-toggle="current_password"', false);
    }

    public function test_invalid_lang_values_safely_fallback_to_indonesian(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();

        foreach (['/laporan-saya?lang=fr', '/laporan-saya?lang[]=en', '/profil?lang=fr', '/profil?lang[]=en'] as $uri) {
            $response = $this->actingAs($user)->get($uri);
            $response->assertOk();
            $response->assertSee('<html lang="id"', false);
        }
    }

    public function test_other_user_cannot_access_foreign_report_or_evidence(): void
    {
        config(['portfolio.locked' => false]);
        $owner = $this->makeCitizen('owner@example.com');
        $attacker = $this->makeCitizen('other@example.com');
        $report = $this->makeReport($owner);

        $this->actingAs($attacker)->get('/laporan/' . $report->id)->assertForbidden();
        $this->actingAs($attacker)->get('/laporan/' . $report->id . '/bukti')->assertForbidden();
    }

    public function test_post_report_and_patch_profile_preserve_english_redirect_and_flash(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();

        $reportResponse = $this->actingAs($user)->post('/laporan?lang=en', [
            'nik' => '3171012345678901',
            'phone' => '081234567890',
            'caseTitle' => 'Sample Civic Complaint',
            'category' => 'Kebebasan Berekspresi & Pers',
            'eventDate' => '2026-10-14',
            'location' => 'Jakarta',
            'chronology' => 'Detailed chronology for automated testing.',
        ]);

        $reportResponse->assertRedirect();
        $this->assertStringContainsString('lang=en', (string) $reportResponse->headers->get('Location'));
        $this->followRedirects($reportResponse)
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('Your report has been submitted with ticket number');

        $profileResponse = $this->actingAs($user)->patch('/profil?lang=en', [
            'name' => 'Updated Citizen Name',
            'email' => $user->email,
            'phone' => '081299990000',
        ]);

        $profileResponse->assertRedirect(route('profile.edit', ['lang' => 'en']));
        $this->followRedirects($profileResponse)
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('Your profile information has been updated.');
    }

    public function test_reports_and_profile_return_404_when_portfolio_lock_is_enabled(): void
    {
        config(['portfolio.locked' => true]);
        $user = $this->makeCitizen();

        $this->actingAs($user)->get('/laporan-saya?lang=en')->assertNotFound();
        $this->actingAs($user)->get('/laporan/buat?lang=en')->assertNotFound();
        $this->actingAs($user)->get('/profil?lang=en')->assertNotFound();
    }

    public function test_profile_inline_validation_errors_do_not_render_empty_alert_heading(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen();

        $infoFail = $this->actingAs($user)
            ->followingRedirects()
            ->from('/profil?lang=en')
            ->patch('/profil?lang=en', [
                'name' => '',
                'email' => 'not-an-email',
            ]);

        $infoFail->assertOk();
        $infoFail->assertSee('<html lang="en"', false);
        $infoFail->assertDontSee('Please review your input:');
        $infoFail->assertDontSee('Periksa kembali data Anda:');
        $infoFail->assertDontSee('data-profile-alerts', false);

        $deleteFail = $this->actingAs($user)
            ->followingRedirects()
            ->from('/profil?lang=en')
            ->delete('/profil?lang=en', [
                'current_password' => 'WrongPassword123',
            ]);

        $deleteFail->assertOk();
        $deleteFail->assertSee('<html lang="en"', false);
        $deleteFail->assertSee('The password is incorrect.');
        $deleteFail->assertDontSee('Please review your input:');
        $deleteFail->assertDontSee('Periksa kembali data Anda:');
        $deleteFail->assertDontSee('data-profile-alerts', false);
    }

    public function test_timeline_system_note_is_localized_in_english_and_custom_note_falls_back_safely(): void
    {
        config(['portfolio.locked' => false]);

        $user = User::factory()->create([
            'role' => 'warga',
        ]);

        $report = Report::create([
            'user_id' => $user->id,
            'ticket_code' => 'LHM-2026-991',
            'reporter_nik' => '3201010101010001',
            'reporter_phone' => '081234567890',
            'title' => 'Pengujian catatan sistem',
            'category' => 'Pelayanan Publik',
            'incident_date' => '2026-12-01',
            'incident_location' => 'Jakarta Pusat',
            'description' => 'Kronologi uji lokalisasi catatan sistem.',
            'evidence_path' => null,
            'status' => 'pending',
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'admin_id' => null,
            'status' => 'pending',
            'admin_note' => 'Laporan diterima sistem.',
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'admin_id' => null,
            'status' => 'diproses',
            'admin_note' => 'Catatan kustom verifikator <script>alert(1)</script>',
        ]);

        $response = $this->actingAs($user)->get("/laporan/{$report->id}?lang=en");

        $response->assertOk();
        $response->assertSee('<html lang="en"', false);
        $response->assertSee('Report received by the system.');
        $response->assertDontSee('Laporan diterima sistem.');
        $response->assertSee('Catatan kustom verifikator <script>alert(1)</script>');
        $response->assertDontSee('<script>alert(1)</script>', false);

        $idResponse = $this->actingAs($user)->get("/laporan/{$report->id}");
        $idResponse->assertOk();
        $idResponse->assertSee('Laporan diterima sistem.');
    }

    public function test_report_detail_masks_nik_and_phone_server_side_in_id_and_en(): void
    {
        config(['portfolio.locked' => false]);

        $user = User::factory()->create(['role' => 'warga']);

        $report = Report::create([
            'user_id' => $user->id,
            'ticket_code' => 'LHM-2026-992',
            'reporter_nik' => '3171041505920003',
            'reporter_phone' => '081234567890',
            'title' => 'Uji masking identitas',
            'category' => 'Pelayanan Publik & Diskriminasi',
            'incident_date' => '2026-12-01',
            'incident_location' => 'Jakarta Pusat',
            'description' => 'Kronologi uji penyamaran NIK dan nomor telepon.',
            'evidence_path' => null,
            'status' => 'pending',
        ]);

        foreach (["/laporan/{$report->id}", "/laporan/{$report->id}?lang=en"] as $url) {
            $response = $this->actingAs($user)->get($url);

            $response->assertOk();
            $response->assertDontSee('3171041505920003');
            $response->assertDontSee('081234567890');
            $response->assertSee('3171••••••••0003');
            $response->assertSee('0812••••7890');
        }
    }

    public function test_report_create_has_no_geolocation_or_openstreetmap_in_id_and_en(): void
    {
        config(['portfolio.locked' => false]);

        $user = User::factory()->create(['role' => 'warga']);

        foreach (['/laporan/buat', '/laporan/buat?lang=en'] as $url) {
            $response = $this->actingAs($user)->get($url);

            $response->assertOk();
            $response->assertDontSee('Use Current Location');
            $response->assertDontSee('Gunakan Lokasi Saat Ini');
            $response->assertDontSee('OpenStreetMap');
            $response->assertDontSee('openstreetmap.org');
            $response->assertDontSee('btn-geolocate');
        }
    }

    public function test_reports_index_en_shows_declined_kpi_and_singular_pluralization(): void
    {
        config(['portfolio.locked' => false]);

        $user = User::factory()->create(['role' => 'warga']);

        Report::create([
            'user_id' => $user->id,
            'ticket_code' => 'LHM-2026-993',
            'reporter_nik' => '3171041505920003',
            'reporter_phone' => '081234567890',
            'title' => 'Laporan ditolak pertama',
            'category' => 'Pelayanan Publik & Diskriminasi',
            'incident_date' => '2026-12-01',
            'incident_location' => 'Bandung',
            'description' => 'Uji kartu KPI Declined dan pluralisasi tunggal.',
            'evidence_path' => null,
            'status' => 'ditolak',
        ]);

        $singleResponse = $this->actingAs($user)->get('/laporan-saya?lang=en');
        $singleResponse->assertOk();
        $singleHtml = $singleResponse->getContent();
        $this->assertSame(1, substr_count($singleHtml, 'data-kpi-strip'));
        $this->assertSame(1, substr_count($singleHtml, 'data-kpi-card="total"'));
        $this->assertSame(1, substr_count($singleHtml, 'data-kpi-card="declined"'));
        $singleResponse->assertDontSee('reports.index.kpi_total', false);
        $singleResponse->assertSee('Declined');
        $singleResponse->assertSee('Showing 1 of 1 report');
        $singleResponse->assertDontSee('Showing 1 of 1 reports');

        Report::create([
            'user_id' => $user->id,
            'ticket_code' => 'LHM-2026-994',
            'reporter_nik' => '3171041505920003',
            'reporter_phone' => '081234567890',
            'title' => 'Laporan kedua',
            'category' => 'Hak Lingkungan & Agraria',
            'incident_date' => '2026-12-02',
            'incident_location' => 'Surabaya',
            'description' => 'Uji pluralisasi jamak.',
            'evidence_path' => null,
            'status' => 'pending',
        ]);

        $pluralResponse = $this->actingAs($user)->get('/laporan-saya?lang=en');
        $pluralResponse->assertOk();
        $pluralResponse->assertSee('Showing 2 of 2 reports');
    }

    public function test_reports_and_profile_pages_do_not_leak_raw_translation_keys_and_have_single_location_input(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen('regression@example.com');
        $report = $this->makeReport($user, 'LHM-2026-995');

        $urls = [
            '/laporan-saya',
            '/laporan-saya?lang=en',
            '/laporan/buat',
            '/laporan/buat?lang=en',
            "/laporan/{$report->id}",
            "/laporan/{$report->id}?lang=en",
            '/profil',
            '/profil?lang=en',
        ];

        foreach ($urls as $url) {
            $response = $this->actingAs($user)->get($url);
            $response->assertOk();
            $this->assertDoesNotMatchRegularExpression(
                '/\b(reports|profile)\.[a-z0-9_]+\.[a-z0-9_.]+\b/i',
                $response->getContent(),
                "Raw translation key leaked on {$url}"
            );
        }

        foreach (['/laporan/buat', '/laporan/buat?lang=en'] as $createUrl) {
            $html = $this->actingAs($user)->get($createUrl)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, 'name="location"'));
            $this->assertSame(1, substr_count($html, 'id="incident_location"'));
            $this->assertSame(1, substr_count($html, 'id="location-privacy-hint"'));
        }
    }

    public function test_report_create_uses_local_offline_wilayah_autocomplete_without_external_apis(): void
    {
        config(['portfolio.locked' => false]);
        $user = $this->makeCitizen('autocomplete@example.com');

        foreach (['/laporan/buat', '/laporan/buat?lang=en'] as $url) {
            $response = $this->actingAs($user)->get($url);
            $response->assertOk();
            $html = $response->getContent();

            $this->assertSame(1, substr_count($html, 'name="location"'));
            $response->assertSee('data-wilayah-url="', false);
            $response->assertSee('data/wilayah-id.json', false);
            $response->assertSee('id="incident-location-listbox"', false);
            $this->assertDoesNotMatchRegularExpression(
                '/nominatim|openstreetmap|geoapify|mapbox|googleapis|navigator\.geolocation/i',
                $html,
                "External location API reference found on {$url}"
            );
        }
    }

    public function test_wilayah_id_dataset_is_valid_non_empty_string_array(): void
    {
        $path = public_path('data/wilayah-id.json');
        $this->assertFileExists($path);

        $decoded = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($decoded);
        $this->assertNotEmpty($decoded);
        $this->assertTrue(array_is_list($decoded));

        foreach ($decoded as $entry) {
            $this->assertIsString($entry);
            $this->assertNotSame('', trim($entry));
        }
    }
}