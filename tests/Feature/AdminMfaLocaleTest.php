<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\SecurityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminMfaLocaleTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role, string $email): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin Verifikator' : 'Warga Pelapor',
            'email' => $email,
            'password' => Hash::make('Password123'),
            'role' => $role,
        ]);
    }

    private function makeReport(User $owner, string $ticket, string $status = 'pending', string $title = 'Laporan Uji Admin'): Report
    {
        return Report::create([
            'user_id' => $owner->id,
            'ticket_code' => $ticket,
            'reporter_nik' => '3171041505920003',
            'reporter_phone' => '081234567890',
            'title' => $title,
            'category' => 'Kebebasan Berekspresi & Pers',
            'incident_date' => '2026-10-14',
            'incident_location' => 'Gambir, Jakarta Pusat, DKI Jakarta',
            'description' => 'Kronologi pengujian panel admin.',
            'evidence_path' => null,
            'status' => $status,
        ]);
    }

    public function test_guest_and_citizen_cannot_access_admin_and_unverified_admin_redirected_to_mfa(): void
    {
        config(['portfolio.locked' => false]);

        $this->get('/admin/dashboard')->assertRedirect('/login');

        $citizen = $this->makeUser('warga', 'warga@example.com');
        $this->actingAs($citizen)->get('/admin/dashboard')->assertForbidden();

        $admin = $this->makeUser('admin', 'admin@example.com');
        $this->actingAs($admin)->get('/admin/dashboard')->assertRedirect('/admin/mfa');
    }

    public function test_mfa_page_supports_id_and_en_without_internal_labels_and_preserves_lang(): void
    {
        config(['portfolio.locked' => false]);
        $admin = $this->makeUser('admin', 'admin-mfa@example.com');

        $idResponse = $this->actingAs($admin)->get('/admin/mfa');
        $idResponse->assertOk();
        $idResponse->assertSee('<html lang="id"', false);
        $idResponse->assertSee('Simulasi OTP Sesi', false);
        $idResponse->assertDontSee('OWASP', false);
        $idResponse->assertDontSee('A07:2025', false);
        $idResponse->assertDontSee('security_logs', false);
        $this->assertDoesNotMatchRegularExpression('/\badmin\.[a-z0-9_]+\.[a-z0-9_.]+\b/i', $idResponse->getContent());

        $enResponse = $this->actingAs($admin)->get('/admin/mfa?lang=en');
        $enResponse->assertOk();
        $enResponse->assertSee('<html lang="en"', false);
        $enResponse->assertSee('Session OTP Simulation', false);
        $enResponse->assertSee('action="' . route('admin.mfa.verify', ['lang' => 'en']) . '"', false);
        $enResponse->assertSee('action="' . route('admin.mfa.resend', ['lang' => 'en']) . '"', false);
        $enResponse->assertSee('action="' . route('logout', ['lang' => 'en']) . '"', false);
        $enResponse->assertDontSee('OWASP', false);
        $enResponse->assertDontSee('A07:2025', false);
        $enResponse->assertDontSee('security_logs', false);
        $this->assertDoesNotMatchRegularExpression('/\badmin\.[a-z0-9_]+\.[a-z0-9_.]+\b/i', $enResponse->getContent());
    }

    public function test_mfa_verification_success_invalid_and_lockout_preserve_locale(): void
    {
        config(['portfolio.locked' => false]);
        $admin = $this->makeUser('admin', 'admin-otp@example.com');
        $throttleKey = 'mfa-verify:' . $admin->id . '|127.0.0.1';
        RateLimiter::clear($throttleKey);

        $this->actingAs($admin)->get('/admin/mfa?lang=en')->assertOk();
        $validCode = (string) session('admin_mfa_code');

        $invalid = $this->actingAs($admin)->from('/admin/mfa?lang=en')->post('/admin/mfa?lang=en', [
            'otp' => $validCode === '000000' ? '111111' : '000000',
        ]);
        $invalid->assertRedirect('/admin/mfa?lang=en');
        $invalid->assertSessionHasErrors('otp');
        $this->actingAs($admin)
            ->withCookie(config('session.cookie'), session()->getId())
            ->get('/admin/mfa?lang=en')
            ->assertOk()
            ->assertSee('The OTP code you entered is invalid.');

        RateLimiter::clear($throttleKey);
        $success = $this->actingAs($admin)->post('/admin/mfa?lang=en', [
            'otp' => $validCode,
        ]);
        $success->assertRedirect(route('admin.dashboard', ['lang' => 'en']));
        $this->actingAs($admin)
            ->withCookie(config('session.cookie'), session()->getId())
            ->get(route('admin.dashboard', ['lang' => 'en']))
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('MFA verification succeeded.');

        $secondAdmin = $this->makeUser('admin', 'admin-lock@example.com');
        $lockKey = 'mfa-verify:' . $secondAdmin->id . '|127.0.0.1';
        RateLimiter::clear($lockKey);
        for ($i = 0; $i < 5; $i++) {
            RateLimiter::hit($lockKey, 300);
        }

        $lockout = $this->actingAs($secondAdmin)->post('/admin/mfa?lang=en', [
            'otp' => '123456',
        ]);
        $lockout->assertRedirect(route('login', ['lang' => 'en']));
        $lockout->assertSessionHasErrors('email');
    }

    public function test_dashboard_masks_pii_has_five_kpis_no_blank_target_and_supports_sqlite_search(): void
    {
        config(['portfolio.locked' => false]);
        $admin = $this->makeUser('admin', 'admin-dash@example.com');
        $citizen = $this->makeUser('warga', 'pelapor-dash@example.com');
        $report = $this->makeReport($citizen, 'LHM-2026-AB23CD45', 'ditolak', 'Pembatasan Aksi Damai');

        $session = ['admin_mfa_verified' => true];

        $idResp = $this->actingAs($admin)->withSession($session)->get('/admin/dashboard');
        $idResp->assertOk();
        $idHtml = $idResp->getContent();
        $idResp->assertSee('<html lang="id"', false);
        $idResp->assertSee('Ditolak', false);
        $idResp->assertDontSee('target="_blank"', false);
        $idResp->assertDontSee('SIEM', false);
        $idResp->assertDontSee('OWASP', false);
        $idResp->assertDontSee('3171041505920003', false);
        $idResp->assertDontSee('081234567890', false);
        $idResp->assertSee('3171••••••••0003', false);
        $idResp->assertSee('0812••••7890', false);
        $this->assertSame(1, substr_count($idHtml, 'data-kpi-card="total"'));
        $this->assertSame(1, substr_count($idHtml, 'data-kpi-card="declined"'));
        $this->assertDoesNotMatchRegularExpression('/\badmin\.[a-z0-9_]+\.[a-z0-9_.]+\b/i', $idHtml);

        $enResp = $this->actingAs($admin)->withSession($session)->get('/admin/dashboard?lang=en&q=Aksi');
        $enResp->assertOk();
        $enHtml = $enResp->getContent();
        $enResp->assertSee('<html lang="en"', false);
        $enResp->assertSee('Declined', false);
        $enResp->assertSee('Pembatasan Aksi Damai', false);
        $enResp->assertSee('name="lang" value="en"', false);
        $enResp->assertSee(route('reports.show', ['id' => $report->id, 'lang' => 'en']), false);
        $enResp->assertSee(route('admin.reports.update', ['id' => $report->id, 'lang' => 'en']), false);
        $enResp->assertDontSee('target="_blank"', false);
        $enResp->assertDontSee('SIEM', false);
        $enResp->assertDontSee('OWASP', false);
        $enResp->assertDontSee('3171041505920003', false);
        $enResp->assertDontSee('081234567890', false);
        $this->assertDoesNotMatchRegularExpression('/\badmin\.[a-z0-9_]+\.[a-z0-9_.]+\b/i', $enHtml);
    }

    public function test_security_logs_aggregates_across_pagination_escapes_xss_and_localizes(): void
    {
        config(['portfolio.locked' => false]);
        $admin = $this->makeUser('admin', 'admin-log@example.com');
        $session = ['admin_mfa_verified' => true];

        for ($i = 0; $i < 6; $i++) {
            SecurityLog::create([
                'user_id' => null,
                'event_type' => 'LOGIN_FAILED',
                'ip_address' => '203.0.113.10',
                'description' => "Percobaan login gagal #{$i}",
                'created_at' => now()->subMinutes($i),
            ]);
        }

        for ($i = 0; $i < 5; $i++) {
            SecurityLog::create([
                'user_id' => $admin->id,
                'event_type' => 'MALICIOUS_UPLOAD_BLOCKED',
                'ip_address' => '203.0.113.20',
                'description' => $i === 0 ? 'Unggahan ditolak: <script>alert(1)</script>.php' : "Unggahan diblokir #{$i}",
                'created_at' => now()->subMinutes(10 + $i),
            ]);
        }

        for ($i = 0; $i < 5; $i++) {
            SecurityLog::create([
                'user_id' => $admin->id,
                'event_type' => 'ADMIN_MFA_VERIFIED',
                'ip_address' => '203.0.113.30',
                'description' => "Verifikasi MFA sukses #{$i}",
                'created_at' => now()->subMinutes(20 + $i),
            ]);
        }

        $idResp = $this->actingAs($admin)->withSession($session)->get('/admin/security-logs');
        $idResp->assertOk();
        $idHtml = $idResp->getContent();
        $idResp->assertSee('<html lang="id"', false);
        $idResp->assertDontSee('OWASP', false);
        $idResp->assertDontSee('A09:2025', false);
        $idResp->assertDontSee('SIEM', false);
        $idResp->assertDontSee('storage/logs/security.log', false);
        $idResp->assertDontSee('Showing 1 to', false);
        $idResp->assertSee('Menampilkan 1–15 dari 16 entri', false);
        $idResp->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;.php', false);
        $idResp->assertDontSee('<script>alert(1)</script>', false);
        $this->assertDoesNotMatchRegularExpression('/\badmin\.[a-z0-9_]+\.[a-z0-9_.]+\b/i', $idHtml);
        $this->assertSame(16, (int) $idResp->viewData('logStats')['total']);
        $this->assertSame(6, (int) $idResp->viewData('logStats')['failed_or_locked']);
        $this->assertSame(5, (int) $idResp->viewData('logStats')['blocked_threats']);
        $this->assertSame(5, (int) $idResp->viewData('logStats')['verified_auth']);

        $enSearch = $this->actingAs($admin)->withSession($session)->get('/admin/security-logs?lang=en&q=203.0.113.20');
        $enSearch->assertOk();
        $enSearch->assertSee('<html lang="en"', false);
        $enSearch->assertDontSee('OWASP', false);
        $enSearch->assertDontSee('A09:2025', false);
        $enSearch->assertDontSee('SIEM', false);
        $this->assertSame(5, (int) $enSearch->viewData('logStats')['total']);
        $this->assertSame(5, (int) $enSearch->viewData('logStats')['blocked_threats']);
        $this->assertDoesNotMatchRegularExpression('/\badmin\.[a-z0-9_]+\.[a-z0-9_.]+\b/i', $enSearch->getContent());
    }

    public function test_admin_and_mfa_routes_return_404_when_portfolio_lock_is_enabled(): void
    {
        config(['portfolio.locked' => true]);
        $admin = $this->makeUser('admin', 'admin-locked@example.com');

        $this->actingAs($admin)->get('/admin/mfa?lang=en')->assertNotFound();
        $this->actingAs($admin)->withSession(['admin_mfa_verified' => true])->get('/admin/dashboard?lang=en')->assertNotFound();
        $this->actingAs($admin)->withSession(['admin_mfa_verified' => true])->get('/admin/security-logs?lang=en')->assertNotFound();
    }
}