<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeMedia(string $title = 'Interstellar', array $extra = []): Media
    {
        return Media::create($extra + [
            'title' => $title,
            'type'  => 'film',
            'genre' => 'Sci-Fi',
        ]);
    }

    private function makeUser(string $name = 'Budi'): User
    {
        return User::create([
            'name'     => $name,
            'email'    => strtolower($name) . '@flipplay.test',
            'password' => 'password',
        ]);
    }

    // ---------- CRUD Media ----------

    public function test_index_returns_paginated_list_and_supports_search(): void
    {
        $this->makeMedia('Interstellar');
        $this->makeMedia('Parasite', ['genre' => 'Thriller']);

        $this->getJson('/api/media')->assertOk()->assertJsonCount(2, 'data');

        $this->getJson('/api/media?search=para')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Parasite');
    }

    public function test_store_creates_media_with_201(): void
    {
        $this->postJson('/api/media', [
            'title' => 'Your Name', 'type' => 'anime', 'genre' => 'Romance', 'release_year' => 2016,
        ])->assertCreated()->assertJsonPath('data.title', 'Your Name');

        $this->assertDatabaseHas('media', ['title' => 'Your Name']);
    }

    public function test_store_rejects_empty_and_duplicate_title_with_422(): void
    {
        $this->postJson('/api/media', ['type' => 'film', 'genre' => 'Drama'])
            ->assertStatus(422)->assertJsonValidationErrors('title');

        $this->makeMedia('Interstellar');

        $this->postJson('/api/media', ['title' => 'Interstellar', 'type' => 'film', 'genre' => 'Sci-Fi'])
            ->assertStatus(422)->assertJsonValidationErrors('title');
    }

    public function test_422_is_json_even_without_accept_header(): void
    {
        $this->post('/api/media', [])->assertStatus(422);
    }

    public function test_store_rejects_unknown_type(): void
    {
        $this->postJson('/api/media', ['title' => 'X', 'type' => 'podcast', 'genre' => 'Y'])
            ->assertStatus(422)->assertJsonValidationErrors('type');
    }

    public function test_show_returns_media_with_users_and_404_when_missing(): void
    {
        $media = $this->makeMedia();
        $user  = $this->makeUser();
        $user->media()->attach($media->id);

        $this->getJson("/api/media/{$media->id}")
            ->assertOk()
            ->assertJsonPath('data.users_count', 1)
            ->assertJsonPath('data.users.0.name', 'Budi');

        $this->getJson('/api/media/9999')->assertNotFound();
    }

    public function test_patch_updates_partially_and_keeps_own_title_valid(): void
    {
        $media = $this->makeMedia('Interstellar');

        $this->patchJson("/api/media/{$media->id}", ['title' => 'Interstellar', 'genre' => 'Drama'])
            ->assertOk()->assertJsonPath('data.genre', 'Drama');

        $this->patchJson("/api/media/{$media->id}", ['genre' => 'Space'])
            ->assertOk()->assertJsonPath('data.title', 'Interstellar');
    }

    public function test_destroy_deletes_media_and_its_pivot_rows(): void
    {
        $media = $this->makeMedia();
        $user  = $this->makeUser();
        $user->media()->attach($media->id);

        $this->deleteJson("/api/media/{$media->id}")->assertOk();

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        $this->assertDatabaseCount('media_user', 0);
    }

    // ---------- Koleksi pengguna (custom action) ----------

    public function test_add_to_collection_then_duplicate_returns_409(): void
    {
        $media = $this->makeMedia();
        $user  = $this->makeUser();

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $media->id])
            ->assertCreated();

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $media->id])
            ->assertStatus(409);

        $this->assertDatabaseCount('media_user', 1);
    }

    public function test_add_to_collection_validates_media_id(): void
    {
        $user = $this->makeUser();

        $this->postJson("/api/users/{$user->id}/collection", [])
            ->assertStatus(422)->assertJsonValidationErrors('media_id');

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => 9999])
            ->assertStatus(422)->assertJsonValidationErrors('media_id');
    }

    public function test_user_detail_and_collection_show_media(): void
    {
        $media = $this->makeMedia();
        $user  = $this->makeUser();
        $user->media()->attach($media->id);

        $this->getJson("/api/users/{$user->id}")
            ->assertOk()
            ->assertJsonPath('data.media_count', 1)
            ->assertJsonPath('data.media.0.title', 'Interstellar');

        $this->getJson("/api/users/{$user->id}/collection")
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Interstellar');
    }

    public function test_remove_from_collection_then_404_when_not_in_collection(): void
    {
        $media = $this->makeMedia();
        $user  = $this->makeUser();
        $user->media()->attach($media->id);

        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")->assertOk();
        $this->assertDatabaseCount('media_user', 0);

        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")->assertNotFound();
    }
}
