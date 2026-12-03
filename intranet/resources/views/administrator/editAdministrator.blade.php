<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar administrador</title>
</head>

<body>
    <h2>Editar administrador</h2>
    <form action="{{ route('administrators.update', $administrator) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 0.75rem;">
            <label for="user">Usuario</label><br>
            <input type="text" id="user" name="user" value="{{$administrator->user}}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="password">Nueva contraseña (déjalo vacío para mantener la actual)</label><br>
            <input type="password" id="password" name="password">
        </div>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>
