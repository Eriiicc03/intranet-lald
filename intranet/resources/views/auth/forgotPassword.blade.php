@extends('layouts.app')
@section('titulo', 'Recuperar contraseña')

@section('content')
<div class="caja-login">
    <a href="{{ route('login') }}">← Volver a iniciar sesión</a>
    <h2>¿Has olvidado la contraseña?</h2>
    <p>Escribe el correo de tu cuenta y te enviaremos un enlace para crear una contraseña nueva.</p>

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="campo">
            <label for="email">Correo electrónico</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        </div>
        <input type="submit" value="Enviar enlace">
    </form>
</div>
@endsection
