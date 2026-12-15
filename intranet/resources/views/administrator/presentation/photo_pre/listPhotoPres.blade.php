@extends('layouts.app')
@section('titulo', 'Fotos de ' . $presentation->speaker)

@section('content')
<a href="{{ route('presentations.index') }}">← Volver a presentations</a>
<h2>Fotos de {{ $presentation->speaker }}</h2>

<form action="{{ route('presentations.photos.store', $presentation) }}" method="POST" enctype="multipart/form-data">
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
           data-gallery="presentation-{{ $presentation->id_pres }}">
            <img src="{{ asset('storage/' . $photo->path) }}" alt="Foto de {{ $presentation->speaker }}">
        </a>

        {{-- El formulario queda fuera del enlace para que Eliminar no abra el visor --}}
        <form action="{{ route('presentations.photos.destroy', [$presentation, $photo]) }}" method="POST"
            class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar la imagen?">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-peligro">Eliminar</button>
        </form>
    </div>
    @empty
    <p>Esta presentación aún no tiene fotos.</p>
    @endforelse
</div>
@stop