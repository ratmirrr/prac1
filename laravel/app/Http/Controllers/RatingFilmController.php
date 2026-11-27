<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\RatingFilm;
use Illuminate\Http\Request;

class RatingFilmController extends Controller
{
    /** Все оценки или оценки выбранного фильма (?film_id=) */
    public function index(Request $request)
    {
        $query = RatingFilm::with(['film', 'user'])
            ->when($request->filled('film_id'), fn ($q) =>
                $q->where('film_id', $request->film_id));

        $average = round((clone $query)->avg('rating'), 2);
        $count = (clone $query)->count();

        $ratings = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('ratings.index', [
            'ratings' => $ratings,
            'films' => Film::orderBy('name')->get(),
            'film' => $request->filled('film_id') ? Film::find($request->film_id) : null,
            'average' => $average,
            'count' => $count,
        ]);
    }

    /** Удаление оценки */
    public function destroy(RatingFilm $rating)
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена');
    }
}