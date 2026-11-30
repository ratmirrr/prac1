<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\RatingResource;
use App\Models\RatingFilm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RatingController extends ApiController
{
    /** GET /users/{userId}/ratings */
    public function index(Request $request, $userId)
    {
        $user = $this->ownUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $ratings = $user->ratings()->with('film')->orderBy('id')->get();

        return response()->json([
            'ratings' => RatingResource::collection($ratings)->resolve(),
        ]);
    }

    /** POST /users/{userId}/ratings */
    public function store(Request $request, $userId)
    {
        $user = $this->ownUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $data = $request->validate([
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => 'required|integer|min:1|max:5',
        ]);

        if ($user->ratings()->where('film_id', $data['film_id'])->exists()) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = RatingFilm::create([
            'film_id' => $data['film_id'],
            'user_id' => $user->id,
            'rating' => $data['ball'],
        ]);

        return response()->json(RatingResource::make($rating->load('film'))->resolve(), 201);
    }

    /** DELETE /users/{userId}/ratings/{id} */
    public function destroy(Request $request, $userId, $id)
    {
        $user = $this->ownUser($request, $userId);
        if ($user instanceof JsonResponse) {
            return $user;
        }

        $rating = $user->ratings()->find($id);

        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent();
    }
}