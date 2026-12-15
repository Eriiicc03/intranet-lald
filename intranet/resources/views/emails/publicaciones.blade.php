{{-- Correo con publicaciones científicas (App\Mail\PublicacionesMail).
     En los correos el CSS tiene que ir dentro de cada etiqueta (style="..."),
     porque muchos programas de correo no cargan hojas de estilo. --}}
<!DOCTYPE html>
<html lang="es">
<body style="font-family: Arial, sans-serif; color: #000;">
    <h2 style="color: #0851a1;">Hola, {{ $medicName }}</h2>

    <p>Desde la Asociación LAL-D te compartimos estas publicaciones científicas que pueden ser de tu interés:</p>

    <ul>
        @foreach ($publications as $publication)
            <li style="margin-bottom: 10px;">
                <a href="{{ $publication->url }}" style="color: #0781c4;">{{ $publication->title }}</a><br>
                {{ $publication->author }} · {{ $publication->journal }} ({{ $publication->year }})
            </li>
        @endforeach
    </ul>

    <p>Un saludo,<br>Asociación LAL-D</p>
</body>
</html>
