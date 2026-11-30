<?php

namespace Tests\Feature\Api;

use App\Models\RatingFilm;

class UserRatingTest extends ApiTestCase
{
    public function test_store_creates_rating(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);

        $this->asUser($user)
            ->postJson("/api/v1/users/{$user->id}/ratings", ['film_id' => $film->id, 'ball' => 5])
            ->assertCreated()
            ->assertJsonPath('film.name', 'Black Mirror')
            ->assertJsonPath('score', 5)
            ->assertJsonStructure(['id', 'film' => ['id', 'name'], 'score', 'created_at']);

        $this->assertDatabaseHas('rating_films', ['user_id' => $user->id, 'film_id' => $film->id, 'rating' => 5]);
    }

    public function test_store_twice_returns_score_exist(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();
        RatingFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'rating' => 3]);

        $this->asUser($user)
            ->postJson("/api/v1/users/{$user->id}/ratings", ['film_id' => $film->id, 'ball' => 4])
            ->assertStatus(401)
            ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);
    }

    public function test_store_validation_errors(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();

        $this->asUser($user)
            ->postJson("/api/v1/users/{$user->id}/ratings", ['film_id' => $film->id, 'ball' => 6])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ball']);

        $this->postJson("/api/v1/users/{$user->id}/ratings", ['film_id' => 9999, 'ball' => 0])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['film_id', 'ball']);
    }

    public function test_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->getJson("/api/v1/users/{$user->id}/ratings")->assertUnauthorized();
    }

    public function test_index_returns_only_own_ratings(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);
        RatingFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'rating' => 5]);
        RatingFilm::create(['film_id' => $film->id, 'user_id' => $this->makeUser()->id, 'rating' => 1]);

        $this->asUser($user)
            ->getJson("/api/v1/users/{$user->id}/ratings")
            ->assertOk()
            ->assertJsonCount(1, 'ratings')
            ->assertJsonPath('ratings.0.score', 5)
            ->assertJsonPath('ratings.0.film.name', 'Black Mirror');
    }

    public function test_index_unknown_user_returns_404(): void
    {
        $this->asUser($this->makeUser())
            ->getJson('/api/v1/users/9999/ratings')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_destroy_deletes_rating(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();
        $rating = RatingFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'rating' => 5]);

        $this->asUser($user)
            ->deleteJson("/api/v1/users/{$user->id}/ratings/{$rating->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('rating_films', ['id' => $rating->id]);
    }

    public function test_destroy_unknown_rating_returns_404(): void
    {
        $user = $this->makeUser();

        $this->asUser($user)
            ->deleteJson("/api/v1/users/{$user->id}/ratings/9999")
            ->assertNotFound()
            ->assertExactJson(['message' => 'Rating not found']);
    }

    public function test_destroy_unknown_user_returns_404(): void
    {
        $this->asUser($this->makeUser())
            ->deleteJson('/api/v1/users/9999/ratings/1')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }
}