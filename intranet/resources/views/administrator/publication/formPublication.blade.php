@extends('layouts.app')
@section('titulo', 'Nueva publicación')

@section('content')
<a href="{{ route('publications.index') }}">← Volver a publicaciones</a>
<h2>Nueva publicación</h2>

<form action="{{ route('publications.store') }}" method="POST">
    @csrf
    <div class="campo">
        <label for="title">Título</label><br>
        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
    </div>
    <div class="campo">
        <label for="author">Investigador principal</label><br>
        <input type="text" id="author" name="author" value="{{ old('author') }}" required>
    </div>
    <div class="campo">
        <label for="year">Año</label><br>
        <input type="number" id="year" name="year" value="{{ old('year', date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}" required>
    </div>
    <div class="campo">
        <label for="journal">Revista científica</label><br>
        <input type="text" id="journal" name="journal" value="{{ old('journal') }}" required>
    </div>
    <div class="campo">
        <label for="url">URL</label><br>
        <input type="url" id="url" name="url" value="{{ old('url') }}" placeholder="https://..." required>
    </div>
    <input type="submit" value="Enviar">
</form>
@endsection
