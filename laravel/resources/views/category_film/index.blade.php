@extends('layouts.app')

@section('title', 'Жанры фильма')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 m-0">Жанры фильма «{{ $film->name }}»</h1>
        <div>
            <a href="{{ route('films.categories.create', $film) }}" class="btn btn-primary">+ Добавить жанр</a>
            <a href="{{ route('films.index') }}" class="btn btn-outline-secondary">К списку фильмов</a>
        </div>
    </div>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>Жанр</th>
            <th class="text-end">Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($film->categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td class="text-end">
                    <form action="{{ route('films.categories.destroy', [$film, $category]) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('Удалить жанр у фильма?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">У фильма нет жанров</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection