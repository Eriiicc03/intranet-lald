<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Token CSRF por si algún script lo necesita (fetch ya lo coge del formulario) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Cada vista pone su título con @section('titulo', '...') --}}
    <title>@yield('titulo', 'LAL-D Intranet')</title>

    {{-- Letras de lald.org: Abel (texto) y Anton (títulos) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abel&family=Anton&display=swap" rel="stylesheet">

    {{-- Hoja de estilos de la intranet (public/css/admin.css) --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    {{-- Librerías de JavaScript (GLightbox y SweetAlert2), ver resources/js/app.js --}}
    @vite(['resources/js/app.js'])
</head>

<body>
    {{-- Enlace para saltar el menú con el teclado (accesibilidad). Solo se ve al pulsar Tab --}}
    <a href="#contenido" class="saltar">Saltar al contenido</a>

    @include('partials.header')

    {{-- Mensaje de éxito o error que manda el controlador con ->with().
         No se ve: app.js lo lee y lo enseña con SweetAlert2 --}}
    @if (session('success'))
        <div id="mensaje-flash" data-tipo="success" data-texto="{{ session('success') }}"></div>
    @elseif (session('error'))
        <div id="mensaje-flash" data-tipo="error" data-texto="{{ session('error') }}"></div>
    @endif

    <main class="container" id="contenido">
        {{-- Caja con los errores de validación (si hay) --}}
        @include('partials.errores')

        @yield('content')
    </main>

    @include('partials.footer')
</body>

</html>
