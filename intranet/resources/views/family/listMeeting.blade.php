@extends('layouts.app')
@section('titulo', 'Encuentros de familias')

@section('content')
<h2>Encuentros de familias</h2>
@include('family.subnav')

{{-- Próximos encuentros: desde hoy en adelante --}}
<h3>Próximos encuentros</h3>
@forelse ($proximos as $meeting)
    <article class="tarjeta">
        <h3>{{ $meeting->name }}</h3>
        <p>
            {{-- substr(..., 0, 5) deja la hora como 10:00 en vez de 10:00:00 --}}
            <strong>Fecha:</strong> {{ $meeting->date->format('d/m/Y') }} a las {{ substr((string) $meeting->time, 0, 5) }} ·
            <strong>Ciudad:</strong> {{ $meeting->city }}
        </p>
        @if ($meeting->description)
            {{-- nl2br respeta los saltos de línea; e() escapa el texto para que sea seguro --}}
            <p>{!! nl2br(e($meeting->description)) !!}</p>
        @endif
        @if ($meeting->pdf_info)
            <a href="{{ asset('storage/' . $meeting->pdf_info) }}" download class="btn">Descargar información (PDF)</a>
        @endif
    </article>
@empty
    <p>De momento no hay encuentros programados. ¡Os avisaremos!</p>
@endforelse

{{-- Encuentros que ya se han hecho, con sus fotos --}}
@if ($pasados->isNotEmpty())
    <h3>Encuentros anteriores</h3>
    @foreach ($pasados as $meeting)
        <article class="tarjeta">
            <h3>{{ $meeting->name }}</h3>
            <p><strong>Fecha:</strong> {{ $meeting->date->format('d/m/Y') }} · <strong>Ciudad:</strong> {{ $meeting->city }}</p>
            @if ($meeting->description)
                <p>{!! nl2br(e($meeting->description)) !!}</p>
            @endif
            @if ($meeting->pdf_info)
                <p><a href="{{ asset('storage/' . $meeting->pdf_info) }}" download>Descargar la presentación (PDF)</a></p>
            @endif
            @if ($meeting->photoMees->isNotEmpty())
                <div class="galeria">
                    @foreach ($meeting->photoMees as $photo)
                        <a href="{{ asset('storage/' . $photo->path) }}" class="glightbox" data-gallery="meeting-{{ $meeting->id_meet }}">
                            <img src="{{ asset('storage/' . $photo->path) }}" alt="Foto de {{ $meeting->name }}">
                        </a>
                    @endforeach
                </div>
            @endif
        </article>
    @endforeach
@endif
@endsection
