@extends('layouts.app')

@section('titulo', 'Gestión de Solicitudes')

@section('content')
<h2>Solicitudes</h2>
<table>
    <thead>
        <tr>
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
                <td>
                    <a href="{{ route('families.show', $req->user_id) }}">
                        {{ $req->family->user->name ?? 'Sin nombre' }}
                    </a>
                </td>
                <td>{{ $req->service->type_label }}</td>
                <td>{{ $req->observations ?? '-' }}</td>
                <td>
                    <form action="{{ route('requests.update', $req->user_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id_service" value="{{ $req->id_service }}">

                        <select name="status" onchange="this.form.submit()">
                            <option value="pending" {{ $req->status === 'pending' ? 'selected' : '' }}>
                                Pendiente
                            </option>
                            <option value="accepted" {{ $req->status === 'accepted' ? 'selected' : '' }}>
                                Tramitada al profesional
                            </option>
                            <option value="rejected" {{ $req->status === 'rejected' ? 'selected' : '' }}>
                                Cerrada
                            </option>
                        </select>
                    </form>
                </td>
                <td>
                    <form action="{{ route('requests.destroy', $req->user_id) }}" method="POST" class="form-eliminar" data-mensaje="¿Eliminar esta solicitud?">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id_service" value="{{ $req->id_service }}">
                        <button type="submit" class="btn-peligro">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No hay solicitudes registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection