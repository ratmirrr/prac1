@extends('layouts.app')

@section('title', 'Добавить фильм')

@section('content')
    <h1 class="h3 mb-3">Добавление фильма</h1>
    @include('films._form')
@endsection