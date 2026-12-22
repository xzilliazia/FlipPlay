<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use App\Services\JwtTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_crud_returns_resources_and_status_codes(): void
    {
        $this->authenticateCreator();
        $payload = $this->mediaPayload();

        $this->postJson('/api/media', $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', $payload['title']);

        $media = Media::query()->where('title', $payload['title'])->firstOrFail();

        $this->getJson('/api/media?search=Demo&type=Anime')
            ->assertOk()
            ->assertJsonPath('data.0.id', $media->id)
            ->assertJsonPath('data.0.users', []);

        $this->getJson("/api/media/{$media->id}")
            ->assertOk()
            ->assertJsonPath('data.type', 'Anime');

        $this->patchJson("/api/media/{$media->id}", ['score' => 9.2])
            ->assertOk()
            ->assertJsonPath('data.score', 9.2);

        $this->deleteJson("/api/media/{$media->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_store_validation_returns_422_and_unique_titles_are_scoped_by_type(): void
    {
        $this->authenticateCreator();

        $this->postJson('/api/media', array_merge($this->mediaPayload(), ['title' => '']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $media = Media::create($this->mediaPayload());

        $this->postJson('/api/media', $this->mediaPayload())
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->postJson('/api/media', array_merge($this->mediaPayload(), ['type' => 'Manga']))
            ->assertCreated()
            ->assertJsonPath('data.title', $media->title);
    }

    public function test_update_rejects_a_duplicate_title_and_type_pair(): void
    {
        $this->authenticateCreator();

        $first = Media::create($this->mediaPayload());
        $second = Media::create(array_merge($this->mediaPayload(), [
            'title' => 'Another Demo Title',
        ]));
        Media::create(array_merge($this->mediaPayload(), [
            'title' => 'Another Demo Title',
            'type' => 'Manga',
        ]));

        $this->patchJson("/api/media/{$second->id}", ['title' => $first->title])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->patchJson("/api/media/{$second->id}", ['type' => 'Manga'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type']);
    }

    public function test_user_can_attach_list_and_detach_media_with_duplicate_protection(): void
    {
        $user = User::factory()->create();
        $media = Media::create($this->mediaPayload());
        $url = "/api/users/{$user->id}/collection/{$media->id}";

        $this->postJson($url)
            ->assertCreated()
            ->assertJsonPath('data.users.0.id', $user->id);

        $this->postJson($url)
            ->assertStatus(409)
            ->assertJsonPath('message', 'Media is already in this user collection.');

        $this->getJson("/api/users/{$user->id}/collection")
            ->assertOk()
            ->assertJsonPath('data.0.id', $media->id);

        $this->getJson('/api/users')
            ->assertOk()
            ->assertJsonPath('data.0.media.0.id', $media->id);

        $this->deleteJson($url)
            ->assertOk()
            ->assertJsonPath('message', 'Media removed from the user collection.');

        $this->deleteJson($url)
            ->assertNotFound();
    }

    /**
     * @return array<string, mixed>
     */
    private function mediaPayload(): array
    {
        return [
            'title' => 'FlipPlay Demo Title',
            'type' => 'Anime',
            'year' => 2025,
            'score' => 8.8,
            'aura' => 'high-energy',
            'description' => 'A demo title used to verify the FlipPlay API.',
            'image' => 'Assets/images/Anime.jpg',
            'genres' => ['Action', 'Adventure'],
            'author' => 'FlipPlay Team',
        ];
    }

    private function authenticateCreator(): void
    {
        $creator = User::factory()->create();
        $creator->forceFill(['role' => 'creator'])->save();

        $this->withToken(app(JwtTokenService::class)->issue($creator)['token']);
    }
}
