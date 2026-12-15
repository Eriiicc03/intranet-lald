@extends('layouts.app')
@section('titulo', 'Fotos de ' . $meeting->name)

@section('content')
<a href="{{ route('meetings.index') }}">← Volver a meetings</a>
<h2>Fotos de {{ $meeting->name }}</h2>

<form action="{{ route('meetings.photos.store', $meeting) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="photos[]" accept="image/*" multiple required>
    <button type="submit">Subir fotos</button>
    @error('photos.*') <p>{{ $message }}</p> @enderror
</form>

<div class="galeria">
    @forelse ($photos as $photo)
    <div>
        {{-- Enlace que abre el visor GLightbox. href = imagen en grande --}}
        <a href="{{ asset('storage/' . $photo->path) }}"
           class="glightbox"
           data-gallery="meeting-{{ $meeting->id_meet }}">
            <img src="{{ asset('storage/' . $photo->path) }}" alt="Foto de {{ $meeting->name }}">
        </a>

        {{-- El formulario queda fuera del enlace para que Eliminar no abra el visor --}}
        <form action="{{ route('photos.destroy', $photo) }}" method="POST"
            class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar la imagen?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-peligro">Eliminar</button>
        </form>
    </div>
    @empty
    <p>Este meeting aún no tiene fotos.</p>
    @endforelse
</div>
@stop