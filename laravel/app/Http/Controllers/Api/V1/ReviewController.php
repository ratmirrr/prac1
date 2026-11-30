<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\ReviewResource;
use App\Models\Film;
use App\Models\ReviewFilm;
use App\Support\Iso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends ApiController
{
    /** GET /films/{filmId}/reviews — одобренные отзывы фильма (открытый) */
    public function filmReviews($filmId)
    {
        $film = Film::find($filmId);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('approved', true)
            ->with('user')
            ->orderBy('id')
            ->get();

        return response()->json([
            'reviews' => $reviews->map(fn ($r) => [
                'id' => $r->id,
                'user' => ['id' => $r->user->id, 'fio' => $r->user->name],
                'message' => $r->text,
                'created_at' => Iso::format($r->created_at),
            ])->values(),
        ]);
    }

    /** GET /users/{userId}/reviews */
    public function index(Request $request, $userId)
    {
        $user = $this->ownUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $reviews = $user->reviews()->with('film')->orderBy('id')->get();

        return response()->json([
            'reviews' => ReviewResource::collection($reviews)->resolve(),
        ]);
    }

    /** POST /users/{userId}/reviews */
    public function store(Request $request, $userId)
    {
        $user = $this->ownUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => 'required|string|min:4|max:1024',
        ]);

        $review = ReviewFilm::create([
            'film_id' => $data['film_id'],
            'user_id' => $user->id,
            'text' => $data['message'],
            'approved' => false,
        ]);

        return response()->json(ReviewResource::make($review->load('film'))->resolve(), 201);
    }

    /** DELETE /users/{userId}/reviews/{id} */
    public function destroy(Request $request, $userId, $id)
    {
        $user = $this->ownUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $review = $user->reviews()->find($id);

        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent();
    }
}