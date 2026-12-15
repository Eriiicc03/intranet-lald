@extends('layouts.app')
@section('titulo', 'Editar meeting')

@section('content')
<h2>Editar meeting</h2>
<form action="{{ route('meetings.update', $meeting) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="campo">
        <label for="name">Nombre</label><br>
        <input type="text" id="name" name="name" value="{{ old('name', $meeting->name) }}">
    </div>
    <div class="campo">
        <label for="date">Fecha</label><br>
        <input type="date" id="date" name="date" value="{{ old('date', $meeting->date?->format('Y-m-d')) }}">
    </div>
    <div class="campo">
        <label for="time">Hora</label><br>
        <input type="time" id="time" name="time" value="{{ old('time', substr((string) $meeting->time, 0, 5)) }}">
    </div>
    <div class="campo">
        <label for="city">Ciudad</label><br>
        <input type="text" id="city" name="city" value="{{ old('city', $meeting->city) }}">
    </div>
    <div class="campo">
        <label for="description">Descripción</label><br>
        <textarea id="description" name="description" rows="4">{{ old('description', $meeting->description) }}</textarea>
    </div>
    <div class="campo">
        <label for="pdf_info">PDF de la presentación (déjalo vacío para mantener el actual)</label><br>
        <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
    </div>
    <input type="submit" value="Guardar cambios">
</form>
@endsection
