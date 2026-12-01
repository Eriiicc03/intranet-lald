@extends('layouts.app')

@section('titulo', 'Mostra Familia')

@section('content')
<a href="{{ route('families.index') }}">Mostrar familias</a>

<table>
    <tr>
        <th>ID</th>
        <td>{{ $family->user_id }}</td>
    </tr>
    <tr>
        <th>Usuario</th>
        <td>{{ $family->user->name }}</td>
    </tr>
    <tr>
        <th>Dirección</th>
        <td>{{ $family->address }}</td>
    </tr>
    <tr>
        <th>Creado</th>
        <td>{{ $family->created_at }}</td>
    </tr>
</table>

<a href="{{ route('families.edit', $family->user_id) }}">
    <button type="button">Editar</button>
</a>

<form action="{{ route('families.destroy', $family->user_id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar esta familia?')">
        Eliminar
    </button>
</form>
@endsection