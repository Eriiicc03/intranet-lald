@extends('layouts.app')
@section('titulo', 'Nueva presentación')

@section('content')
<h2>Nueva presentación</h2>
<form action="{{route('presentations.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="campo">
        <label for="title">Título</label><br>
        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
    </div>
    <div class="campo">
        <label for="speaker">Ponente principal</label><br>
        <input type="text" id="speaker" name="speaker" value="{{ old('speaker') }}">
    </div>
    <div class="campo">
        <label for="date">Fecha</label><br>
        <input type="date" id="date" name="date" value="{{ old('date') }}">
    </div>
    <div class="campo">
        <label for="city">Ciudad</label><br>
        <input type="text" id="city" name="city" value="{{ old('city') }}">
    </div>
    <div class="campo">
        <label for="minutes">Duración en minutos (opcional)</label><br>
        <input type="text" id="minutes" name="minutes" value="{{ old('minutes') }}">
    </div>
    <div class="campo">
        <label for="address">Dirección</label><br>
        <input type="text" id="address" name="address" value="{{ old('address') }}">
    </div>
    <div class="campo">
        <label for="pdf_info">PDF de la presentación (opcional)</label><br>
        <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
    </div>
    <input type="submit" value="Enviar">
</form>
@endsection
