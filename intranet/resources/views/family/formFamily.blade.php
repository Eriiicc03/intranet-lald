<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($family) ? 'Editar Familia' : 'Nueva Familia' }}</title>
</head>
<body>
    <a href="{{ route('families.index') }}">Volver al listado</a>

    <form id="form-familia"
          action="{{ isset($family) ? route('families.update', $family->user_id) : route('families.store') }}"
          method="POST"
          onsubmit="return validarConfirmacion(event)">
        @csrf

        @if (isset($family))
            @method('PUT')
        @endif

        <h3>Datos de la familia</h3>

        <div>
            <input type="text" id="fam-name" name="name" placeholder="Nombre de la familia / tutor" value="{{ $family->user->name ?? '' }}">
            <input type="email" id="fam-email" name="email" placeholder="Correo electrónico" value="{{ $family->user->email ?? '' }}">
            <input type="text" id="fam-phone" name="phone" placeholder="Teléfono" value="{{ $family->user->phone ?? '' }}">
            <input type="password" id="fam-password" name="password" placeholder="{{ isset($family) ? 'Nueva contraseña (opcional)' : 'Contraseña' }}">
            <input type="text" id="fam-address" name="address" placeholder="Dirección" value="{{ $family->address ?? '' }}">
        </div>

        <div>
            <label>
                <input type="checkbox" name="whatsapp_consent" value="1" @checked($family->whatsapp_consent ?? false)>
                Consentimiento WhatsApp
            </label>
            <label>
                <input type="checkbox" name="data_consent" value="1" @checked($family->data_consent ?? false)>
                Consentimiento de datos
            </label>
            <label>
                <input type="checkbox" name="photo_consent" value="1" @checked($family->photo_consent ?? false)>
                Consentimiento de fotos
            </label>
        </div>

        <hr>

        <h3>Pacientes de la familia</h3>

        <button type="button" onclick="abrirModalPaciente()">+ Añadir paciente</button>

        <table id="tabla-pacientes" border="1" style="margin-top: 10px; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Nombre del paciente</th>
                    <th>Fecha de nacimiento</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @if (isset($family))
                    @foreach ($family->patients as $i => $patient)
                        <tr>
                            <td>
                                <span class="texto-nombre">{{ $patient->name }}</span>
                                <input type="hidden" name="patients[{{ $i }}][id_pat]" value="{{ $patient->id_pat }}">
                                <input type="hidden" name="patients[{{ $i }}][name]" value="{{ $patient->name }}">
                            </td>
                            <td>
                                <span class="texto-fecha">{{ $patient->birth_date->format('d/m/Y') }}</span>
                                <input type="hidden" name="patients[{{ $i }}][birth_date]" value="{{ $patient->birth_date->format('Y-m-d') }}">
                            </td>
                            <td>
                                <button type="button" onclick="editarFilaPaciente(this)">Editar</button>
                                <button type="button" onclick="this.closest('tr').remove()">Quitar</button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <hr>

        <button type="submit">Confirmar</button>
    </form>

    {{-- Modal reutilizable para añadir o editar un paciente de la tabla --}}
    <dialog id="modal-paciente">
        <h3 id="modal-titulo">Añadir paciente</h3>

        <div>
            <label for="pac-name">Nombre:</label>
            <input type="text" id="pac-name" placeholder="Nombre del paciente">
        </div>

        <div style="margin-top: 8px;">
            <label for="pac-birth">Fecha de nacimiento:</label>
            <input type="date" id="pac-birth">
        </div>

        <div style="margin-top: 12px;">
            <button type="button" id="modal-btn-guardar" onclick="guardarPacienteEnTabla()">Añadir</button>
            <button type="button" onclick="cerrarModalPaciente()">Cancelar</button>
        </div>
    </dialog>

    <script>
        let indicePaciente = {{ isset($family) ? $family->patients->count() : 0 }};
        const familiaExisteEnBD = {{ isset($family) ? 'true' : 'false' }};
        let filaEditando = null;

        function abrirModalPaciente() {
            filaEditando = null;
            document.getElementById('modal-titulo').textContent = 'Añadir paciente';
            document.getElementById('modal-btn-guardar').textContent = 'Añadir';
            document.getElementById('pac-name').value = '';
            document.getElementById('pac-birth').value = '';
            document.getElementById('modal-paciente').showModal();
        }

        function editarFilaPaciente(boton) {
            filaEditando = boton.closest('tr');

            const nombreActual = filaEditando.querySelector('input[name$="[name]"]').value;
            const fechaActual = filaEditando.querySelector('input[name$="[birth_date]"]').value;

            document.getElementById('modal-titulo').textContent = 'Editar paciente';
            document.getElementById('modal-btn-guardar').textContent = 'Guardar';
            document.getElementById('pac-name').value = nombreActual;
            document.getElementById('pac-birth').value = fechaActual;
            document.getElementById('modal-paciente').showModal();
        }

        function cerrarModalPaciente() {
            filaEditando = null;
            document.getElementById('modal-paciente').close();
        }

        function guardarPacienteEnTabla() {
            const nombre = document.getElementById('pac-name').value.trim();
            const fecha = document.getElementById('pac-birth').value;

            if (nombre === '' || fecha === '') {
                alert('Debes rellenar el nombre y la fecha de nacimiento del paciente.');
                return;
            }

            const [anio, mes, dia] = fecha.split('-');
            const fechaVisual = `${dia}/${mes}/${anio}`;

            if (filaEditando) {
                // Actualizamos la fila existente manteniendo su id_pat oculto si ya estaba en BD
                filaEditando.querySelector('.texto-nombre').textContent = nombre;
                filaEditando.querySelector('input[name$="[name]"]').value = nombre;
                filaEditando.querySelector('.texto-fecha').textContent = fechaVisual;
                filaEditando.querySelector('input[name$="[birth_date]"]').value = fecha;
            } else {
                // Creamos una fila nueva en la tabla
                const tbody = document.querySelector('#tabla-pacientes tbody');
                const fila = document.createElement('tr');

                fila.innerHTML = `
                    <td>
                        <span class="texto-nombre"></span>
                        <input type="hidden" name="patients[${indicePaciente}][name]">
                    </td>
                    <td>
                        <span class="texto-fecha"></span>
                        <input type="hidden" name="patients[${indicePaciente}][birth_date]">
                    </td>
                    <td>
                        <button type="button" onclick="editarFilaPaciente(this)">Editar</button>
                        <button type="button" onclick="this.closest('tr').remove()">Quitar</button>
                    </td>
                `;

                fila.querySelector('.texto-nombre').textContent = nombre;
                fila.querySelector('input[name$="[name]"]').value = nombre;
                fila.querySelector('.texto-fecha').textContent = fechaVisual;
                fila.querySelector('input[name$="[birth_date]"]').value = fecha;

                tbody.appendChild(fila);
                indicePaciente++;
            }

            cerrarModalPaciente();
        }

        function validarConfirmacion(event) {
            const name = document.getElementById('fam-name').value.trim();
            const email = document.getElementById('fam-email').value.trim();
            const phone = document.getElementById('fam-phone').value.trim();
            const password = document.getElementById('fam-password').value.trim();
            const address = document.getElementById('fam-address').value.trim();

            if (!familiaExisteEnBD && (name === '' || email === '' || phone === '' || password === '' || address === '')) {
                event.preventDefault();
                alert('No se puede confirmar: la familia aún no existe en la base de datos. Completa los datos de la familia para crearla antes de confirmar.');
                return false;
            }

            if (familiaExisteEnBD && (name === '' || email === '' || phone === '' || address === '')) {
                event.preventDefault();
                alert('No puedes dejar vacíos los datos obligatorios de la familia.');
                return false;
            }

            return true;
        }
    </script>
</body>
</html>