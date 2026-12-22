<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use App\Services\JwtTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndCreatorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_login_me_and_logout_revoke_the_bearer_token(): void
    {
        $payload = [
            'name' => 'FlipPlay User',
            'email' => 'user@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'creator',
        ];

        $registered = $this->postJson('/api/register', $payload)
            ->assertCreated()
            ->assertJsonPath('user.role', 'user');

        $this->getJson('/api/media')->assertOk();
        $this->getJson('/api/me')->assertUnauthorized();

        $this->postJson('/api/login', [
            'email' => $payload['email'],
            'password' => $payload['password'],
        ])->assertOk()->assertJsonPath('user.email', $payload['email']);

        $token = $registered->json('token');
        $signature = substr($token, -1) === 'a' ? 'b' : 'a';

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'user');

        $this->withToken(substr($token, 0, -1).$signature)
            ->getJson('/api/me')
            ->assertUnauthorized();

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_creator_studio_is_role_protected_and_scoped_to_its_creator(): void
    {
        $user = User::factory()->create();
        $this->withToken(app(JwtTokenService::class)->issue($user)['token'])
            ->getJson('/api/creator/media')
            ->assertForbidden();

        $creator = User::factory()->create();
        $creator->forceFill(['role' => 'creator'])->save();
        $otherCreator = User::factory()->create();
        $otherCreator->forceFill(['role' => 'creator'])->save();
        $owned = Media::create($this->mediaPayload(['creator_user_id' => $creator->id]));
        $notOwned = Media::create($this->mediaPayload([
            'title' => 'Other Creator Media',
            'creator_user_id' => $otherCreator->id,
        ]));
        $token = app(JwtTokenService::class)->issue($creator)['token'];

        $this->withToken($token)
            ->getJson('/api/creator/media')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $owned->id);

        $created = $this->withToken($token)
            ->postJson('/api/creator/media', $this->mediaPayload(['title' => 'Studio Created Media']))
            ->assertCreated()
            ->json('data.id');

        $this->withToken($token)
            ->patchJson("/api/creator/media/{$created}", ['score' => 9.5])
            ->assertOk()
            ->assertJsonPath('data.score', 9.5);

        $this->withToken($token)
            ->patchJson("/api/creator/media/{$notOwned->id}", ['score' => 9.5])
            ->assertNotFound();

        $this->withToken($token)
            ->deleteJson("/api/creator/media/{$created}")
            ->assertNoContent();

        $this->withToken($token)
            ->deleteJson("/api/creator/media/{$notOwned->id}")
            ->assertNotFound();
    }

    public function test_creator_can_upload_public_images_and_invalid_uploads_are_rejected(): void
    {
        Storage::fake('public');
        $creator = User::factory()->create();
        $creator->forceFill(['role' => 'creator'])->save();
        $media = Media::create($this->mediaPayload(['creator_user_id' => $creator->id]));
        $token = app(JwtTokenService::class)->issue($creator)['token'];
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lWQAAAAASUVORK5CYII=', true);

        $this->withToken($token)
            ->postJson("/api/creator/media/{$media->id}/image", [
                'image' => UploadedFile::fake()->createWithContent('cover.png', $png),
            ])
            ->assertOk()
            ->assertJsonPath('data.id', $media->id);

        $this->assertStringContainsString('/storage/media/', $media->fresh()->image);
        $this->assertCount(1, Storage::disk('public')->allFiles('media'));

        $this->withToken($token)
            ->postJson("/api/creator/media/{$media->id}/image", [
                'image' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('image');

        $this->withToken($token)
            ->postJson("/api/creator/media/{$media->id}/image", [
                'image' => UploadedFile::fake()->createWithContent(
                    'large.png',
                    $png.str_repeat('x', 2 * 1024 * 1024)
                ),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('image');
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function mediaPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Creator Studio Title',
            'type' => 'Anime',
            'year' => 2025,
            'score' => 8.8,
            'aura' => 'high-energy',
            'description' => 'A creator-owned media entry.',
        ], $overrides);
    }
}
