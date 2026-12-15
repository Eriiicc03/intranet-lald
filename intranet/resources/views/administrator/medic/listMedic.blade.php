@extends('layouts.app')
@section('titulo', 'Llista Metges')

@section('content')
<h2>Médicos</h2>
<a href="{{ route('medics.create') }}" class="btn">Nuevo médico</a>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Hospital</th>
            <th>Comité de Expertos</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($medics as $medic)
        <tr>
            <td>{{ $medic->user->name }}</td>
            <td>{{ $medic->user->email }}</td>
            <td>{{ $medic->user->phone }}</td>
            <td>{{ $medic->hospital }}</td>
            {{-- .etiqueta = cajita de color (ver admin.css) --}}
            <td>
                @if ($medic->is_member)
                    <span class="etiqueta etiqueta-si">Miembro</span>
                @else
                    <span class="etiqueta">No</span>
                @endif
            </td>
            <td>
                <span class="etiqueta estado-usuario {{ $medic->user->active ? 'etiqueta-si' : '' }}">{{ $medic->user->active ? 'Activo' : 'Desactivado' }}</span>
            </td>
            <td>
                <a href="{{ route('medics.show', $medic) }}">Info</a>
                @include('partials.botonActivo', ['user' => $medic->user])
                <a href="{{ route('medics.edit', $medic) }}">Editar</a>
                <form action="{{ route('medics.destroy', $medic) }}" method="POST"
                    class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar a {{ $medic->user->name }}?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-peligro">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">Todavía no hay médicos.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@stop
