<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'duration' => 'required|integer|min:1|max:1000',
            'year_of_issue' => 'required|integer|min:1888|max:' . (date('Y') + 5),
            'age' => 'required|integer|min:0|max:21',
            'link_img' => 'nullable|url|max:255',
            'link_kinopoisk' => 'nullable|url|max:255',
            'link_video' => 'nullable|url|max:255',
        ];
    }

    /** Список с фильтрацией и пагинацией */
    public function index(Request $request)
    {
        $films = Film::with(['country', 'categories'])
            ->when($request->filled('country_id'), fn ($q) =>
                $q->where('country_id', $request->country_id))
            ->when($request->filled('category_id'), fn ($q) =>
                $q->whereHas('categories', fn ($c) =>
                    $c->where('categories.id', $request->category_id)))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Форма добавления */
    public function create()
    {
        return view('films.create', [
            'film' => new Film(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    /** Сохранение нового фильма */
    public function store(Request $request)
    {
        Film::create($request->validate($this->rules()));

        return redirect()->route('films.index')->with('success', 'Фильм добавлен');
    }

    /** Форма изменения */
    public function edit(Film $film)
    {
        return view('films.edit', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    /** Обновление фильма */
    public function update(Request $request, Film $film)
    {
        $film->update($request->validate($this->rules()));

        return redirect()->route('films.index')->with('success', 'Фильм изменён');
    }

    /** Удаление фильма */
    public function destroy(Film $film)
    {
        $film->delete();

        return redirect()->route('films.index')->with('success', 'Фильм удалён');
    }
}