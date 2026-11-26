@extends('layouts.app')

@section('title', 'Изменить фильм')

@section('content')
    <h1 class="h3 mb-3">Изменение фильма: {{ $film->name }}</h1>
    @include('films._form')
@endsection