<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\FilmResource;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends ApiController
{
    public function index(Request $request)
    {
        $page = max(1, (int) $request->query('page', 1));
        $size = max(1, (int) $request->query('size', 10));
        $category = (int) $request->query('category', 0);
        $country = (int) $request->query('country', 0);
        $search = $request->query('search');

        $sortBy = in_array($request->query('sortBy'), ['name', 'year', 'rating'], true)
            ? $request->query('sortBy') : 'name';
        $sortDir = strtolower((string) $request->query('sortDir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $column = [
            'name' => 'name',
            'year' => 'year_of_issue',
            'rating' => 'ratings_avg_rating',
        ][$sortBy];

        $films = Film::forApi()
            ->when($category > 0, fn ($q) =>
                $q->whereHas('categories', fn ($c) => $c->where('categories.id', $category)))
            ->when($country > 0, fn ($q) => $q->where('country_id', $country))
            ->when(filled($search), fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->orderBy($column, $sortDir)
            ->orderBy('id')
            ->paginate($size, ['*'], 'page', $page);

        return response()->json([
            'page' => $page,
            'size' => $films->count(),
            'total' => $films->total(),
            'films' => FilmResource::collection($films->items())->resolve(),
        ]);
    }

    public function show($id)
    {
        $film = Film::forApi()->find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json(FilmResource::make($film)->resolve());
    }
}