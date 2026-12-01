@extends('layouts.app')
@section('titulo', 'Llista Presentacions')

@section('content')
<a href="{{route('presentations.create')}}">Nueva Presentacion</a>
<table>
    @foreach ($presentations as $presentation)
    <tr>
        <td>{{$presentation->speaker}}</td>
        <td>{{$presentation->date}}</td>
        <td>{{$presentation->city}}</td>
        <td>{{$presentation->minutes}}</td>
        <td>{{$presentation->address}}</td>
        <td>{{$presentation->create_at}}</td>
        <td>{{$presentation->updated_at}}</td>
        <td><a href="{{ route('presentations.edit', $presentation) }}">Editar</a></td>
        <td>
            <form action="{{ route('presentations.destroy', $presentation) }}" method="POST"
                onsubmit="return confirm('¿Seguro que quieres eliminar {{ $presentation->speaker }}?')">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </td>

    </tr>
    @endforeach
</table>

