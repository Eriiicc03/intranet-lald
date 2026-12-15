@extends('layouts.app')
@section('titulo', 'Mostra Metge')

@section('content')
<a href="{{ route('medics.index') }}">← Volver a médicos</a>
<h2>{{ $medic->user->name }}</h2>

<table>
    <tr>
        <th>Correo electrónico</th>
        <td>{{ $medic->user->email }}</td>
    </tr>
    <tr>
        <th>Teléfono</th>
        <td>{{ $medic->user->phone }}</td>
    </tr>
    <tr>
        <th>Hospital</th>
        <td>{{ $medic->hospital }}</td>
    </tr>
    <tr>
        <th>Comité de Expertos</th>
        <td>{{ $medic->is_member ? 'Sí, es miembro' : 'No es miembro' }}</td>
    </tr>
    <tr>
        <th>Creado</th>
        <td>{{ $medic->created_at }}</td>
    </tr>
</table>

<div class="botones">
    <a href="{{ route('medics.edit', $medic) }}" class="btn">Editar</a>
    <form action="{{ route('medics.destroy', $medic) }}" method="POST"
        class="form-eliminar en-linea" data-mensaje="¿Seguro que quieres eliminar a {{ $medic->user->name }}?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-peligro">Eliminar</button>
    </form>
</div>
@endsection
