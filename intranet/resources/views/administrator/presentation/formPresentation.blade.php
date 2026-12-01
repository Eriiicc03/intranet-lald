<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="{{route('presentations.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="speaker">
        <input type="date" name="date">
        <input type="time" name="city">
        <input type="text" name="minutes">
        <input type="text" name="address">
        <input type="submit" value="Enviar">
    </form>
</body>

</html>