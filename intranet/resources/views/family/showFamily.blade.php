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
    <tr>
        <th>Pacientes</th>
        <td>
            @forelse ($family->patients as $patient)
                <div>
                    {{ $patient->name }} ({{ $patient->birth_date->format('d/m/Y') }})
                </div>
            @empty
                Ninguno
            @endforelse
        </td>
    </tr>
    <tr>
        <th>Servicios solicitados</th>
        <td>
            @forelse ($family->requests as $req)
                <div>
                    <strong>{{ $req->service->type_label }}</strong>
                    ({{ $req->status_label }})
                    @if ($req->observations)
                        — {{ $req->observations }}
                    @endif

                    <form action="{{ route('requests.destroy', $family->user_id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="id_service" value="{{ $req->id_service }}">
                        <button type="submit" onclick="return confirm('¿Quitar esta solicitud?')">Quitar</button>
                    </form>
                </div>
            @empty
                Ninguno
            @endforelse
        </td>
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

<button type="button" onclick="document.getElementById('modal-servicio').showModal()">
    Solicitar servicio
</button>

<dialog id="modal-servicio">
    <h3>Solicitar servicio</h3>

    <form action="{{ route('requests.store') }}" method="POST">
        @csrf
        <input type="hidden" name="user_id" value="{{ $family->user_id }}">

        <div>
            <label for="type">Servicio:</label>
            <select id="type" name="type" required>
                <option value="">Selecciona una opción...</option>
                <option value="psychological_support">Soporte psicológico</option>
                <option value="social_support">Soporte social</option>
                <option value="clinical_advice">Asesoramiento clínico</option>
            </select>
        </div>

        <div style="margin-top: 8px;">
            <label for="observations">Observaciones:</label><br>
            <textarea id="observations" name="observations" rows="3" cols="35" placeholder="Añade observaciones..."></textarea>
        </div>

        <div style="margin-top: 12px;">
            <button type="submit">Confirmar</button>
            <button type="button" onclick="document.getElementById('modal-servicio').close()">Cancelar</button>
        </div>
    </form>
</dialog>
@endsection