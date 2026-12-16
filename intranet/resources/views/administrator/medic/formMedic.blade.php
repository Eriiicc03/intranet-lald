@extends('layouts.app')
@section('titulo', 'Nuevo médico')

@section('content')
<a href="{{ route('medics.index') }}">← Volver a médicos</a>
<h2>Nuevo médico</h2>

{{-- old('campo') vuelve a poner lo escrito si la validación falla --}}
<form action="{{ route('medics.store') }}" method="POST">
    @csrf
    <div class="campo">
        <label for="name">Nombre</label><br>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="campo">
        <label for="email">Correo electrónico</label><br>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="off" required>
    </div>
    {{-- autocomplete="new-password": que el navegador NO rellene aquí la contraseña
         guardada del administrador (si no, al guardar se le pondría al médico). --}}
    <div class="campo">
        <label for="password">Contraseña (mínimo 8 caracteres)</label><br>
        <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
    </div>
    <div class="campo">
        <label for="phone">Teléfono de contacto</label><br>
        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required>
    </div>
    <div class="campo">
        <label for="hospital">Hospital</label><br>
        <input type="text" id="hospital" name="hospital" value="{{ old('hospital') }}" required>
    </div>
    <div class="campo">
        {{-- Solo el administrador puede marcar esta casilla --}}
        <label>
            <input type="checkbox" name="is_member" value="1" @checked(old('is_member'))>
            Miembro del Comité de Expertos
        </label>
    </div>
    <input type="submit" value="Enviar">
</form>
@endsection
