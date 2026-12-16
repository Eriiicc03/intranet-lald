@extends('layouts.app')
@section('titulo', 'Nuevo administrador')

@section('content')
<h2>Nuevo administrador</h2>
<form action="{{route('administrators.store')}}" method="POST">
    @csrf
    <div class="campo">
        <label for="user">Usuario</label><br>
        <input type="text" id="user" name="user" autocomplete="off">
    </div>
    <div class="campo">
        <label for="password">Contraseña</label><br>
        <input type="password" id="password" name="password" autocomplete="new-password">
    </div>
    <input type="submit" value="Enviar">
</form>
@endsection
