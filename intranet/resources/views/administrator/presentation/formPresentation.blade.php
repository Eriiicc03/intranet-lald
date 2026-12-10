@extends('layouts.app')
@section('titulo', 'Nueva presentación')

@section('content')
<h2>Nueva presentación</h2>
<form action="{{route('presentations.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="campo">
        <label for="speaker">Ponente</label><br>
        <input type="text" id="speaker" name="speaker">
    </div>
    <div class="campo">
        <label for="date">Fecha</label><br>
        <input type="date" id="date" name="date">
    </div>
    <div class="campo">
        <label for="city">Ciudad</label><br>
        <input type="text" id="city" name="city">
    </div>
    <div class="campo">
        <label for="minutes">Duración en minutos (opcional)</label><br>
        <input type="text" id="minutes" name="minutes">
    </div>
    <div class="campo">
        <label for="address">Dirección</label><br>
        <input type="text" id="address" name="address">
    </div>
    <div class="campo">
        <label for="pdf_info">PDF informativo (opcional)</label><br>
        <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
    </div>
    <input type="submit" value="Enviar">
</form>
@endsection
