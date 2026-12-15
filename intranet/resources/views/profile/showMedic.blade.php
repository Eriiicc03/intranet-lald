@extends('layouts.app')
@section('titulo', 'Mi perfil')

@section('content')
<h2>Mi perfil</h2>

{{-- Datos de la cuenta: solo los puede cambiar la asociación --}}
<table>
    <tr>
        <th>Nombre</th>
        <td>{{ $user->name }}</td>
    </tr>
    <tr>
        <th>Correo electrónico</th>
        <td>{{ $user->email }}</td>
    </tr>
    <tr>
        <th>Comité de Expertos</th>
        <td>
            {{-- Solo lo puede cambiar el administrador --}}
            @if ($medic->is_member)
                <span class="etiqueta etiqueta-si">Miembro</span>
            @else
                No eres miembro. Si quieres formar parte, ponte en contacto con la asociación.
            @endif
        </td>
    </tr>
</table>

{{-- Datos que puede cambiar el propio médico --}}
<h3>Mis datos</h3>
<form action="{{ route('medic.profile.update') }}" method="POST">
    @csrf
    @method('PUT')
    <div class="campo">
        <label for="phone">Teléfono de contacto</label><br>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
    </div>
    <div class="campo">
        <label for="hospital">Hospital</label><br>
        <input type="text" id="hospital" name="hospital" value="{{ old('hospital', $medic->hospital) }}" required>
    </div>

    <h3>Cambiar contraseña</h3>
    <p>Déjalo vacío si no quieres cambiarla.</p>
    <div class="campo">
        <label for="password">Contraseña nueva (mínimo 8 caracteres)</label><br>
        <input type="password" id="password" name="password" minlength="8" autocomplete="new-password">
    </div>
    <div class="campo">
        <label for="password_confirmation">Repite la contraseña</label><br>
        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password">
    </div>

    <input type="submit" value="Guardar cambios">
</form>
@endsection
