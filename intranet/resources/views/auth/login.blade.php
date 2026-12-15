@extends('layouts.app')
@section('titulo', 'Iniciar sesión')

@section('content')
<div class="caja-login">
    <h2>Intranet LAL-D</h2>
    <p>Accede con tu usuario de administrador o con el correo de tu cuenta de médico o de familia.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="campo">
            <label for="login">Usuario o correo electrónico</label><br>
            <input type="text" id="login" name="login" value="{{ old('login') }}" autocomplete="username" required autofocus>
        </div>
        <div class="campo">
            <label for="password">Contraseña</label><br>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <input type="submit" value="Entrar">
    </form>

    <p><a href="{{ route('password.request') }}">¿Has olvidado la contraseña?</a></p>
</div>
@endsection
