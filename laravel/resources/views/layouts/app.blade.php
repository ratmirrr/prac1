<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KinoTower')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('films.index') }}">KinoTower</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('films.index') }}">Фильмы</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Пользователи</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('reviews.index') }}">Отзывы</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('ratings.index') }}">Оценки</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>