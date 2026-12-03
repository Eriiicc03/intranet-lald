<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar presentación</title>
</head>
<body>
    <h2>Editar presentación</h2>
    <form action="{{ route('presentations.update', $presentation) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 0.75rem;">
            <label for="speaker">Ponente</label><br>
            <input type="text" id="speaker" name="speaker" value="{{ old('speaker', $presentation->speaker) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="date">Fecha</label><br>
            <input type="date" id="date" name="date" value="{{ old('date', $presentation->date?->format('Y-m-d')) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="city">Ciudad</label><br>
            <input type="text" id="city" name="city" value="{{ old('city', $presentation->city) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="minutes">Duración en minutos (opcional)</label><br>
            <input type="text" id="minutes" name="minutes" value="{{ old('minutes', $presentation->minutes) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="address">Dirección</label><br>
            <input type="text" id="address" name="address" value="{{ old('address', $presentation->address) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="pdf_info">PDF informativo (déjalo vacío para mantener el actual)</label><br>
            <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
        </div>
        <input type="submit" value="Guardar cambios">
    </form>
</body>
</html>
