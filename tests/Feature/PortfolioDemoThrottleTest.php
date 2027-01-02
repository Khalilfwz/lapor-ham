<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class PortfolioDemoThrottleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('portfolio-demo:login.post:' . sha1('198.51.100.10'));
        RateLimiter::clear('portfolio-demo:login.post:' . sha1('198.51.100.11'));
        RateLimiter::clear('portfolio-demo:logout:' . sha1('198.51.100.12'));
        RateLimiter::clear('portfolio-demo:login.post:' . sha1('198.51.100.13'));
    }

    public function test_demo_login_is_throttled_after_ten_requests_with_zero_db_queries(): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => true]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        for ($i = 0; $i < 10; $i++) {
            $this
                ->withServerVariables(['REMOTE_ADDR' => '198.51.100.10'])
                ->post('/login')
                ->assertStatus(302);
        }

        $throttled = $this
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.10'])
            ->post('/login');

        $throttled->assertStatus(429);
        $throttled->assertHeader('Retry-After');
        $throttled->assertSee('Terlalu banyak permintaan');
        $this->assertCount(0, DB::getQueryLog());

        DB::disableQueryLog();
    }

    public function test_demo_login_throttle_renders_english_and_json_responses(): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => true]);

        for ($i = 0; $i < 10; $i++) {
            $this
                ->withServerVariables(['REMOTE_ADDR' => '198.51.100.11'])
                ->post('/login?lang=en')
                ->assertStatus(302);
        }

        $htmlResponse = $this
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.11'])
            ->post('/login?lang=en');

        $htmlResponse->assertStatus(429);
        $htmlResponse->assertHeader('Retry-After');
        $htmlResponse->assertSee('Too many requests');

        $jsonResponse = $this
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.11'])
            ->postJson('/login?lang=en');

        $jsonResponse->assertStatus(429);
        $jsonResponse->assertHeader('Retry-After');
        $jsonResponse->assertJsonStructure(['message']);
    }

    public function test_demo_logout_is_throttled_after_twenty_requests_with_zero_db_queries(): void
    {
        config(['portfolio.locked' => true, 'portfolio.demo' => true]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        for ($i = 0; $i < 20; $i++) {
            $this
                ->withServerVariables(['REMOTE_ADDR' => '198.51.100.12'])
                ->post('/logout')
                ->assertStatus(302);
        }

        $throttled = $this
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.12'])
            ->post('/logout');

        $throttled->assertStatus(429);
        $throttled->assertHeader('Retry-After');
        $throttled->assertSee('Terlalu banyak permintaan');
        $this->assertCount(0, DB::getQueryLog());

        DB::disableQueryLog();
    }

    public function test_demo_throttle_is_bypassed_when_demo_mode_is_disabled(): void
    {
        config(['portfolio.locked' => false, 'portfolio.demo' => false]);

        $this
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.13'])
            ->get('/login')
            ->assertOk();

        $this->assertSame(0, RateLimiter::attempts('portfolio-demo:login.post:' . sha1('198.51.100.13')));

        config(['portfolio.locked' => true, 'portfolio.demo' => false]);

        $this
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.13'])
            ->post('/login')
            ->assertNotFound();

        $this->assertSame(0, RateLimiter::attempts('portfolio-demo:login.post:' . sha1('198.51.100.13')));
    }
}
