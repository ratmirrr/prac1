<?php

namespace Tests\Feature\Api;

use App\Models\ReviewFilm;

class FilmReviewsTest extends ApiTestCase
{
    public function test_returns_only_approved_reviews(): void
    {
        $user = $this->makeUser(['name' => 'Ivanov Ivan']);
        $film = $this->makeFilm();

        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Very Good!', 'approved' => true]);
        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Not approved', 'approved' => false]);

        $this->getJson("/api/v1/films/{$film->id}/reviews")
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.message', 'Very Good!')
            ->assertJsonPath('reviews.0.user.id', $user->id)
            ->assertJsonPath('reviews.0.user.fio', 'Ivanov Ivan')
            ->assertJsonStructure(['reviews' => [['id', 'user' => ['id', 'fio'], 'message', 'created_at']]]);
    }

    public function test_unknown_film_returns_404(): void
    {
        $this->getJson('/api/v1/films/9999/reviews')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Film not found']);
    }
}