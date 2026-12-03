<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo meeting</title>
</head>

<body>
    <h2>Nuevo meeting</h2>
    <form action="{{route('meetings.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 0.75rem;">
            <label for="name">Nombre</label><br>
            <input type="text" id="name" name="name">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="date">Fecha</label><br>
            <input type="date" id="date" name="date">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="time">Hora</label><br>
            <input type="time" id="time" name="time">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="city">Ciudad</label><br>
            <input type="text" id="city" name="city">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="pdf_info">PDF informativo (opcional)</label><br>
            <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
        </div>
        <input type="submit" value="Enviar">
    </form>
</body>

</html>
