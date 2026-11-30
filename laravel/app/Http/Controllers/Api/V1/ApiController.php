<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class ApiController extends Controller
{
    /** Находит пользователя из URL и проверяет, что это текущий авторизованный пользователь */
    protected function ownUser(Request $request, $userId): User|JsonResponse
    {
        $user = User::find($userId);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ((int) $request->user()->id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $user;
    }
}