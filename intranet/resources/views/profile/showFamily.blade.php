@extends('layouts.app')
@section('titulo', 'Mi perfil')

@section('content')
<h2>Mi perfil</h2>

{{-- Datos de la cuenta: solo los puede cambiar la asociación --}}
<table>
    <tr>
        <th>Nombre de la familia / tutor</th>
        <td>{{ $user->name }}</td>
    </tr>
    <tr>
        <th>Correo electrónico</th>
        <td>{{ $user->email }}</td>
    </tr>
    <tr>
        <th>Pacientes</th>
        <td>
            @forelse ($family->patients as $patient)
                <div>{{ $patient->name }} (nacido/a el {{ $patient->birth_date->format('d/m/Y') }})</div>
            @empty
                Ninguno
            @endforelse
        </td>
    </tr>
</table>
<p>Si el nombre, el correo o los pacientes no son correctos, ponte en contacto con la asociación.</p>

{{-- Datos que puede cambiar la propia familia --}}
<h3>Mis datos</h3>
<form action="{{ route('family.profile.update') }}" method="POST">
    @csrf
    @method('PUT')
    <div class="campo">
        <label for="phone">Teléfono</label><br>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
    </div>
    <div class="campo">
        <label for="address">Población</label><br>
        <input type="text" id="address" name="address" value="{{ old('address', $family->address) }}" required>
    </div>

    <h3>Consentimientos</h3>
    <div class="lista-casillas">
        <label>
            <input type="checkbox" name="photo_consent" value="1" @checked(old('photo_consent', $family->photo_consent))>
            Acepto aparecer en las fotografías de la asociación
        </label>
        <label>
            <input type="checkbox" name="whatsapp_consent" value="1" @checked(old('whatsapp_consent', $family->whatsapp_consent))>
            Acepto recibir comunicaciones por WhatsApp
        </label>
        <label>
            <input type="checkbox" name="data_consent" value="1" @checked(old('data_consent', $family->data_consent))>
            Acepto el tratamiento de mis datos personales
        </label>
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
