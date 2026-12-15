@extends('layouts.app')

@section('titulo', 'Mostra Familia')

@section('content')
<a href="{{ route('families.index') }}">← Volver a familias</a>
<h2>{{ $family->user->name }}</h2>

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
        <th>Correo electrónico</th>
        <td>{{ $family->user->email }}</td>
    </tr>
    <tr>
        <th>Teléfono</th>
        <td>{{ $family->user->phone }}</td>
    </tr>
    <tr>
        <th>Población</th>
        <td>{{ $family->address }}</td>
    </tr>
    {{-- Consentimientos: el administrador los consulta antes de subir fotos o escribir por WhatsApp --}}
    <tr>
        <th>Consentimiento de fotos</th>
        <td>{{ $family->photo_consent ? 'Sí' : 'No' }}</td>
    </tr>
    <tr>
        <th>Consentimiento WhatsApp</th>
        <td>{{ $family->whatsapp_consent ? 'Sí' : 'No' }}</td>
    </tr>
    <tr>
        <th>Consentimiento tratamiento de datos</th>
        <td>{{ $family->data_consent ? 'Sí' : 'No' }}</td>
    </tr>
    <tr>
        <th>Estado</th>
        <td>{{ $family->user->active ? 'Activa' : 'Desactivada' }}</td>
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

                    <form action="{{ route('requests.destroy', $req->id) }}" method="POST" class="form-eliminar" data-mensaje="¿Quitar esta solicitud?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-peligro">Quitar</button>
                    </form>
                </div>
            @empty
                Ninguno
            @endforelse
        </td>
    </tr>
</table>

{{-- Botones de acciones de la familia, en una fila --}}
<div class="botones">
<a href="{{ route('families.edit', $family->user_id) }}" class="btn">Editar</a>

<form action="{{ route('families.destroy', $family->user_id) }}" method="POST" class="form-eliminar en-linea" data-mensaje="¿Seguro que quieres eliminar esta familia?">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-peligro">
        Eliminar
    </button>
</form>

<button type="button" onclick="document.getElementById('modal-servicio').showModal()">
    Solicitar servicio
</button>
</div>

<dialog id="modal-servicio">
    <h3>Solicitar servicio</h3>

    <form action="{{ route('requests.store') }}" method="POST">
        @csrf
        <input type="hidden" name="user_id" value="{{ $family->user_id }}">

        <div class="campo">
            <label for="type">Servicio:</label>
            <select id="type" name="type" required>
                <option value="">Selecciona una opción...</option>
                <option value="psychological_support">Soporte psicológico</option>
                <option value="social_support">Soporte social</option>
                <option value="clinical_advice">Asesoramiento clínico</option>
            </select>
        </div>

        <div class="campo">
            <label for="observations">Observaciones:</label><br>
            <textarea id="observations" name="observations" rows="3" cols="35" placeholder="Añade observaciones..."></textarea>
        </div>

        <div class="botones">
            <button type="submit">Confirmar</button>
            <button type="button" class="btn-secundario" onclick="document.getElementById('modal-servicio').close()">Cancelar</button>
        </div>
    </form>
</dialog>
@endsection