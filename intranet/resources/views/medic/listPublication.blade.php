@extends('layouts.app')
@section('titulo', 'Publicaciones científicas')

@section('content')
<h2>Publicaciones científicas</h2>
@include('medic.subnav')

@if (!$esMiembro)
    {{-- El médico no es del Comité: ve que el apartado existe, pero no las publicaciones --}}
    @include('medic.reservado')
@else
<p>Publicaciones de interés sobre LAL-D seleccionadas por la asociación.</p>

{{-- Filtros: formulario GET, igual que en el panel del administrador.
     Además, app.js filtra la tabla al momento mientras escribes en "Buscar". --}}
<form action="{{ route('medic.publications') }}" method="GET" class="filtros">
    <div>
        <label for="q">Buscar</label><br>
        <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Título, investigador o revista"
            data-filtrar-tabla="tabla-publicaciones">
    </div>
    <div>
        <label for="year">Año</label><br>
        <select id="year" name="year" onchange="this.form.submit()">
            <option value="">Todos</option>
            @foreach ($years as $year)
                <option value="{{ $year }}" @selected(request('year') == $year)>{{ $year }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="journal">Revista</label><br>
        <select id="journal" name="journal" onchange="this.form.submit()">
            <option value="">Todas</option>
            @foreach ($journals as $journal)
                <option value="{{ $journal }}" @selected(request('journal') === $journal)>{{ $journal }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Filtrar</button>
    <a href="{{ route('medic.publications') }}">Quitar filtros</a>
</form>

<table id="tabla-publicaciones">
    <thead>
        <tr>
            <th>Año</th>
            <th>Título</th>
            <th>Investigador principal</th>
            <th>Revista</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($publications as $publication)
        <tr>
            <td>{{ $publication->year }}</td>
            <td><a href="{{ $publication->url }}" target="_blank" rel="noopener">{{ $publication->title }}</a></td>
            <td>{{ $publication->author }}</td>
            <td>{{ $publication->journal }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4">No hay publicaciones con estos filtros.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endif
@endsection
