<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\ReviewFilm;
use Illuminate\Http\Request;

class ReviewFilmController extends Controller
{
    /** Все отзывы или отзывы выбранного фильма (?film_id=) */
    public function index(Request $request)
    {
        $reviews = ReviewFilm::with(['film', 'user'])
            ->when($request->filled('film_id'), fn ($q) =>
                $q->where('film_id', $request->film_id))
            ->when($request->status === 'approved', fn ($q) => $q->where('approved', true))
            ->when($request->status === 'pending', fn ($q) => $q->where('approved', false))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('reviews.index', [
            'reviews' => $reviews,
            'films' => Film::orderBy('name')->get(),
            'film' => $request->filled('film_id') ? Film::find($request->film_id) : null,
        ]);
    }

    /** Одобрение отзыва */
    public function approved(ReviewFilm $review)
    {
        $review->update(['approved' => true]);

        return back()->with('success', 'Отзыв одобрен');
    }

    /** Удаление отзыва */
    public function destroy(ReviewFilm $review)
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён');
    }
}