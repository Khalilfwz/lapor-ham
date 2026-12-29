<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class AuthLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_default_to_indonesian_when_unlocked(): void
    {
        config(['portfolio.locked' => false]);

        $pages = [
            '/login' => 'Selamat Datang Kembali',
            '/register' => 'Buat Akun Baru',
            '/lupa-sandi' => 'Lupa Kata Sandi?',
            '/reset-sandi/dummy-token' => 'Atur Ulang Kata Sandi',
        ];

        foreach ($pages as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertSee('<html lang="id"', false);
            $response->assertSee($expectedText, false);
        }
    }

    public function test_auth_pages_render_english_and_preserve_lang_query_on_actions_and_links(): void
    {
        config(['portfolio.locked' => false]);

        $login = $this->get('/login?lang=en');
        $login->assertOk();
        $login->assertSee('<html lang="en"', false);
        $login->assertSee('Welcome Back', false);
        $login->assertSee('action="' . route('login.post', ['lang' => 'en']) . '"', false);
        $login->assertSee('href="' . route('register', ['lang' => 'en']) . '"', false);
        $login->assertSee('href="' . route('password.request', ['lang' => 'en']) . '"', false);

        $register = $this->get('/register?lang=en');
        $register->assertOk();
        $register->assertSee('<html lang="en"', false);
        $register->assertSee('Create a New Account', false);
        $register->assertSee('action="' . route('register.post', ['lang' => 'en']) . '"', false);
        $register->assertSee('href="' . route('login', ['lang' => 'en']) . '"', false);

        $forgot = $this->get('/lupa-sandi?lang=en');
        $forgot->assertOk();
        $forgot->assertSee('<html lang="en"', false);
        $forgot->assertSee('Forgot Password?', false);
        $forgot->assertSee('action="' . route('password.email', ['lang' => 'en']) . '"', false);

        $reset = $this->get('/reset-sandi/dummy-token?email=user%40example.com&lang=en');
        $reset->assertOk();
        $reset->assertSee('<html lang="en"', false);
        $reset->assertSee('Reset Password', false);
        $reset->assertSee('action="' . route('password.update', ['lang' => 'en']) . '"', false);
        $reset->assertSee('email=user%40example.com', false);
    }

    public function test_invalid_lang_values_on_login_safely_fallback_to_indonesian(): void
    {
        config(['portfolio.locked' => false]);

        foreach (['/login?lang=fr', '/login?lang[]=en'] as $uri) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertSee('<html lang="id"', false);
            $response->assertSee('Selamat Datang Kembali', false);
        }
    }

    public function test_language_switcher_on_login_targets_login_path_not_home(): void
    {
        config(['portfolio.locked' => false]);

        $response = $this->get('/login?lang=en');
        $response->assertOk();
        $response->assertSee('href="' . url('/login') . '"', false);
        $response->assertSee('href="' . url('/login?lang=en') . '"', false);
    }

    public function test_auth_pages_return_404_with_lang_en_when_portfolio_lock_is_enabled(): void
    {
        config(['portfolio.locked' => true]);

        $this->get('/login?lang=en')->assertNotFound();
        $this->get('/register?lang=en')->assertNotFound();
    }

    public function test_invalid_login_in_english_renders_inline_error_without_empty_alert_heading(): void
    {
        config(['portfolio.locked' => false]);

        $response = $this->followingRedirects()
            ->from('/login?lang=en')
            ->post('/login?lang=en', [
                'email' => 'salah@laporham.id',
                'password' => 'Salah1234',
            ]);

        $response->assertOk();
        $response->assertSee('<html lang="en"', false);
        $response->assertSee('The email or password you entered does not match our records.');
        $response->assertDontSee('Please review your input:');
        $response->assertDontSee('Periksa kembali data Anda:');
        $response->assertDontSee('data-auth-alerts', false);
        $response->assertDontSee('data-toast', false);
    }

    public function test_unhandled_field_error_on_reset_renders_summary_heading_with_list_item(): void
    {
        config(['portfolio.locked' => false]);

        $response = $this->followingRedirects()
            ->from('/reset-sandi/dummy-token?lang=en')
            ->post(route('password.update', ['lang' => 'en']), [
                'token' => '',
                'email' => 'user@example.com',
                'password' => 'StrongPass1',
                'password_confirmation' => 'StrongPass1',
            ]);

        $response->assertOk();
        $response->assertSee('<html lang="en"', false);
        $response->assertSee('data-auth-alerts', false);
        $response->assertSeeInOrder([
            'Please review your input:',
            '<ul',
            'The token field is required.',
            '</ul>',
        ], false);
        $response->assertDontSee('Periksa kembali data Anda:');
        $response->assertDontSee('data-toast', false);
    }

    public function test_forgot_password_in_english_renders_flashed_status_in_right_column(): void
    {
        config(['portfolio.locked' => false]);

        $statusMessage = 'If that email address is registered in our system, a password reset link has been prepared.';

        $response = $this->withSession(['status' => $statusMessage])
            ->get('/lupa-sandi?lang=en');

        $response->assertOk();
        $response->assertSee('<html lang="en"', false);
        $response->assertSee($statusMessage);
        $response->assertSee('data-auth-alerts', false);
        $response->assertDontSee('Periksa kembali data Anda:');
        $response->assertDontSee('data-toast', false);
    }
}