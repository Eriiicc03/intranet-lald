<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="{{route('meetings.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name">
        <input type="date" name="date">
        <input type="time" name="time">
        <input type="text" name="city">
        <input type="file" name="pdf_info" accept="application/pdf,.pdf">
        <input type="submit" value="Enviar">
    </form>
</body>

</html>