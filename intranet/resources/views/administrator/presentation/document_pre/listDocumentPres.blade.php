@extends('layouts.app')
@section('titulo', 'Documentos de ' . $presentation->title)

@section('content')
<a href="{{ route('presentations.index') }}">← Volver a presentaciones</a>
<h2>Documentos de {{ $presentation->title ?? $presentation->speaker }}</h2>

{{-- Formulario para subir un documento eligiendo su tipo en el desplegable --}}
<form action="{{ route('presentations.documents.store', $presentation) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="campo">
        <label for="type">Tipo de documento</label><br>
        <select id="type" name="type" required>
            <option value="">Selecciona un tipo...</option>
            {{-- $types viene de DocumentPre::TYPES (clave => texto) --}}
            @foreach ($types as $clave => $texto)
                <option value="{{ $clave }}" @selected(old('type') === $clave)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="campo">
        <label for="document">Archivo (PDF, Word o PowerPoint, máximo 20 MB)</label><br>
        <input type="file" id="document" name="document" accept=".pdf,.doc,.docx,.odt,.ppt,.pptx" required>
    </div>
    <button type="submit">Subir documento</button>
</form>

<table>
    <thead>
        <tr>
            <th>Tipo</th>
            <th>Archivo</th>
            <th>Subido</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($documents as $document)
        <tr>
            <td>{{ $document->type_label }}</td>
            <td><a href="{{ asset('storage/' . $document->path) }}" download="{{ $document->name }}">{{ $document->name }}</a></td>
            <td>{{ $document->created_at->format('d/m/Y') }}</td>
            <td>
                <form action="{{ route('presentations.documents.destroy', [$presentation, $document]) }}" method="POST"
                    class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar {{ $document->name }}?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-peligro">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Esta presentación aún no tiene documentos.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@stop
