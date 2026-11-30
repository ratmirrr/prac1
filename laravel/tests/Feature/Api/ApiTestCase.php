<?php

namespace Tests\Feature\Api;

use App\Models\Country;
use App\Models\Film;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;

    protected function makeUser(array $attrs = []): User
    {
        return User::factory()->create($attrs);
    }

    /** Подставляет реальный Bearer токен пользователя */
    protected function asUser(User $user): static
    {
        return $this->withToken($user->createToken('test')->plainTextToken);
    }

    protected function makeCountry(string $name = 'Россия'): Country
    {
        return Country::firstOrCreate(['name' => $name]);
    }

    protected function makeFilm(array $attrs = []): Film
    {
        return Film::create(array_merge([
            'name' => 'Film ' . Str::random(6),
            'country_id' => $this->makeCountry()->id,
            'duration' => 120,
            'year_of_issue' => 2020,
            'age' => 16,
            'link_img' => null,
            'link_kinopoisk' => null,
            'link_video' => 'https://example.com/video',
        ], $attrs));
    }
}