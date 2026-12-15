@extends('layouts.app')
@section('titulo', 'Editar presentación')

@section('content')
<h2>Editar presentación</h2>
<form action="{{ route('presentations.update', $presentation) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="campo">
        <label for="title">Título</label><br>
        <input type="text" id="title" name="title" value="{{ old('title', $presentation->title) }}" required>
    </div>
    <div class="campo">
        <label for="speaker">Ponente principal</label><br>
        <input type="text" id="speaker" name="speaker" value="{{ old('speaker', $presentation->speaker) }}">
    </div>
    <div class="campo">
        <label for="date">Fecha</label><br>
        <input type="date" id="date" name="date" value="{{ old('date', $presentation->date?->format('Y-m-d')) }}">
    </div>
    <div class="campo">
        <label for="city">Ciudad</label><br>
        <input type="text" id="city" name="city" value="{{ old('city', $presentation->city) }}">
    </div>
    <div class="campo">
        <label for="minutes">Duración en minutos (opcional)</label><br>
        <input type="text" id="minutes" name="minutes" value="{{ old('minutes', $presentation->minutes) }}">
    </div>
    <div class="campo">
        <label for="address">Dirección</label><br>
        <input type="text" id="address" name="address" value="{{ old('address', $presentation->address) }}">
    </div>
    <div class="campo">
        <label for="pdf_info">PDF de la presentación (déjalo vacío para mantener el actual)</label><br>
        <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
    </div>
    <input type="submit" value="Guardar cambios">
</form>
@endsection
