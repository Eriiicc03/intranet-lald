@extends('layouts.app')
@section('titulo', 'Llista Presentacions')

@section('content')
<h2>Presentaciones</h2>
<a href="{{ route('presentations.create') }}" class="btn">Nueva Presentacion</a>
<table>
    <thead>
        <tr>
            <th>Título</th>
            <th>Ponente</th>
            <th>Fecha</th>
            <th>Ciudad</th>
            <th>Minutos</th>
            <th>Dirección</th>
            <th>PDF</th>
            <th>Creada</th>
            <th>Actualizada</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    @foreach ($presentations as $presentation)
    <tr>
        <td>{{$presentation->title}}</td>
        <td>{{$presentation->speaker}}</td>
        <td>{{$presentation->date}}</td>
        <td>{{$presentation->city}}</td>
        <td>{{$presentation->minutes}}</td>
        <td>{{$presentation->address}}</td>
        <td>
            @if ($presentation->pdf_info)
            <a href="{{ asset('storage/' . $presentation->pdf_info) }}" download>Descargar PDF</a>
            @else
            —
            @endif
        </td>
        <td>{{$presentation->created_at}}</td>
        <td>{{$presentation->updated_at}}</td>
        <td><a href="{{ route('presentations.edit', $presentation) }}">Editar</a></td>
        <td><a href="{{ route('presentations.photos.index', $presentation) }}">Fotos ({{ $presentation->photo_pres_count }})</a></td>
        <td><a href="{{ route('presentations.documents.index', $presentation) }}">Documentos ({{ $presentation->document_pres_count }})</a></td>
        <td>
            <form action="{{ route('presentations.destroy', $presentation) }}" method="POST"
                class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar {{ $presentation->title ?? $presentation->speaker }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-peligro">Eliminar</button>
            </form>
        </td>

    </tr>
    @endforeach
</table>
@stop