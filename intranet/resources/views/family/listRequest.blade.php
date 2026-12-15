@extends('layouts.app')
@section('titulo', 'Mis solicitudes')

@section('content')
<h2>Mis solicitudes de servicios</h2>

@if ($esAdmin)
    {{-- El administrador ve la página como la ve una familia, pero con todas las solicitudes --}}
    <div class="aviso">
        Estás viendo la zona de familias como administrador. Aquí salen las solicitudes de todas las familias.
        Para cambiar su estado ve a <a href="{{ route('requests.index') }}">Solicitudes</a>.
    </div>
@endif

{{-- Formulario para pedir un servicio --}}
<h3>Pedir un servicio</h3>
<form action="{{ route('family.requests.store') }}" method="POST">
    @csrf
    <div class="campo">
        <label for="type">Servicio</label><br>
        <select id="type" name="type" required>
            <option value="">Selecciona una opción...</option>
            @foreach ($services as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('type') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="campo">
        <label for="observations">Comentario (opcional)</label><br>
        <textarea id="observations" name="observations" rows="3" maxlength="1000"
            placeholder="Cuéntanos brevemente qué necesitas">{{ old('observations') }}</textarea>
    </div>
    <button type="submit">Enviar solicitud</button>
</form>

{{-- Lista de solicitudes de la familia con su estado --}}
<h3>Solicitudes enviadas</h3>
<table>
    <thead>
        <tr>
            <th>Fecha</th>
            @if ($esAdmin)
                <th>Familia</th>
            @endif
            <th>Servicio</th>
            <th>Comentario</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($requests as $req)
        <tr>
            <td>{{ $req->created_at?->format('d/m/Y') ?? '-' }}</td>
            @if ($esAdmin)
                <td>{{ $req->family->user->name ?? '-' }}</td>
            @endif
            <td>{{ $req->service->type_label }}</td>
            <td>{{ $req->observations ?? '-' }}</td>
            {{-- estado-pending, estado-processed o estado-closed: cada uno con su color --}}
            <td><span class="etiqueta estado-{{ $req->status }}">{{ $req->status_label }}</span></td>
        </tr>
        @empty
        <tr>
            <td colspan="{{ $esAdmin ? 5 : 4 }}">Todavía no has pedido ningún servicio.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
