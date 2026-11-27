<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\RatingFilm;
use App\Models\ReviewFilm;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Пользователи
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $users = User::factory(10)->create();

        // Страны и жанры
        $countries = collect(['США', 'Россия', 'Франция', 'Великобритания', 'Япония', 'Южная Корея'])
            ->map(fn ($n) => Country::create(['name' => $n]));

        $categories = collect(['Боевик', 'Драма', 'Комедия', 'Фантастика', 'Ужасы', 'Триллер', 'Мелодрама', 'Аниме'])
            ->map(fn ($n) => Category::create(['name' => $n]));

        // Фильмы
        $films = collect();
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
            $films->push($film);
        }

        // Отзывы
        $texts = [
            'Отличный фильм, рекомендую!',
            'Неплохо, но концовка слабая.',
            'Не понравилось, ожидал большего.',
            'Сильная актёрская игра и сюжет.',
            'Посмотрел на одном дыхании.',
        ];
        for ($i = 0; $i < 40; $i++) {
            ReviewFilm::create([
                'film_id' => $films->random()->id,
                'user_id' => $users->random()->id,
                'text' => collect($texts)->random(),
                'approved' => (bool) rand(0, 1),
            ]);
        }

        // Оценки (один пользователь — одна оценка на фильм)
        foreach ($users as $user) {
            foreach ($films->random(8) as $film) {
                RatingFilm::create([
                    'film_id' => $film->id,
                    'user_id' => $user->id,
                    'rating' => rand(1, 10),
                ]);
            }
        }

        // Несколько удалённых пользователей, чтобы было что восстанавливать
        User::factory(3)->create()->each->delete();
    }
}