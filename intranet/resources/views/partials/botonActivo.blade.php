{{-- Botón para activar o desactivar un usuario.
     Se usa en los listados de médicos y familias: @include('partials.botonActivo', ['user' => ...])
     La clase "form-activo" la usa app.js para hacerlo sin recargar la página. --}}
<form action="{{ route('users.active', $user) }}" method="POST" class="form-activo">
    @csrf
    @method('PATCH')
    <button type="submit" class="{{ $user->active ? 'btn-secundario' : '' }}">
        {{ $user->active ? 'Desactivar' : 'Activar' }}
    </button>
</form>
