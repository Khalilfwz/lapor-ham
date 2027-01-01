<?php

namespace Tests\Feature;

use App\Support\PortfolioLock;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PortfolioDemoGateTest extends TestCase
{
    public function test_demo_mode_fails_closed_when_lock_is_disabled(): void
    {
        config(['portfolio.locked' => false, 'portfolio.demo' => true]);

        $this->assertFalse(PortfolioLock::isDemoEnabled());
        $this->assertFalse(PortfolioLock::isDemoAllowedRequest(Request::create('/login', 'GET')));
    }

    public function test_demo_mode_is_disabled_when_only_lock_is_enabled(): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => false]);

        $this->assertFalse(PortfolioLock::isDemoEnabled());
        $this->assertTrue(PortfolioLock::isAllowedRequest(Request::create('/', 'GET')));
        $this->assertFalse(PortfolioLock::isAllowedRequest(Request::create('/login', 'GET')));
        $this->get('/login')->assertNotFound();
    }

    public function test_demo_mode_is_enabled_when_both_flags_are_true(): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => true]);

        $this->assertTrue(PortfolioLock::isDemoEnabled());
    }

    #[DataProvider('allowedDemoRequestsProvider')]
    public function test_allowlist_accepts_only_explicit_demo_routes(string $method, string $path): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => true]);

        $request = Request::create($path, $method);

        $this->assertTrue(PortfolioLock::isDemoAllowedRequest($request));
        $this->assertTrue(PortfolioLock::isAllowedRequest($request));
    }

    public static function allowedDemoRequestsProvider(): array
    {
        return [
            ['GET', '/login'],
            ['HEAD', '/login'],
            ['POST', '/login'],
            ['POST', '/logout'],
            ['GET', '/laporan-saya'],
            ['HEAD', '/laporan-saya'],
            ['GET', '/laporan/buat'],
            ['HEAD', '/laporan/buat'],
            ['POST', '/laporan'],
            ['GET', '/laporan/1'],
            ['HEAD', '/laporan/1'],
            ['GET', '/laporan/999999'],
            ['GET', '/laporan/1/bukti'],
            ['HEAD', '/laporan/1/bukti'],
        ];
    }

    #[DataProvider('blockedRequestsInDemoModeProvider')]
    public function test_sensitive_and_malformed_paths_stay_404_in_demo_mode(string $method, string $path): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => true]);

        $request = Request::create($path, $method);
        $this->assertFalse(PortfolioLock::isAllowedRequest($request));

        $this->call($method, $path)->assertNotFound();
    }

    public static function blockedRequestsInDemoModeProvider(): array
    {
        return [
            ['GET', '/register'],
            ['POST', '/register'],
            ['GET', '/lupa-sandi'],
            ['POST', '/lupa-sandi'],
            ['GET', '/reset-sandi/token123'],
            ['POST', '/reset-sandi'],
            ['GET', '/profil'],
            ['PATCH', '/profil'],
            ['PATCH', '/profil/password'],
            ['DELETE', '/profil'],
            ['GET', '/admin/dashboard'],
            ['GET', '/admin/mfa'],
            ['POST', '/admin/mfa'],
            ['POST', '/admin/mfa/resend'],
            ['GET', '/admin/security-logs'],
            ['PATCH', '/admin/laporan/1'],
            ['GET', '/storage/test.pdf'],
            ['GET', '/laporan'],
            ['GET', '/laporan/0'],
            ['GET', '/laporan/01'],
            ['GET', '/laporan/1234567'],
            ['GET', '/logout'],
            ['POST', '/'],
        ];
    }

    public function test_trailing_newline_and_method_spoofing_are_rejected(): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => true]);

        $newlineLogin = new Request([], [], [], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/login\n"]);
        $newlineReport = new Request([], [], [], [], [], ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => "/laporan/1\n"]);

        $this->assertFalse(PortfolioLock::isAllowedRequest($newlineLogin));
        $this->assertFalse(PortfolioLock::isAllowedRequest($newlineReport));
        $this->assertFalse(PortfolioLock::isAllowedRequest(Request::create('/login%0A', 'GET')));
        $this->assertFalse(PortfolioLock::isAllowedRequest(Request::create('/laporan/1%0A', 'GET')));

        $this->get('/login%0A')->assertNotFound();
        $this->post('/login', ['_method' => 'DELETE'])->assertNotFound();
        $this->post('/login', ['_method' => 'GET'])->assertNotFound();
        $this->post('/laporan', ['_method' => 'PATCH'])->assertNotFound();
        $this->post('/', ['_method' => 'GET'])->assertNotFound();
    }
}