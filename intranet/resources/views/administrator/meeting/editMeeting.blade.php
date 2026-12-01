<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar meeting</title>
</head>

<body>
    <form action="{{ route('meetings.update', $meeting) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="text" name="name" value="{{ old('name', $meeting->name) }}">
        <input type="date" name="date" value="{{ old('date', $meeting->date?->format('Y-m-d')) }}">
        <input type="time" name="time" value="{{ old('time', substr((string) $meeting->time, 0, 5)) }}">
        <input type="text" name="city" value="{{ old('city', $meeting->city) }}">
        <input type="file" name="pdf_info" accept="application/pdf,.pdf">
        <input type="submit" value="Guardar cambios">
    </form>
</body>

</html>