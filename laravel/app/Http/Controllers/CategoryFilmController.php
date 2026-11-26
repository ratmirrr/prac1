<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;

class CategoryFilmController extends Controller
{
    /** Список жанров выбранного фильма */
    public function index(Film $film)
    {
        $film->load('categories');

        return view('category_film.index', compact('film'));
    }

    /** Форма добавления жанра к фильму */
    public function create(Film $film)
    {
        // только те жанры, которых у фильма ещё нет
        $categories = Category::whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();

        return view('category_film.create', compact('film', 'categories'));
    }

    /** Добавление жанра к фильму */
    public function store(Request $request, Film $film)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
        ]);

        $film->categories()->syncWithoutDetaching([$data['category_id']]);

        return redirect()->route('films.categories.index', $film)
            ->with('success', 'Жанр добавлен к фильму');
    }

    /** Удаление жанра у фильма */
    public function destroy(Film $film, Category $category)
    {
        $film->categories()->detach($category->id);

        return redirect()->route('films.categories.index', $film)
            ->with('success', 'Жанр удалён у фильма');
    }
}