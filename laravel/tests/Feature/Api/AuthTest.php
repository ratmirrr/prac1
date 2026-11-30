<?php

namespace Tests\Feature\Api;

class AuthTest extends ApiTestCase
{
    private function payload(array $override = []): array
    {
        return array_merge([
            'fio' => 'Ivanov Ivan',
            'email' => 'ivanov@ivan.kz',
            'password' => 'asdf1234',
            'birthday' => '2006-04-15',
            'gender_id' => 1,
        ], $override);
    }

    public function test_signup_creates_user_and_returns_token(): void
    {
        $this->postJson('/api/v1/auth/signup', $this->payload())
            ->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('fio', 'Ivanov Ivan')
            ->assertJsonStructure(['status', 'token', 'id', 'fio']);

        $this->assertDatabaseHas('users', ['email' => 'ivanov@ivan.kz', 'name' => 'Ivanov Ivan']);
    }

    public function test_signup_validation_errors(): void
    {
        $this->postJson('/api/v1/auth/signup', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
    }

    public function test_signup_rejects_duplicate_email_and_bad_gender(): void
    {
        $this->makeUser(['email' => 'ivanov@ivan.kz']);

        $this->postJson('/api/v1/auth/signup', $this->payload(['gender_id' => 99]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'gender_id']);
    }

    public function test_signin_returns_token(): void
    {
        $user = $this->makeUser(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

        $this->postJson('/api/v1/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234'])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('id', $user->id)
            ->assertJsonStructure(['status', 'token', 'id', 'fio']);
    }

    public function test_signin_with_wrong_password_returns_401(): void
    {
        $this->makeUser(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

        $this->postJson('/api/v1/auth/signin', ['email' => 'ivanov@ivan.kz', 'password' => 'wrong-pass'])
            ->assertStatus(401)
            ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    }

    public function test_signin_with_unknown_email_returns_401(): void
    {
        $this->postJson('/api/v1/auth/signin', ['email' => 'nobody@ivan.kz', 'password' => 'asdf1234'])
            ->assertStatus(401)
            ->assertJsonPath('status', 'invalid');
    }

    public function test_signout_deletes_current_token(): void
    {
        $token = $this->postJson('/api/v1/auth/signup', $this->payload())->json('token');
        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withToken($token)
            ->postJson('/api/v1/auth/signout')
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_signout_requires_authentication(): void
    {
        $this->postJson('/api/v1/auth/signout')->assertUnauthorized();
    }
}