<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends ApiController
{
    public function signup(Request $request)
    {
        $data = $request->validate([
            'fio' => 'required|string|min:2|max:150',
            'email' => 'required|email|min:4|max:50|unique:users,email',
            'password' => 'required|string|min:6|max:65536',
            'birthday' => 'required|date',
            'gender_id' => 'required|exists:genders,id',
        ]);

        $user = User::create([
            'name' => $data['fio'],
            'email' => $data['email'],
            'password' => $data['password'], // хешируется кастом 'hashed'
            'birthday' => $data['birthday'],
            'gender_id' => $data['gender_id'],
        ]);

        return response()->json([
            'status' => 'success',
            'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->name,
        ], 201);
    }

    public function signin(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|min:4|max:50',
            'password' => 'required|string|min:6|max:65536',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->name,
        ]);
    }

    public function signout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }
}