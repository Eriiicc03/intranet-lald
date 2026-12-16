@extends('layouts.app')
@section('titulo', 'Editar administrador')

@section('content')
<h2>Editar administrador</h2>
<form action="{{ route('administrators.update', $administrator) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="campo">
        <label for="user">Usuario</label><br>
        <input type="text" id="user" name="user" value="{{$administrator->user}}">
    </div>
    <div class="campo">
        <label for="password">Nueva contraseña (déjalo vacío para mantener la actual)</label><br>
        <input type="password" id="password" name="password" autocomplete="new-password">
    </div>
    <input type="submit" value="Enviar">
</form>
@endsection
