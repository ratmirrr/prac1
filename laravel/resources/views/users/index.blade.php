@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
    <h1 class="h3 mb-3">Пользователи</h1>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ !$trashed ? 'active' : '' }}" href="{{ route('users.index') }}">Активные</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $trashed ? 'active' : '' }}" href="{{ route('users.index', ['trashed' => 1]) }}">Удалённые</a>
        </li>
    </ul>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>Имя</th>
            <th>Email</th>
            <th>Регистрация</th>
            @if ($trashed)<th>Удалён</th>@endif
            <th class="text-end">Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at?->format('d.m.Y H:i') }}</td>
                @if ($trashed)<td>{{ $user->deleted_at?->format('d.m.Y H:i') }}</td>@endif
                <td class="text-end">
                    @if ($trashed)
                        <form action="{{ route('users.restore', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-success">Восстановить</button>
                        </form>
                    @else
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Удалить пользователя?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Удалить</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Пользователей нет</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
@endsection