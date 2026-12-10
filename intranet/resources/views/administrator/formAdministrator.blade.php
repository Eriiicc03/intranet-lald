<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo administrador</title>
</head>

<body>
    <h2>Nuevo administrador</h2>
    <form action="{{route('administrators.store')}}" method="POST">
        @csrf
        <div style="margin-bottom: 0.75rem;">
            <label for="user">Usuario</label><br>
            <input type="text" id="user" name="user">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="password">Contraseña</label><br>
            <input type="password" id="password" name="password">
        </div>
        <input type="submit" value="Enviar">
    </form>
</body>

</html>
