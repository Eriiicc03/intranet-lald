@extends('layouts.app')
@section('titulo', 'Nuevo meeting')

@section('content')
<h2>Nuevo meeting</h2>
<form action="{{route('meetings.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="campo">
        <label for="name">Nombre</label><br>
        <input type="text" id="name" name="name">
    </div>
    <div class="campo">
        <label for="date">Fecha</label><br>
        <input type="date" id="date" name="date">
    </div>
    <div class="campo">
        <label for="time">Hora</label><br>
        <input type="time" id="time" name="time">
    </div>
    <div class="campo">
        <label for="city">Ciudad</label><br>
        <input type="text" id="city" name="city">
    </div>
    <div class="campo">
        <label for="pdf_info">PDF informativo (opcional)</label><br>
        <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
    </div>
    <input type="submit" value="Enviar">
</form>
@endsection
