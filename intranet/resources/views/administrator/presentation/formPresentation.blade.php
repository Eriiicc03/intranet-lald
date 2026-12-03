<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva presentación</title>
</head>

<body>
    <h2>Nueva presentación</h2>
    <form action="{{route('presentations.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 0.75rem;">
            <label for="speaker">Ponente</label><br>
            <input type="text" id="speaker" name="speaker">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="date">Fecha</label><br>
            <input type="date" id="date" name="date">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="city">Ciudad</label><br>
            <input type="text" id="city" name="city">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="minutes">Duración en minutos (opcional)</label><br>
            <input type="text" id="minutes" name="minutes">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="address">Dirección</label><br>
            <input type="text" id="address" name="address">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="pdf_info">PDF informativo (opcional)</label><br>
            <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
        </div>
        <input type="submit" value="Enviar">
    </form>
</body>

</html>
