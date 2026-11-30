<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <form action="{{route('families.store')}}" method="POST">
        <input type="text" name="user" placeholder="Usuario">
        <input type="password" name="password" placeholder="Contraseña">
        <input type="text" name="address" placeholder="Dirección">
        <input type="checkbox" name="whatsapp_consent" value="whatsapp consent"> Consentimiento para recibir mensajes de WhatsApp
        <input type="checkbox" name="data_consent" value="data consent"> Consentimiento para el tratamiento de datos
        <input type="checkbox" name="photo_consent" value="photo consent"> Consentimiento para el uso de fotos
        <input type="text" name="pacient" placeholder="Paciente"> <!-- O añadir una lista para seleccionar pacientes sin familia asignada.-->
        <input type="submit" value="Enviar">
    </form>
</body>

</html>