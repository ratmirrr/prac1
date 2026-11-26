<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $countries = collect(['США', 'Россия', 'Франция', 'Великобритания', 'Япония', 'Южная Корея',])
            ->map(fn ($n) => Country::create(['name' => $n]));

        $categories = collect(['Боевик', 'Драма', 'Комедия', 'Фантастика', 'Ужасы', 'Триллер', 'Мелодрама',])
            ->map(fn ($n) => Category::create(['name' => $n]));

        for ($i = 1; $i <= 25; $i++) {
            $film = Film::create([
                'name' => "Фильм №$i",
                'country_id' => $countries->random()->id,
                'duration' => rand(80, 180),
                'year_of_issue' => rand(1995, 2025),
                'age' => collect([0, 6, 12, 16, 18])->random(),
                'link_img' => null,
                'link_kinopoisk' => 'https://www.kinopoisk.ru/',
                'link_video' => null,
            ]);
            $film->categories()->attach($categories->random(rand(1, 3))->pluck('id'));
        }
    }
}