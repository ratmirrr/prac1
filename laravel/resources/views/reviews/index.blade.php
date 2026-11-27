@extends('layouts.app')

@section('title', 'Отзывы')

@section('content')
    <h1 class="h3 mb-3">
        {{ $film ? 'Отзывы к фильму «' . $film->name . '»' : 'Все отзывы' }}
    </h1>

    <form method="GET" action="{{ route('reviews.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <select name="film_id" class="form-select">
                <option value="">Все фильмы</option>
                @foreach ($films as $f)
                    <option value="{{ $f->id }}" @selected(request('film_id') == $f->id)>{{ $f->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Любой статус</option>
                <option value="approved" @selected(request('status') === 'approved')>Одобренные</option>
                <option value="pending" @selected(request('status') === 'pending')>На модерации</option>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-secondary">Применить</button>
            <a href="{{ route('reviews.index') }}" class="btn btn-outline-secondary">Сбросить</a>
        </div>
    </form>

    <table class="table table-striped align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>Фильм</th>
            <th>Пользователь</th>
            <th>Отзыв</th>
            <th>Статус</th>
            <th>Дата</th>
            <th class="text-end">Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($reviews as $review)
            <tr>
                <td>{{ $review->id }}</td>
                <td>{{ $review->film->name }}</td>
                <td>
                    {{ $review->user->name }}
                    @if ($review->user->trashed())
                        <span class="badge bg-secondary">удалён</span>
                    @endif
                </td>
                <td>{{ $review->text }}</td>
                <td>
                    @if ($review->approved)
                        <span class="badge bg-success">Одобрен</span>
                    @else
                        <span class="badge bg-warning text-dark">На модерации</span>
                    @endif
                </td>
                <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                <td class="text-end">
                    @unless ($review->approved)
                        <form action="{{ route('reviews.approved', $review) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-success">Одобрить</button>
                        </form>
                    @endunless
                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Удалить отзыв?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Отзывов нет</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $reviews->links() }}
@endsection