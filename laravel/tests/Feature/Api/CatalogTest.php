<?php

namespace Tests\Feature\Api;

use App\Models\Category;

class CatalogTest extends ApiTestCase
{
    public function test_categories_list(): void
    {
        $action = Category::create(['name' => 'Action']);
        $western = Category::create(['name' => 'Western', 'parent_id' => $action->id]);
        $this->makeFilm()->categories()->attach($western->id);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonPath('categories.0.name', 'Action')
            ->assertJsonPath('categories.0.parentCategory', null)
            ->assertJsonPath('categories.0.filmCount', 0)
            ->assertJsonPath('categories.1.name', 'Western')
            ->assertJsonPath('categories.1.parentCategory.id', $action->id)
            ->assertJsonPath('categories.1.parentCategory.name', 'Action')
            ->assertJsonPath('categories.1.filmCount', 1);
    }

    public function test_countries_list(): void
    {
        $this->makeFilm();
        $this->makeFilm();

        $this->getJson('/api/v1/countries')
            ->assertOk()
            ->assertJsonPath('countries.0.name', 'Россия')
            ->assertJsonPath('countries.0.filmCount', 2);
    }

    public function test_genders_list(): void
    {
        $this->getJson('/api/v1/genders')
            ->assertOk()
            ->assertJsonCount(2, 'genders')
            ->assertJsonPath('genders.0.name', 'Мужской')
            ->assertJsonPath('genders.1.name', 'Женский');
    }
}