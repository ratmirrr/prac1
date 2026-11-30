<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends ApiController
{
    public function show($id)
    {
        $user = User::with('gender')->find($id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'id' => $user->id,
            'fio' => $user->name,
            'email' => $user->email,
            'birthday' => $user->birthday?->format('Y-m-d'),
            'gender' => $user->gender
                ? ['id' => $user->gender->id, 'name' => $user->gender->name]
                : null,
            'reviewCount' => $user->reviews()->count(),
            'ratingCount' => $user->ratings()->count(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'fio' => 'required|string|min:2|max:150',
            'email' => ['required', 'email', 'min:4', 'max:50', Rule::unique('users', 'email')->ignore($user->id)],
            'birthday' => 'required|date',
            'gender_id' => 'required|exists:genders,id',
        ]);

        $user->update([
            'name' => $data['fio'],
            'email' => $data['email'],
            'birthday' => $data['birthday'],
            'gender_id' => $data['gender_id'],
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}