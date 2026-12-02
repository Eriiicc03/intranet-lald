<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar meeting</title>
</head>

<body>
    <h2>Editar meeting</h2>
    <form action="{{ route('meetings.update', $meeting) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 0.75rem;">
            <label for="name">Nombre</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $meeting->name) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="date">Fecha</label><br>
            <input type="date" id="date" name="date" value="{{ old('date', $meeting->date?->format('Y-m-d')) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="time">Hora</label><br>
            <input type="time" id="time" name="time" value="{{ old('time', substr((string) $meeting->time, 0, 5)) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="city">Ciudad</label><br>
            <input type="text" id="city" name="city" value="{{ old('city', $meeting->city) }}">
        </div>
        <div style="margin-bottom: 0.75rem;">
            <label for="pdf_info">PDF informativo (déjalo vacío para mantener el actual)</label><br>
            <input type="file" id="pdf_info" name="pdf_info" accept="application/pdf,.pdf">
        </div>
        <input type="submit" value="Guardar cambios">
    </form>
</body>

</html>
