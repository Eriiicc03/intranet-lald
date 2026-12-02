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

<div style="display:flex; flex-wrap:wrap; gap:1rem;">
    @forelse ($photos as $photo)
    <div>
        <img src="{{ asset('storage/' . $photo->path) }}" width="200">
        <form action="{{ route('presentations.photos.destroy', [$presentation, $photo]) }}" method="POST"
            onsubmit="return confirm('¿Seguro que quieres eliminar la imagen?')">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    </div>
    @empty
    <p>Esta presentación aún no tiene fotos.</p>
    @endforelse
</div>
@stop