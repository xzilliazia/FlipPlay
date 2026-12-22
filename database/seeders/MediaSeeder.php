<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MediaSeeder extends Seeder
{
    private const SEEDED_ACCOUNT_PASSWORD = 'Password123!';

    /**
     * Seed 14 unique-cover catalog items along with standard user and creator accounts.
     */
    public function run(): void
    {
        $creatorAccount = $this->seedUserAccount('FlipPlay Creator', 'creator@flipplay.test', 'creator');
        $collectorUser = $this->seedUserAccount('Media Collector', 'collector@flipplay.test', 'user');

        $this->seedMediaCatalog($creatorAccount);

        $mediaIds = Media::query()->orderBy('id')->pluck('id');
        $collectorUser->media()->sync($mediaIds->take(3));
    }

    /**
     * Create or update a seeded user account with an explicit role assignment.
     */
    private function seedUserAccount(string $name, string $email, string $role): User
    {
        $account = User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => self::SEEDED_ACCOUNT_PASSWORD]
        );
        $account->forceFill(['role' => $role])->save();

        return $account;
    }

    /**
     * Upsert unique-cover media catalog entries and assign storage-backed entries to the creator account.
     */
    private function seedMediaCatalog(User $creatorAccount): void
    {
        $catalogItems = File::json(database_path('seeders/data/media.json'));

        foreach ($catalogItems as $catalogItem) {
            $isStorageCover = str_starts_with((string) $catalogItem['image'], '/storage/media/');

            Media::updateOrCreate(
                ['title' => $catalogItem['title'], 'type' => $catalogItem['type']],
                [
                    'year' => (int) $catalogItem['year'],
                    'score' => (float) $catalogItem['score'],
                    'aura' => $catalogItem['aura'],
                    'description' => $catalogItem['description'],
                    'image' => $catalogItem['image'],
                    'genres' => $catalogItem['genres'] ?? [],
                    'author' => $catalogItem['author'] ?? null,
                    'creator_user_id' => $isStorageCover ? $creatorAccount->id : null,
                ]
            );
        }
    }
}
