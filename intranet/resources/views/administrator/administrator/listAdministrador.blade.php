@extends('layouts.app')
@section('titulo', 'Llista Administradors')



@section('content')
<h2>Administradores</h2>
<a href="{{ route('administrators.create') }}" class="btn">Nuevo administrador</a>
<table>
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Contraseña</th>
            <th></th>
        </tr>
    </thead>
    @foreach ($administrators as $administrator)
    <tr>
        <td>{{$administrator->user}}</td>
        <td>{{$administrator->password}}</td>
        <td><a href="{{ route('administrators.show', $administrator) }}">Info</a>
            <a href="{{route('administrators.edit', $administrator)}}">Editar</a>
            <form action="{{ route('administrators.destroy', $administrator) }}" method="POST"
                class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar a {{ $administrator->user }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-peligro">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@stop