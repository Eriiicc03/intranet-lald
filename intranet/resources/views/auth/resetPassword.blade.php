@extends('layouts.app')
@section('titulo', 'Nueva contraseña')

@section('content')
<div class="caja-login">
    <h2>Nueva contraseña</h2>

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        {{-- El token del enlace del correo viaja oculto en el formulario --}}
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="campo">
            <label for="email">Correo electrónico</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
        </div>
        <div class="campo">
            <label for="password">Contraseña nueva (mínimo 8 caracteres)</label><br>
            <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="campo">
            <label for="password_confirmation">Repite la contraseña</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
        </div>
        <input type="submit" value="Guardar contraseña">
    </form>
</div>
@endsection
