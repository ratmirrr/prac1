@extends('layouts.app')

@section('title', 'Фильмы')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 m-0">Список фильмов</h1>
        <a href="{{ route('films.create') }}" class="btn btn-primary">+ Добавить фильм</a>
    </div>

    {{-- Фильтры --}}
    <form method="GET" action="{{ route('films.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <select name="country_id" class="form-select">
                <option value="">Все страны</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">Все жанры</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-secondary">Применить</button>
            <a href="{{ route('films.index') }}" class="btn btn-outline-secondary">Сбросить</a>
        </div>
    </form>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>Название</th>
            <th>Страна</th>
            <th>Жанры</th>
            <th>Год</th>
            <th>Мин.</th>
            <th>Возраст</th>
            <th class="text-end">Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($films as $film)
            <tr>
                <td>{{ $film->id }}</td>
                <td>{{ $film->name }}</td>
                <td>{{ $film->country->name }}</td>
                <td>{{ $film->categories->pluck('name')->join(', ') }}</td>
                <td>{{ $film->year_of_issue }}</td>
                <td>{{ $film->duration }}</td>
                <td>{{ $film->age }}+</td>
                <td class="text-end">
                    <a href="{{ route('films.categories.index', $film) }}" class="btn btn-sm btn-info">Жанры</a>
                    <a href="{{ route('reviews.index', ['film_id' => $film->id]) }}" class="btn btn-sm btn-secondary">Отзывы</a>
                    <a href="{{ route('ratings.index', ['film_id' => $film->id]) }}" class="btn btn-sm btn-secondary">Оценки</a>
                    <a href="{{ route('films.edit', $film) }}" class="btn btn-sm btn-warning">Изменить</a>
                    <form action="{{ route('films.destroy', $film) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Удалить фильм?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">Фильмы не найдены</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $films->links() }}
@endsection