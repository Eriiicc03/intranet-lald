@extends('layouts.app')

@section('titulo', 'Gestión de Solicitudes')

@section('content')
<h2>Solicitudes</h2>

{{-- Filtro por estado. Es un formulario GET: el filtro queda en la URL (?status=pending) --}}
<form action="{{ route('requests.index') }}" method="GET" class="filtros">
    <label for="filtro-status">Estado</label>
    <select id="filtro-status" name="status" onchange="this.form.submit()">
        <option value="">Todos</option>
        @foreach ($statuses as $valor => $texto)
            <option value="{{ $valor }}" @selected(request('status') === $valor)>{{ $texto }}</option>
        @endforeach
    </select>
</form>

<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Familia</th>
            <th>Servicio</th>
            <th>Comentario</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($requests as $req)
            <tr>
                <td>{{ $req->created_at?->format('d/m/Y') ?? '-' }}</td>
                <td>
                    <a href="{{ route('families.show', $req->user_id) }}">
                        {{ $req->family->user->name ?? 'Sin nombre' }}
                    </a>
                </td>
                <td>{{ $req->service->type_label }}</td>
                <td>{{ $req->observations ?? '-' }}</td>
                <td>
                    <form action="{{ route('requests.update', $req->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        {{-- cambiar-estado: app.js lo guarda con fetch sin recargar la página --}}
                        <select name="status" class="cambiar-estado" aria-label="Estado de la solicitud">
                            @foreach ($statuses as $valor => $texto)
                                <option value="{{ $valor }}" @selected($req->status === $valor)>{{ $texto }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td>
                    <form action="{{ route('requests.destroy', $req->id) }}" method="POST" class="form-eliminar" data-mensaje="¿Eliminar esta solicitud?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-peligro">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No hay solicitudes registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
