<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /** Список пользователей (активные / удалённые) */
    public function index(Request $request)
    {
        $trashed = $request->boolean('trashed');

        $users = ($trashed ? User::onlyTrashed() : User::query())
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'trashed'));
    }

    /** Удаление пользователя (мягкое) */
    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Пользователь удалён');
    }

    /** Восстановление удалённого пользователя */
    public function restore($id)
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Пользователь восстановлен');
    }
}