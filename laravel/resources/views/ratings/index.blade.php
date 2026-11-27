@extends('layouts.app')

@section('title', 'Оценки')

@section('content')
    <h1 class="h3 mb-3">
        {{ $film ? 'Оценки фильма «' . $film->name . '»' : 'Все оценки' }}
    </h1>

    <form method="GET" action="{{ route('ratings.index') }}" class="row g-2 mb-3">
        <div class="col-md-6">
            <select name="film_id" class="form-select">
                <option value="">Все фильмы</option>
                @foreach ($films as $f)
                    <option value="{{ $f->id }}" @selected(request('film_id') == $f->id)>{{ $f->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <button class="btn btn-secondary">Применить</button>
            <a href="{{ route('ratings.index') }}" class="btn btn-outline-secondary">Сбросить</a>
        </div>
    </form>

    <p class="text-muted">
        Всего оценок: <b>{{ $count }}</b>, средняя оценка: <b>{{ $count ? $average : '—' }}</b>
    </p>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>Фильм</th>
            <th>Пользователь</th>
            <th>Оценка</th>
            <th>Дата</th>
            <th class="text-end">Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($ratings as $rating)
            <tr>
                <td>{{ $rating->id }}</td>
                <td>{{ $rating->film->name }}</td>
                <td>
                    {{ $rating->user->name }}
                    @if ($rating->user->trashed())
                        <span class="badge bg-secondary">удалён</span>
                    @endif
                </td>
                <td><span class="badge bg-primary">{{ $rating->rating }} / 10</span></td>
                <td>{{ $rating->created_at->format('d.m.Y H:i') }}</td>
                <td class="text-end">
                    <form action="{{ route('ratings.destroy', $rating) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Удалить оценку?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Оценок нет</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $ratings->links() }}
@endsection