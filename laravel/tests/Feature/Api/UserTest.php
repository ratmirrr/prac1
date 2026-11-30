<?php

namespace Tests\Feature\Api;

use App\Models\RatingFilm;
use App\Models\ReviewFilm;

class UserTest extends ApiTestCase
{
    public function test_show_requires_authentication(): void
    {
        $user = $this->makeUser();

        $this->getJson('/api/v1/users/' . $user->id)->assertUnauthorized();
    }

    public function test_show_returns_user_data(): void
    {
        $user = $this->makeUser([
            'name' => 'Ivanov Ivan',
            'email' => 'ivanov@ivan.kz',
            'birthday' => '2006-04-15',
            'gender_id' => 1,
        ]);
        $film = $this->makeFilm();
        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Nice', 'approved' => false]);
        RatingFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'rating' => 5]);

        $this->asUser($user)
            ->getJson('/api/v1/users/' . $user->id)
            ->assertOk()
            ->assertExactJson([
                'id' => $user->id,
                'fio' => 'Ivanov Ivan',
                'email' => 'ivanov@ivan.kz',
                'birthday' => '2006-04-15',
                'gender' => ['id' => 1, 'name' => 'Мужской'],
                'reviewCount' => 1,
                'ratingCount' => 1,
            ]);
    }

    public function test_show_unknown_user_returns_404(): void
    {
        $this->asUser($this->makeUser())
            ->getJson('/api/v1/users/9999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'User not found']);
    }

    public function test_update_changes_user_data(): void
    {
        $user = $this->makeUser(['email' => 'old@ivan.kz']);

        $this->asUser($user)
            ->putJson('/api/v1/users', [
                'fio' => 'New Name',
                'email' => 'old@ivan.kz', // свой email не считается дубликатом
                'birthday' => '2000-01-02',
                'gender_id' => 2,
            ])
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'gender_id' => 2,
        ]);
    }

    public function test_update_validation_errors(): void
    {
        $this->asUser($this->makeUser())
            ->putJson('/api/v1/users', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['fio', 'email', 'birthday', 'gender_id']);
    }

    public function test_update_rejects_email_of_another_user(): void
    {
        $this->makeUser(['email' => 'taken@ivan.kz']);
        $user = $this->makeUser();

        $this->asUser($user)
            ->putJson('/api/v1/users', [
                'fio' => 'Ivanov Ivan',
                'email' => 'taken@ivan.kz',
                'birthday' => '2000-01-02',
                'gender_id' => 1,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_delete_soft_deletes_user_and_removes_tokens(): void
    {
        $user = $this->makeUser();

        $this->asUser($user)
            ->deleteJson('/api/v1/users')
            ->assertNoContent();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}