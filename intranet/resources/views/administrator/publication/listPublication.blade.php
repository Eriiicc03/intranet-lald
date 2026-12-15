@extends('layouts.app')
@section('titulo', 'Publicacions científiques')

@section('content')
<h2>Publicaciones científicas</h2>
<a href="{{ route('publications.create') }}" class="btn">Nueva publicación</a>

{{-- Filtros. Formulario GET: los filtros quedan en la URL (?year=2024&journal=...) --}}
<form action="{{ route('publications.index') }}" method="GET" class="filtros">
    <div>
        <label for="q">Buscar</label><br>
        <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Título, investigador o revista"
            data-filtrar-tabla="tabla-publicaciones">
    </div>
    <div>
        <label for="year">Año</label><br>
        <select id="year" name="year">
            <option value="">Todos</option>
            @foreach ($years as $year)
                <option value="{{ $year }}" @selected(request('year') == $year)>{{ $year }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="journal">Revista</label><br>
        <select id="journal" name="journal">
            <option value="">Todas</option>
            @foreach ($journals as $journal)
                <option value="{{ $journal }}" @selected(request('journal') === $journal)>{{ $journal }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Filtrar</button>
    <a href="{{ route('publications.index') }}">Quitar filtros</a>
</form>

<table id="tabla-publicaciones">
    <thead>
        <tr>
            {{-- Casilla para marcar todas (la maneja app.js) --}}
            <th><input type="checkbox" class="marcar-todas" data-grupo="publications[]" aria-label="Marcar todas las publicaciones"></th>
            <th>Año</th>
            <th>Título</th>
            <th>Investigador principal</th>
            <th>Revista</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($publications as $publication)
        <tr>
            {{-- form="form-enviar": la casilla pertenece al formulario de enviar de abajo,
                 aunque esté dentro de la tabla (no se pueden meter formularios dentro de otros) --}}
            <td><input type="checkbox" name="publications[]" value="{{ $publication->id_pub }}" form="form-enviar" aria-label="Elegir {{ $publication->title }}"></td>
            <td>{{ $publication->year }}</td>
            <td><a href="{{ $publication->url }}" target="_blank" rel="noopener">{{ $publication->title }}</a></td>
            <td>{{ $publication->author }}</td>
            <td>{{ $publication->journal }}</td>
            <td>
                <a href="{{ route('publications.edit', $publication) }}">Editar</a>
                <form action="{{ route('publications.destroy', $publication) }}" method="POST"
                    class="form-eliminar" data-mensaje="¿Seguro que quieres eliminar {{ $publication->title }}?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-peligro">Eliminar</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No hay publicaciones con estos filtros.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- Enviar por correo las publicaciones marcadas a los médicos marcados --}}
<h3>Enviar por correo</h3>
<p>Marca las publicaciones en la tabla de arriba y los médicos aquí debajo.</p>

<form id="form-enviar" action="{{ route('publications.send') }}" method="POST">
    @csrf
    <div class="campo">
        <label>
            <input type="checkbox" class="marcar-todas" data-grupo="medics[]">
            Todos los médicos
        </label>
    </div>
    <div class="lista-casillas">
        @forelse ($medics as $medic)
            <label>
                <input type="checkbox" name="medics[]" value="{{ $medic->user_id }}" @checked(in_array($medic->user_id, old('medics', [])))>
                {{ $medic->user->name }} ({{ $medic->hospital }})
                @if ($medic->is_member)
                    <span class="etiqueta etiqueta-si">Comité</span>
                @endif
            </label>
        @empty
            <p>No hay médicos dados de alta.</p>
        @endforelse
    </div>
    <button type="submit">Enviar correo</button>
</form>
@stop
