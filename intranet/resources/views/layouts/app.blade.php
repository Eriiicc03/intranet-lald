<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Cada vista pone su título con @section('titulo', '...') --}}
    <title>@yield('titulo', 'LAL-D Intranet')</title>

    {{-- Letras de lald.org: Abel (texto) y Anton (títulos) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abel&family=Anton&display=swap" rel="stylesheet">

    {{-- Hoja de estilos de la intranet (public/css/admin.css) --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>
    @include('partials.header')

    <div class="container">
        @yield('content')
    </div>

    @include('partials.footer')
</body>

</html>
