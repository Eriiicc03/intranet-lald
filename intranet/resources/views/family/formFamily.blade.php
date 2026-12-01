<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($family) ? 'Editar Familia' : 'Nueva Familia' }}</title>
</head>
<body>
    <a href="{{ route('families.index') }}">Volver al listado</a>

    <form action="{{ isset($family) ? route('families.update', $family->user_id) : route('families.store') }}" method="POST">
        @csrf

        @if (isset($family))
            @method('PUT')
        @endif

        <input type="text" name="name" placeholder="Nombre de la familia / tutor" value="{{ $family->user->name ?? '' }}">
        <input type="email" name="email" placeholder="Correo electrónico" value="{{ $family->user->email ?? '' }}">
        <input type="text" name="phone" placeholder="Teléfono" value="{{ $family->user->phone ?? '' }}">
        <input type="password" name="password" placeholder="{{ isset($family) ? 'Nueva contraseña (opcional)' : 'Contraseña' }}">
        <input type="text" name="address" placeholder="Dirección" value="{{ $family->address ?? '' }}">

        <label>
            <input type="checkbox" name="whatsapp_consent" value="1" @checked($family->whatsapp_consent ?? false)>
            Consentimiento para recibir mensajes de WhatsApp
        </label>
        <label>
            <input type="checkbox" name="data_consent" value="1" @checked($family->data_consent ?? false)>
            Consentimiento para el tratamiento de datos
        </label>
        <label>
            <input type="checkbox" name="photo_consent" value="1" @checked($family->photo_consent ?? false)>
            Consentimiento para el uso de fotos
        </label>

        <input type="submit" value="{{ isset($family) ? 'Actualizar' : 'Enviar' }}">
    </form>
</body>
</html>