@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $film->exists ? route('films.update', $film) : route('films.store') }}" method="POST">
    @csrf
    @if ($film->exists)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Название</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $film->name) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Страна</label>
        <select name="country_id" class="form-select" required>
            <option value="">— выберите —</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>
                    {{ $country->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Длительность (мин)</label>
            <input type="number" name="duration" class="form-control" value="{{ old('duration', $film->duration ?? 0) }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Год выпуска</label>
            <input type="number" name="year_of_issue" class="form-control" value="{{ old('year_of_issue', $film->year_of_issue) }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Возраст</label>
            <input type="number" name="age" class="form-control" value="{{ old('age', $film->age ?? 0) }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Ссылка на постер</label>
        <input type="url" name="link_img" class="form-control" value="{{ old('link_img', $film->link_img) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Ссылка на Кинопоиск</label>
        <input type="url" name="link_kinopoisk" class="form-control" value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Ссылка на видео</label>
        <input type="url" name="link_video" class="form-control" value="{{ old('link_video', $film->link_video) }}">
    </div>

    <button class="btn btn-primary">Сохранить</button>
    <a href="{{ route('films.index') }}" class="btn btn-outline-secondary">Отмена</a>
</form>