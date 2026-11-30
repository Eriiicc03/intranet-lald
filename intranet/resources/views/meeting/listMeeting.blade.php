@extends('layouts.app')
@section('titulo', 'Llista Meetings')

@section('content')
<a href="{{route('meetings.create')}}">Nuevo Meeting</a>
<table>
    @foreach ($meetings as $meeting)
    <tr>
        <td>{{$meeting->date}}</td>
        <td>{{$meeting->time}}</td>
        <td>{{$meeting->city}}</td>
        <td>{{$meeting->pdf_info}}</td>
        <td><a href="{{route('meetings.destroy', $meeting)}}">Editar</a>
            <form action="{{ route('meetings.destroy', $meeting) }}" method="POST"
                onsubmit="return confirm('¿Seguro que quieres eliminar {{ $meeting->name }}?')">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
    @stop