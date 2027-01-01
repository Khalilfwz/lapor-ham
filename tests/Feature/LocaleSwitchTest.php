<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleSwitchTest extends TestCase
{
    public function test_home_defaults_to_indonesian_locale(): void
    {
        config(['portfolio.locked' => true]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<html lang="id"', false);
        $response->assertSee('Suarakan Kebenaran,', false);
    }

    public function test_home_renders_english_when_lang_query_is_en_and_locked(): void
    {
        config(['portfolio.locked' => true]);

        $response = $this->get('/?lang=en');

        $response->assertOk();
        $response->assertSee('<html lang="en"', false);
        $response->assertSee('Speak the Truth,', false);
        $response->assertDontSee('/login', false);
        $response->assertDontSee('/register', false);
        $response->assertDontSee('/laporan/buat', false);
        $response->assertDontSee('/laporan-saya', false);
        $response->assertDontSee('/profil', false);
        $response->assertDontSee('/admin', false);
    }

    public function test_invalid_lang_values_safely_fallback_to_indonesian(): void
    {
        config(['portfolio.locked' => true]);

        foreach (['/?lang=fr', '/?lang=../../etc/passwd', '/?lang[]=en'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee('<html lang="id"', false);
            $response->assertSee('Suarakan Kebenaran,', false);
        }
    }
}