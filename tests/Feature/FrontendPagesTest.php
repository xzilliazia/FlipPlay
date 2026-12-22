<?php

namespace Tests\Feature;

use Database\Seeders\MediaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_frontend_pages_render_centralized_api_base_url_and_scripts(): void
    {
        config(['app.api_base_url' => 'http://127.0.0.1:8000/api']);

        $this->get('/')
            ->assertOk()
            ->assertSee('name="flipplay-api-base-url" content="http://127.0.0.1:8000/api"', false)
            ->assertSee('data-creator-only', false);

        $this->get('/login')
            ->assertOk()
            ->assertSee('id="login-form"', false)
            ->assertSee('/js/auth-pages.js', false);

        $this->get('/register')
            ->assertOk()
            ->assertSee('id="register-form"', false)
            ->assertSee('/js/auth-pages.js', false);

        $this->get('/creator-studio')
            ->assertOk()
            ->assertSee('id="creator-media-list"', false)
            ->assertSee('/creator-studio/create', false)
            ->assertSee('/js/creator-studio.js', false);

        $this->get('/creator-studio/create')
            ->assertOk()
            ->assertSee('id="creator-media-form"', false)
            ->assertSee('/js/creator-studio.js', false);
    }

    public function test_media_seeder_provisions_ready_to_login_user_and_creator_accounts(): void
    {
        $this->seed(MediaSeeder::class);

        $userLogin = $this->postJson('/api/login', [
            'email' => 'collector@flipplay.test',
            'password' => 'Password123!',
        ])->assertOk()->assertJsonPath('user.role', 'user');

        $this->withToken($userLogin->json('token'))
            ->getJson('/api/creator/media')
            ->assertForbidden();

        $creatorLogin = $this->postJson('/api/login', [
            'email' => 'creator@flipplay.test',
            'password' => 'Password123!',
        ])->assertOk()->assertJsonPath('user.role', 'creator');

        $this->withToken($creatorLogin->json('token'))
            ->getJson('/api/creator/media')
            ->assertOk()
            ->assertJsonCount(8, 'data');
    }
}
