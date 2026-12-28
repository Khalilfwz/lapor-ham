<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PortfolioLockTest extends TestCase
{
    public function test_allowed_paths_return_200_when_locked(): void
    {
        config(['portfolio.locked' => true]);

        foreach (['/', '/up', '/robots.txt'] as $path) {
            $response = $this->get($path);
            $response->assertStatus(200);
        }
    }

    public function test_head_requests_to_allowed_paths_return_200_when_locked(): void
    {
        config(['portfolio.locked' => true]);

        foreach (['/', '/up', '/robots.txt'] as $path) {
            $response = $this->head($path);
            $response->assertStatus(200);
        }
    }

    #[DataProvider('blockedEndpointsProvider')]
    public function test_sensitive_endpoints_return_404_with_security_headers_when_locked(string $method, string $uri): void
    {
        config(['portfolio.locked' => true]);

        $response = $this->call($method, $uri);

        $response->assertStatus(404);
        $response->assertHeader('X-Frame-Options');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Content-Security-Policy');
    }

    public static function blockedEndpointsProvider(): array
    {
        return [
            'GET /login' => ['GET', '/login'],
            'POST /login' => ['POST', '/login'],
            'GET /register' => ['GET', '/register'],
            'POST /register' => ['POST', '/register'],
            'POST /logout' => ['POST', '/logout'],
            'GET /lupa-sandi' => ['GET', '/lupa-sandi'],
            'GET /laporan-saya' => ['GET', '/laporan-saya'],
            'GET /laporan/buat' => ['GET', '/laporan/buat'],
            'POST /laporan' => ['POST', '/laporan'],
            'GET /laporan/1' => ['GET', '/laporan/1'],
            'GET /laporan/1/bukti' => ['GET', '/laporan/1/bukti'],
            'GET /profil' => ['GET', '/profil'],
            'PATCH /profil' => ['PATCH', '/profil'],
            'DELETE /profil' => ['DELETE', '/profil'],
            'GET /admin/dashboard' => ['GET', '/admin/dashboard'],
            'GET /admin/mfa' => ['GET', '/admin/mfa'],
            'POST /admin/mfa' => ['POST', '/admin/mfa'],
            'GET /admin/security-logs' => ['GET', '/admin/security-logs'],
            'PATCH /admin/laporan/1' => ['PATCH', '/admin/laporan/1'],
            'GET /storage/test.pdf' => ['GET', '/storage/test.pdf'],
            'PUT /storage/test.pdf' => ['PUT', '/storage/test.pdf'],
            'POST /' => ['POST', '/'],
        ];
    }

    public function test_home_page_hides_auth_and_report_links_when_locked(): void
    {
        config(['portfolio.locked' => true]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertDontSee('/login', false);
        $response->assertDontSee('/register', false);
        $response->assertDontSee('/laporan/buat', false);
        $response->assertDontSee('/laporan-saya', false);
    }

    public function test_auth_pages_return_200_when_unlocked(): void
    {
        config(['portfolio.locked' => false]);

        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }
}