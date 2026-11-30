<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\RatingFilm;
use App\Models\ReviewFilm;

class FilmTest extends ApiTestCase
{
    public function test_list_returns_structure_with_defaults(): void
    {
        $this->makeFilm();
        $this->makeFilm();

        $this->getJson('/api/v1/films')
            ->assertOk()
            ->assertJsonPath('page', 1)
            ->assertJsonPath('size', 2)
            ->assertJsonPath('total', 2)
            ->assertJsonStructure(['films' => [[
                'id', 'name', 'duration', 'year_of_issue', 'age', 'link_img',
                'link_kinopoisk', 'link_video', 'created_at',
                'country' => ['id', 'name'],
                'categories',
                'ratingAvg', 'reviewCount',
            ]]]);
    }

    public function test_pagination(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->makeFilm();
        }

        $this->getJson('/api/v1/films?size=5&page=2')
            ->assertOk()
            ->assertJsonPath('page', 2)
            ->assertJsonPath('size', 5)
            ->assertJsonPath('total', 15)
            ->assertJsonCount(5, 'films');
    }

    public function test_default_sort_by_name_asc(): void
    {
        $this->makeFilm(['name' => 'B film']);
        $this->makeFilm(['name' => 'A film']);

        $this->getJson('/api/v1/films')
            ->assertJsonPath('films.0.name', 'A film')
            ->assertJsonPath('films.1.name', 'B film');
    }

    public function test_search_by_name(): void
    {
        $this->makeFilm(['name' => 'Matrix']);
        $this->makeFilm(['name' => 'Avatar']);

        $this->getJson('/api/v1/films?search=matr')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.name', 'Matrix');
    }

    public function test_filter_by_country(): void
    {
        $usa = $this->makeCountry('США');
        $this->makeFilm(['name' => 'US film', 'country_id' => $usa->id]);
        $this->makeFilm(['name' => 'RU film']);

        $this->getJson('/api/v1/films?country=' . $usa->id)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.name', 'US film');
    }

    public function test_filter_by_category(): void
    {
        $drama = Category::create(['name' => 'Drama']);
        $f1 = $this->makeFilm(['name' => 'Drama film']);
        $this->makeFilm(['name' => 'Other film']);
        $f1->categories()->attach($drama->id);

        $this->getJson('/api/v1/films?category=' . $drama->id)
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.name', 'Drama film')
            ->assertJsonPath('films.0.categories.0.name', 'Drama');
    }

    public function test_sort_by_year_desc(): void
    {
        $this->makeFilm(['name' => 'Old', 'year_of_issue' => 1999]);
        $this->makeFilm(['name' => 'New', 'year_of_issue' => 2024]);

        $this->getJson('/api/v1/films?sortBy=year&sortDir=desc')
            ->assertJsonPath('films.0.name', 'New');
    }

    public function test_sort_by_rating_desc(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $low = $this->makeFilm(['name' => 'Low']);
        $high = $this->makeFilm(['name' => 'High']);

        RatingFilm::create(['film_id' => $low->id, 'user_id' => $user->id, 'rating' => 2]);
        RatingFilm::create(['film_id' => $high->id, 'user_id' => $user->id, 'rating' => 5]);
        RatingFilm::create(['film_id' => $high->id, 'user_id' => $other->id, 'rating' => 4]);

        $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')
            ->assertJsonPath('films.0.name', 'High')
            ->assertJsonPath('films.0.ratingAvg', 4.5);
    }

    public function test_show_returns_film(): void
    {
        $user = $this->makeUser();
        $film = $this->makeFilm(['name' => 'Black Mirror']);
        RatingFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'rating' => 4]);
        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Good', 'approved' => true]);
        ReviewFilm::create(['film_id' => $film->id, 'user_id' => $user->id, 'text' => 'Hidden', 'approved' => false]);

        $response = $this->getJson('/api/v1/films/' . $film->id)
            ->assertOk()
            ->assertJsonPath('id', $film->id)
            ->assertJsonPath('name', 'Black Mirror')
            ->assertJsonPath('ratingAvg', 4)
            ->assertJsonPath('reviewCount', 1)
            ->assertJsonPath('link_img', null);

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/',
            $response->json('created_at')
        );
    }

    public function test_show_returns_404_for_unknown_film(): void
    {
        $this->getJson('/api/v1/films/9999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Film not found']);
    }
}