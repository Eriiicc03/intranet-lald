<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Presentacion</title>
</head>
<body>
    <form action="{{ route('presentations.update', $presentation) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="text" name="speaker" value="{{ old('speaker', $presentation->speaker) }}">
        <input type="date" name="date" value="{{ old('date', $presentation->date?->format('Y-m-d')) }}">
        <input type="text" name="city" value="{{ old('city', $presentation->city) }}">
        <input type="text" name="minutes" value="{{ old('minutes', $presentation->minutes) }}">
        <input type="text" name="address" value="{{ old('address', $presentation->address) }}">
        <input type="submit" value="Guardar cambios">
    </form>
</body>
</html>