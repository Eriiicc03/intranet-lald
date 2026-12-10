@extends('layouts.app')

@section('titulo', 'Gestión de Familias')

@section('content')
<a href="{{ route('families.create') }}">Nueva familia</a>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($families as $family)
            <tr>
                <td>{{ $family->user->name }}</td>
                <td>{{ $family->user->email }}</td>
                <td>{{ $family->address }}</td>
                <td>
                    <a href="{{ route('families.show', $family->user_id) }}">
                        <button type="button">Info</button>
                    </a>

                    <a href="{{ route('families.edit', $family->user_id) }}">
                        <button type="button">Editar</button>
                    </a>

                    <button type="button"
                            data-id="{{ $family->user_id }}"
                            data-name="{{ $family->user->name }}"
                            onclick="abrirModalServicio(this)">
                        Solicitar Servei
                    </button>

                    <form action="{{ route('families.destroy', $family->user_id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar esta familia?')">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<dialog id="modal-servicio">
    <h3>Solicitar servicio — <span id="modal-family-name"></span></h3>

    <form action="{{ route('requests.store') }}" method="POST">
        @csrf
        <input type="hidden" id="modal-user-id" name="user_id" value="">

        <div>
            <label for="type">Servicio:</label>
            <select id="type" name="type" required>
                <option value="">Selecciona una opción...</option>
                <option value="psychological_support">Soporte psicológico</option>
                <option value="social_support">Soporte social</option>
                <option value="clinical_advice">Asesoramiento clínico</option>
            </select>
        </div>

        <div style="margin-top: 8px;">
            <label for="observations">Observaciones:</label><br>
            <textarea id="observations" name="observations" rows="3" cols="35" placeholder="Añade observaciones..."></textarea>
        </div>

        <div style="margin-top: 12px;">
            <button type="submit">Confirmar</button>
            <button type="button" onclick="document.getElementById('modal-servicio').close()">Cancelar</button>
        </div>
    </form>
</dialog>

<script>
    function abrirModalServicio(boton) {
        const dialog = document.getElementById('modal-servicio');
        dialog.querySelector('form').reset();
        document.getElementById('modal-user-id').value = boton.dataset.id;
        document.getElementById('modal-family-name').textContent = boton.dataset.name;
        dialog.showModal();
    }
</script>
@endsection