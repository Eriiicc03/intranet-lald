@extends('layouts.app')
@section('titulo', 'Comité de Expertos')

@section('content')
<h2>Comité de Expertos</h2>
@include('medic.subnav')


@if (!$esMiembro)
    {{-- El médico no es del Comité: ve que el apartado existe, pero no el contenido --}}
    <div class="aviso">
        <h3>Documentación reservada</h3>
        <p>La documentación de las presentaciones médicas está reservada a los miembros del Comité de Expertos de LAL-D.</p>
        <p>¿Te gustaría formar parte del Comité? Ponte en contacto con la asociación y te informaremos.
           <a href="https://lald.org/" target="_blank" rel="noopener">lald.org</a></p>
    </div>
@else
    <p>Presentaciones médicas con su documentación (presentación, acta, orden del día) y fotografías.</p>

    @forelse ($presentations as $presentation)
        {{-- Una tarjeta por presentación --}}
        <article class="tarjeta">
            <h3>{{ $presentation->title ?? 'Presentación' }}</h3>
            <p>
                <strong>Fecha:</strong> {{ $presentation->date?->format('d/m/Y') }} ·
                <strong>Ponente principal:</strong> {{ $presentation->speaker }} ·
                <strong>Lugar:</strong> {{ $presentation->city }}
            </p>

            <h4>Documentos</h4>
            <ul>
                @if ($presentation->pdf_info)
                    <li><a href="{{ asset('storage/' . $presentation->pdf_info) }}" download>PDF de la presentación</a></li>
                @endif
                @foreach ($presentation->documentPres as $document)
                    <li>
                        {{ $document->type_label }}:
                        <a href="{{ asset('storage/' . $document->path) }}" download="{{ $document->name }}">{{ $document->name }}</a>
                    </li>
                @endforeach
                @if (!$presentation->pdf_info && $presentation->documentPres->isEmpty())
                    <li>Todavía no hay documentos.</li>
                @endif
            </ul>

            @if ($presentation->photoPres->isNotEmpty())
                <h4>Fotografías</h4>
                <div class="galeria">
                    @foreach ($presentation->photoPres as $photo)
                        <a href="{{ asset('storage/' . $photo->path) }}" class="glightbox" data-gallery="pres-{{ $presentation->id_pres }}">
                            <img src="{{ asset('storage/' . $photo->path) }}" alt="Foto de {{ $presentation->title }}">
                        </a>
                    @endforeach
                </div>
            @endif
        </article>
    @empty
        <p>Todavía no hay presentaciones.</p>
    @endforelse
@endif
@endsection
