@extends('layouts.app')
@section('titulo', 'Editar médico')

@section('content')
<a href="{{ route('medics.index') }}">← Volver a médicos</a>
<h2>Editar médico</h2>

<form action="{{ route('medics.update', $medic) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="campo">
        <label for="name">Nombre</label><br>
        <input type="text" id="name" name="name" value="{{ old('name', $medic->user->name) }}" required>
    </div>
    <div class="campo">
        <label for="email">Correo electrónico</label><br>
        <input type="email" id="email" name="email" value="{{ old('email', $medic->user->email) }}" autocomplete="off" required>
    </div>
    {{-- autocomplete="new-password": que el navegador NO rellene aquí la contraseña
         guardada del administrador (si no, al guardar se le pondría al médico). --}}
    <div class="campo">
        <label for="password">Nueva contraseña (déjalo vacío para mantener la actual)</label><br>
        <input type="password" id="password" name="password" minlength="8" autocomplete="new-password">
    </div>
    <div class="campo">
        <label for="phone">Teléfono de contacto</label><br>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $medic->user->phone) }}" required>
    </div>
    <div class="campo">
        <label for="hospital">Hospital</label><br>
        <input type="text" id="hospital" name="hospital" value="{{ old('hospital', $medic->hospital) }}" required>
    </div>
    <div class="campo">
        <label>
            <input type="checkbox" name="is_member" value="1" @checked(old('is_member', $medic->is_member))>
            Miembro del Comité de Expertos
        </label>
    </div>
    <input type="submit" value="Guardar cambios">
</form>
@endsection
