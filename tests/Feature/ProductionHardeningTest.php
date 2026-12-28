<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProductionHardeningTest extends TestCase
{
    public function test_robots_and_headers_are_hardened_when_portfolio_lock_is_enabled(): void
    {
        config(['portfolio.locked' => true]);

        $robotsResponse = $this->get('/robots.txt');
        $robotsResponse->assertOk();
        $this->assertSame("User-agent: *\nDisallow: /\n", $robotsResponse->getContent());

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $csp = (string) $homeResponse->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("connect-src 'self'", $csp);
        $this->assertStringNotContainsString('nominatim.openstreetmap.org', $csp);

        $homeResponse->assertHeaderMissing('Strict-Transport-Security');
    }

    public function test_robots_and_csp_remain_open_when_portfolio_lock_is_disabled(): void
    {
        config(['portfolio.locked' => false]);

        $robotsResponse = $this->get('/robots.txt');
        $robotsResponse->assertOk();
        $this->assertSame("User-agent: *\nDisallow:\n", $robotsResponse->getContent());

        $loginResponse = $this->get('/login');
        $loginResponse->assertOk();

        $csp = (string) $loginResponse->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("connect-src 'self' https://nominatim.openstreetmap.org", $csp);
    }

    public function test_local_storage_serving_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('storage.local'));
        $this->assertFalse(Route::has('storage.local.upload'));
    }

    public function test_security_logging_channel_uses_stack_driver_with_non_empty_channels(): void
    {
        $this->assertSame('stack', config('logging.channels.security.driver'));
        $this->assertIsArray(config('logging.channels.security.channels'));
        $this->assertNotEmpty(config('logging.channels.security.channels'));
    }

    public function test_proxy_headers_exclude_forwarded_host(): void
    {
        $headers = (int) config('proxy.headers');

        $this->assertSame(0, $headers & Request::HEADER_X_FORWARDED_HOST);
        $this->assertNotSame(0, $headers & Request::HEADER_X_FORWARDED_FOR);
        $this->assertNotSame(0, $headers & Request::HEADER_X_FORWARDED_PROTO);
        $this->assertNotSame(0, $headers & Request::HEADER_X_FORWARDED_PORT);
    }
}