<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\SecurityLog;
use App\Models\User;
use App\Support\DemoReportCatalog;
use App\Support\DemoSession;
use App\Support\PortfolioLock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioDemoModeTest extends TestCase
{
    use RefreshDatabase;

    private function enableDemoMode(string $sessionDriver = 'cookie'): void
    {
        config([
            'portfolio.locked' => true,
            'portfolio.demo' => true,
            'session.driver' => $sessionDriver,
            'session.secure' => false,
            'session.domain' => null,
        ]);
    }

    private function extractSessionCookieValue(\Illuminate\Testing\TestResponse $response): string
    {
        $cookieName = (string) config('session.cookie');
        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->getName() === $cookieName) {
                return (string) $cookie->getValue();
            }
        }

        return '';
    }

    private function maxSetCookieHeaderLength(\Illuminate\Testing\TestResponse $response): int
    {
        $max = 0;
        foreach ($response->headers->all('set-cookie') as $header) {
            $max = max($max, strlen($header));
        }

        return $max;
    }

    public function test_home_shows_login_cta_only_when_demo_mode_enabled_and_hides_banner(): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => false]);
        $lockedOnly = $this->get('/');
        $lockedOnly->assertOk();
        $lockedOnly->assertDontSee('/login', false);
        $lockedOnly->assertDontSee('role="note"', false);

        $this->enableDemoMode();
        $demoHome = $this->get('/');
        $demoHome->assertOk();
        $demoHome->assertSee('/login', false);
        $demoHome->assertDontSee('/register', false);
        $demoHome->assertDontSee('aria-label="Pemberitahuan Mode Demo Portofolio"', false);
        $demoHome->assertSee('© 2027', false);
        $demoHome->assertSee('Steril', false);

        $demoHomeEn = $this->get('/?lang=en');
        $demoHomeEn->assertOk();
        $demoHomeEn->assertSee('<html lang="en"', false);
        $demoHomeEn->assertSee('/login?lang=en', false);
        $demoHomeEn->assertSee('© 2027', false);
    }

    public function test_demo_login_creates_cookie_session_with_zero_db_writes(): void
    {
        $this->enableDemoMode('cookie');
        $this->assertTrue(PortfolioLock::isEnabled());
        $this->assertTrue(PortfolioLock::isDemoEnabled());

        $loginPage = $this->get('/login?lang=en');
        $loginPage->assertOk();
        $loginPage->assertSee('Sign In as Demo Citizen');
        $loginPage->assertDontSee('type="password"', false);
        $loginPage->assertSee('name="csrf-token"', false);

        $loginRes = $this->post('/login?lang=en');
        $loginRes->assertRedirect('/laporan-saya?lang=en');
        $sessionCookie = $this->extractSessionCookieValue($loginRes);
        $this->assertNotSame('', $sessionCookie);
        $this->assertLessThan(4096, $this->maxSetCookieHeaderLength($loginRes));

        $this->assertSame(0, User::count());
        $this->assertSame(0, Report::count());
        $this->assertSame(0, SecurityLog::count());

        $indexRes = $this->withCookie((string) config('session.cookie'), $sessionCookie)
            ->get('/laporan-saya?lang=en');
        $indexRes->assertOk();
        $indexRes->assertSee('SIM-' . now()->year . '-0101');
        $indexRes->assertSee('SIM-' . now()->year . '-0102');
        $indexRes->assertSee('SIM-' . now()->year . '-0103');
        $indexRes->assertDontSee('/profil', false);
        $indexRes->assertDontSee('/admin/dashboard', false);
    }

    public function test_demo_report_submission_fifo_masking_zero_disk_and_cookie_budget(): void
    {
        Storage::fake('local');
        $this->enableDemoMode('cookie');

        $loginRes = $this->post('/login');
        $cookieName = (string) config('session.cookie');
        $cookieValue = $this->extractSessionCookieValue($loginRes);

        $file = UploadedFile::fake()->create('rahasia-asli-warga.pdf', 12, 'application/pdf');

        // Laporan 1 (ASCII normal + file bukti simulasi)
        $r1 = $this->withCookie($cookieName, $cookieValue)->post('/laporan', [
            'nik' => '3171041505920003',
            'phone' => '081234567890',
            'caseTitle' => 'Laporan Simulasi Satu',
            'category' => DemoReportCatalog::CATEGORIES[0],
            'eventDate' => now()->toDateString(),
            'location' => 'Kecamatan Menteng, Jakarta Pusat',
            'chronology' => 'Kronologi fiktif pertama untuk uji coba portofolio.',
            'evidence' => $file,
        ]);
        $r1->assertRedirect();
        $this->assertLessThan(4096, $this->maxSetCookieHeaderLength($r1));
        $cookieValue = $this->extractSessionCookieValue($r1);

        // Zero DB write & zero disk write
        $this->assertSame(0, Report::count());
        $this->assertSame(0, SecurityLog::count());
        $this->assertSame([], Storage::disk('local')->allFiles());

        // Detail menampilkan NIK/telepon tersamarkan & tidak memuat nama file mentah
        $show1 = $this->withCookie($cookieName, $cookieValue)->get($r1->headers->get('Location'));
        $show1->assertOk();
        $show1->assertSee('3171••••••••0003');
        $show1->assertSee('0812••••7890');
        $show1->assertDontSee('3171041505920003');
        $show1->assertDontSee('081234567890');
        $show1->assertDontSee('rahasia-asli-warga.pdf');

        // Unduh bukti simulasi -> text/plain nosniff
        $id1 = (int) basename((string) parse_url((string) $r1->headers->get('Location'), PHP_URL_PATH));
        $dl = $this->withCookie($cookieName, $cookieValue)->get("/laporan/{$id1}/bukti");
        $dl->assertOk();
        $dl->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('text/plain', (string) $dl->headers->get('Content-Type'));

        // Laporan 2 & 3 (FIFO max 2 custom)
        $r2 = $this->withCookie($cookieName, $cookieValue)->post('/laporan', [
            'nik' => '3171041505920004',
            'phone' => '081234567891',
            'caseTitle' => 'Laporan Simulasi Dua',
            'category' => DemoReportCatalog::CATEGORIES[1],
            'eventDate' => now()->toDateString(),
            'location' => 'Kota Bandung',
            'chronology' => 'Kronologi fiktif kedua untuk menguji FIFO.',
        ]);
        $r2->assertRedirect();
        $cookieValue = $this->extractSessionCookieValue($r2);
        $this->assertLessThan(4096, $this->maxSetCookieHeaderLength($r2));

        $r3 = $this->withCookie($cookieName, $cookieValue)->post('/laporan', [
            'nik' => '3171041505920005',
            'phone' => '081234567892',
            'caseTitle' => 'Laporan Simulasi Tiga',
            'category' => DemoReportCatalog::CATEGORIES[2],
            'eventDate' => now()->toDateString(),
            'location' => 'Kota Surabaya',
            'chronology' => 'Kronologi fiktif ketiga menggeser laporan pertama.',
        ]);
        $r3->assertRedirect();
        $cookieValue = $this->extractSessionCookieValue($r3);
        $this->assertLessThan(4096, $this->maxSetCookieHeaderLength($r3));

        // Laporan 1 sudah tergeser (404), laporan 2 & 3 tetap ada
        $this->withCookie($cookieName, $cookieValue)->get("/laporan/{$id1}")->assertNotFound();
        $this->withCookie($cookieName, $cookieValue)->get('/laporan-saya')
            ->assertOk()
            ->assertDontSee('Laporan Simulasi Satu')
            ->assertSee('Laporan Simulasi Dua')
            ->assertSee('Laporan Simulasi Tiga');

        // ID di luar seed + cookie -> 404
        $this->withCookie($cookieName, $cookieValue)->get('/laporan/999')->assertNotFound();
    }

    public function test_multibyte_emoji_and_validation_overflow_stay_under_4096_cookie_bytes(): void
    {
        $this->enableDemoMode('cookie');
        $cookieName = (string) config('session.cookie');

        $loginRes = $this->post('/login');
        $cookieValue = $this->extractSessionCookieValue($loginRes);

        // Input emoji tepat batas byte (20 emoji = 80B, 60 emoji = 240B)
        $emojiRes = $this->withCookie($cookieName, $cookieValue)->post('/laporan', [
            'nik' => '3171000000001234',
            'phone' => '081200001234',
            'caseTitle' => str_repeat('😀', 20),
            'category' => DemoReportCatalog::CATEGORIES[0],
            'eventDate' => now()->toDateString(),
            'location' => str_repeat('📍', 20),
            'chronology' => str_repeat('🔥', 60),
        ]);
        $emojiRes->assertRedirect();
        $this->assertLessThan(4096, $this->maxSetCookieHeaderLength($emojiRes));
        $cookieValue = $this->extractSessionCookieValue($emojiRes);

        // Emoji kedua -> fail-safe anggaran cookie tetap menjaga Set-Cookie < 4096 byte
        $emojiRes2 = $this->withCookie($cookieName, $cookieValue)->post('/laporan', [
            'nik' => '3171000000009999',
            'phone' => '081200009999',
            'caseTitle' => str_repeat('🛡', 20),
            'category' => DemoReportCatalog::CATEGORIES[1],
            'eventDate' => now()->toDateString(),
            'location' => str_repeat('🌏', 20),
            'chronology' => str_repeat('⚡', 60),
        ]);
        $emojiRes2->assertRedirect();
        $this->assertLessThan(4096, $this->maxSetCookieHeaderLength($emojiRes2));
        $cookieValue = $this->extractSessionCookieValue($emojiRes2);

        // Validation failure dengan payload 5000+ byte emoji tetap aman di bawah 4096 byte
        $badRes = $this->withCookie($cookieName, $cookieValue)->post('/laporan?lang=en', [
            'nik' => '3171000000009999',
            'phone' => '081200009999',
            'caseTitle' => str_repeat('😀', 100),
            'category' => DemoReportCatalog::CATEGORIES[0],
            'eventDate' => now()->toDateString(),
            'location' => str_repeat('📍', 100),
            'chronology' => str_repeat('🔥', 1200),
        ]);
        $badRes->assertRedirect('/laporan/buat?lang=en');
        $this->assertLessThan(4096, $this->maxSetCookieHeaderLength($badRes));
    }

    public function test_demo_session_expiry_and_429_handler_skip_security_logger(): void
    {
        $this->enableDemoMode('cookie');
        $cookieName = (string) config('session.cookie');

        $loginRes = $this->post('/login');
        $cookieValue = $this->extractSessionCookieValue($loginRes);

        // Lewati TTL 30 menit -> redirect kembali ke /login
        $this->travel(DemoSession::limit('ttl_minutes', 30) + 1)->minutes();
        $expired = $this->withCookie($cookieName, $cookieValue)->get('/laporan-saya?lang=en');
        $expired->assertRedirect('/login?lang=en');

        // Login ulang lalu picu 429 pada POST /laporan -> zero SecurityLog write
        $login2 = $this->post('/login');
        $cookie2 = $this->extractSessionCookieValue($login2);

        for ($i = 0; $i < 6; $i++) {
            $res = $this->withCookie($cookieName, $cookie2)->post('/laporan', []);
            $cookie2 = $this->extractSessionCookieValue($res) ?: $cookie2;
        }

        $res->assertStatus(429);
        $this->assertSame(0, DB::table('security_logs')->count());
    }
}