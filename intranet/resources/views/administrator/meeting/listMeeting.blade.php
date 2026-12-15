@extends('layouts.app')
@section('titulo', 'Llista Meetings')

@section('content')
<h2>Meetings</h2>
<a href="{{ route('meetings.create') }}" class="btn">Nuevo Meeting</a>
<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Ciudad</th>
            <th>Descripción</th>
            <th>PDF</th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    @foreach ($meetings as $meeting)
    <tr>
        <td>{{$meeting->name}}</td>
        <td>{{$meeting->date}}</td>
        <td>{{$meeting->time}}</td>
        <td>{{$meeting->city}}</td>
        {{-- Str::limit corta el texto largo a 80 letras para que la tabla no crezca --}}
        <td>{{ Str::limit($meeting->description, 80) }}</td>
        <td>
            @if ($meeting->pdf_info)
            <a href="{{ asset('storage/' . $meeting->pdf_info) }}" download>Descargar PDF</a>
            @else
            —
            @endif
        </td>
        <td><a href="{{ route('meetings.edit', $meeting) }}">Editar</a></td>
        <td><a href="{{ route('meetings.photos.index', $meeting) }}">Fotos ({{ $meeting->photo_mees_count }})</a></td>
        <td>
            <form action="{{ route('meetings.destroy', $meeting) }}" method="POST"
                class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar {{ $meeting->name }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-peligro">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@stop