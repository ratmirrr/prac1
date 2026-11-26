@extends('layouts.app')

@section('title', 'Добавить жанр')

@section('content')
    <h1 class="h3 mb-3">Добавление жанра к фильму «{{ $film->name }}»</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($categories->isEmpty())
        <div class="alert alert-info">Все жанры уже добавлены к этому фильму.</div>
    @else
        <form action="{{ route('films.categories.store', $film) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Жанр</label>
                <select name="category_id" class="form-select" required>
                    <option value="">— выберите —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary">Добавить</button>
        </form>
    @endif

    <a href="{{ route('films.categories.index', $film) }}" class="btn btn-outline-secondary mt-3">Назад</a>
@endsection