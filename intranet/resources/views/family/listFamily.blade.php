@extends('layouts.app')

@section('titulo', 'Gestión de Familias')

@section('content')
<a href="{{ route('families.create') }}">Nueva familia</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($families as $family)
            <tr>
                <td>{{ $family->user_id }}</td>
                <td>{{ $family->user->name }}</td>
                <td>{{ $family->user->email }}</td>
                <td>{{ $family->address }}</td>
                <td>
                    <a href="{{ route('families.show', $family->user_id) }}">
                        <button type="button">Info</button>
                    </a>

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
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection