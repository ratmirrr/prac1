<?php

namespace Tests\Feature\Api;

use App\Models\ReviewFilm;

class UserReviewTest extends ApiTestCase
{
    public function test_store_creates_review(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);

        $this->asUser($user)
            ->postJson("/api/v1/users/{$user->id}/reviews", ['film_id' => $film->id, 'message' => 'Very Good!'])
            ->assertCreated()
            ->assertJsonPath('film.id', $film->id)
            ->assertJsonPath('film.name', 'Black Mirror')
            ->assertJsonPath('message', 'Very Good!')
            ->assertJsonPath('is_approved', 0)
            ->assertJsonStructure(['id', 'film' => ['id', 'name'], 'message', 'is_approved', 'created_at']);

        $this->assertDatabaseHas('review_films', ['user_id' => $user->id, 'film_id' => $film->id, 'text' => 'Very Good!']);
    }

    public function test_store_validation_errors(): void
    {
        $user = $this->makeUser();

        $this->asUser($user)
            ->postJson("/api/v1/users/{$user->id}/reviews", ['film_id' => 9999, 'message' => 'abc'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['film_id', 'message']);
    }

    public function test_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->getJson("/api/v1/users/{$user->id}/reviews")->assertUnauthorized();
    }

    public function test_index_returns_user_reviews_including_unapproved(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();
        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Approved one', 'approved' => true]);
        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Pending one', 'approved' => false]);
        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $this->makeUser()->id, 'text' => 'Someone else', 'approved' => true]);

        $this->asUser($user)
            ->getJson("/api/v1/users/{$user->id}/reviews")
            ->assertOk()
            ->assertJsonCount(2, 'reviews')
            ->assertJsonPath('reviews.0.is_approved', 1)
            ->assertJsonPath('reviews.1.is_approved', 0);
    }

    public function test_index_unknown_user_returns_404(): void
    {
        $this->asUser($this->makeUser())
            ->getJson('/api/v1/users/9999/reviews')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_cannot_access_another_users_reviews(): void
    {
        $other = $this->makeUser();

        $this->asUser($this->makeUser())
            ->getJson("/api/v1/users/{$other->id}/reviews")
            ->assertForbidden();
    }

    public function test_destroy_soft_deletes_review(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm();
        $review = ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Delete me', 'approved' => true]);

        $this->asUser($user)
            ->deleteJson("/api/v1/users/{$user->id}/reviews/{$review->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('review_films', ['id' => $review->id]);
    }

    public function test_destroy_unknown_review_returns_404(): void
    {
        $user = $this->makeUser();

        $this->asUser($user)
            ->deleteJson("/api/v1/users/{$user->id}/reviews/9999")
            ->assertNotFound()
            ->assertExactJson(['message' => 'Review not found']);
    }

    public function test_destroy_unknown_user_returns_404(): void
    {
        $this->asUser($this->makeUser())
            ->deleteJson('/api/v1/users/9999/reviews/1')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }
}