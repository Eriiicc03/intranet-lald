// resources/js/app.js
// Aquí cargamos las librerías de JavaScript de la intranet.
// Vite junta este archivo y lo mete en el layout con @vite (layouts/app.blade.php).

import GLightbox from 'glightbox';
import 'glightbox/dist/css/glightbox.min.css';

import Swal from 'sweetalert2';
// SweetAlert2 ya trae su CSS dentro, no hace falta importarlo aparte


// ---------- 1. GLIGHTBOX: VISOR DE FOTOS ----------
// Convierte en visor todos los enlaces con clase "glightbox"
GLightbox({ selector: '.glightbox', loop: true });


// ---------- 2. SWEETALERT2: CONFIRMAR ANTES DE ELIMINAR ----------
// Sustituye al confirm() del navegador.
// Funciona con cualquier formulario que tenga la clase "form-eliminar".
// El texto de la pregunta se pone en el atributo data-mensaje del formulario.
document.querySelectorAll('.form-eliminar').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
        // Paramos el envío para preguntar primero
        evento.preventDefault();

        Swal.fire({
            title: '¿Estás seguro?',
            text: formulario.dataset.mensaje,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#fe2950', // rojo de .btn-peligro
            cancelButtonColor: '#929192',  // gris de .btn-secundario
        }).then((resultado) => {
            // Si pulsa "Sí, eliminar", enviamos el formulario de verdad
            if (resultado.isConfirmed) {
                formulario.submit();
            }
        });
    });
});


// ---------- 3. SWEETALERT2: MENSAJES DE ÉXITO Y ERROR ----------
// Los controladores hacen ->with('success', '...') o ->with('error', '...').
// El layout pone ese texto en un <div id="mensaje-flash"> y aquí lo mostramos.
const mensajeFlash = document.getElementById('mensaje-flash');

if (mensajeFlash) {
    Swal.fire({
        icon: mensajeFlash.dataset.tipo,   // 'success' o 'error'
        text: mensajeFlash.dataset.texto,
        toast: true,                       // aviso pequeño en una esquina
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,                       // se cierra solo a los 3 segundos
        timerProgressBar: true,
    });
}


// ---------- 4. VALIDACIÓN DE FORMULARIOS ----------
// Antes de enviar un formulario POST comprobamos los campos en el navegador
// y enseñamos el error debajo de cada campo, en castellano.
// Usa los atributos que ya ponemos en el HTML: required, type="email", type="url",
// minlength, min y max. El servidor vuelve a validar igualmente ($request->validate).

// Devuelve el mensaje de error de un campo, o '' si está bien
function mensajeDeError(campo) {
    const v = campo.validity; // objeto del navegador con lo que falla

    if (v.valueMissing) return 'Este campo es obligatorio.';
    if (v.typeMismatch && campo.type === 'email') return 'Escribe un correo válido (ejemplo@correo.com).';
    if (v.typeMismatch && campo.type === 'url') return 'Escribe una URL que empiece por http:// o https://';
    if (v.tooShort) return `Tiene que tener al menos ${campo.minLength} caracteres.`;
    if (v.rangeUnderflow) return `El valor mínimo es ${campo.min}.`;
    if (v.rangeOverflow) return `El valor máximo es ${campo.max}.`;

    // "Repite la contraseña" tiene que ser igual que la contraseña
    if (campo.name === 'password_confirmation') {
        const password = campo.form.querySelector('[name="password"]');
        if (password && password.value !== campo.value) return 'Las contraseñas no coinciden.';
    }

    return '';
}

// Pone o quita el mensaje rojo debajo del campo
function pintarError(campo, mensaje) {
    // El mensaje va justo después del campo
    let aviso = campo.nextElementSibling?.classList.contains('error-campo') ? campo.nextElementSibling : null;

    // Si no hay error y tampoco había mensaje, no hay nada que hacer
    if (!aviso && mensaje === '') return;

    if (!aviso) {
        aviso = document.createElement('span');
        aviso.className = 'error-campo';
        aviso.setAttribute('role', 'alert'); // los lectores de pantalla lo leen
        campo.insertAdjacentElement('afterend', aviso);
    }

    aviso.textContent = mensaje;
    campo.classList.toggle('campo-error', mensaje !== '');
    campo.setAttribute('aria-invalid', mensaje !== '' ? 'true' : 'false');
}

document.querySelectorAll('form[method="POST"]').forEach((formulario) => {
    // Desactivamos los globos del navegador: los mensajes los ponemos nosotros
    formulario.noValidate = true;

    formulario.addEventListener('submit', (evento) => {
        let primerError = null;

        formulario.querySelectorAll('input, select, textarea').forEach((campo) => {
            // Saltamos los campos ocultos, los botones y las casillas
            if (['hidden', 'submit', 'button', 'checkbox'].includes(campo.type) || campo.disabled) return;

            const mensaje = mensajeDeError(campo);
            pintarError(campo, mensaje);

            if (mensaje && !primerError) primerError = campo;
        });

        if (primerError) {
            // Hay errores: no se envía y ponemos el cursor en el primero
            evento.preventDefault();
            primerError.focus();
        }
    });

    // Cuando el usuario corrige el campo, el error se va al momento
    formulario.addEventListener('input', (evento) => {
        if (evento.target.classList.contains('campo-error')) {
            pintarError(evento.target, mensajeDeError(evento.target));
        }
    });
});


// ---------- 5. FILTRO DE TABLAS AL ESCRIBIR ----------
// Un input con data-filtrar-tabla="id-de-la-tabla" esconde las filas
// que no contienen el texto escrito, sin recargar la página.
document.querySelectorAll('[data-filtrar-tabla]').forEach((buscador) => {
    const tabla = document.getElementById(buscador.dataset.filtrarTabla);
    if (!tabla) return;

    buscador.addEventListener('input', () => {
        const texto = buscador.value.trim().toLowerCase();

        tabla.querySelectorAll('tbody tr').forEach((fila) => {
            const coincide = fila.textContent.toLowerCase().includes(texto);
            fila.hidden = !coincide;
        });
    });
});


// ---------- 6. CASILLA "MARCAR TODAS" ----------
// <input type="checkbox" class="marcar-todas" data-grupo="medics[]">
// marca o desmarca todas las casillas con name="medics[]"
document.querySelectorAll('.marcar-todas').forEach((maestra) => {
    maestra.addEventListener('change', () => {
        document.querySelectorAll(`input[name="${maestra.dataset.grupo}"]`).forEach((casilla) => {
            // Las filas escondidas por el filtro no se marcan
            if (!casilla.closest('tr')?.hidden) {
                casilla.checked = maestra.checked;
            }
        });
    });
});


// ---------- 7. CAMBIOS SIN RECARGAR LA PÁGINA (fetch) ----------
// Envía un formulario con fetch y devuelve la respuesta JSON del controlador.
// FormData coge todos los campos, también _token (CSRF) y _method (PUT/PATCH).
async function enviarConFetch(formulario) {
    const respuesta = await fetch(formulario.action, {
        method: 'POST',
        body: new FormData(formulario),
        headers: { 'Accept': 'application/json' }, // así el controlador responde JSON
    });

    if (!respuesta.ok) {
        throw new Error('Error ' + respuesta.status);
    }

    return respuesta.json();
}

// Aviso pequeño en la esquina (el mismo estilo que los mensajes flash)
function avisar(icono, texto) {
    Swal.fire({
        icon: icono,
        text: texto,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
}

// 7.1 Estado de una solicitud: al cambiar el desplegable se guarda al momento
document.querySelectorAll('.cambiar-estado').forEach((select) => {
    select.addEventListener('change', async () => {
        try {
            const datos = await enviarConFetch(select.form);
            avisar('success', datos.message);
        } catch (error) {
            avisar('error', 'No se ha podido cambiar el estado.');
        }
    });
});

// 7.2 Activar / desactivar usuario: pregunta, guarda y cambia el botón y la etiqueta
document.querySelectorAll('.form-activo').forEach((formulario) => {
    formulario.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        const boton = formulario.querySelector('button');
        const vaADesactivar = boton.textContent.trim() === 'Desactivar';

        // Solo preguntamos al desactivar, porque deja al usuario sin acceso
        if (vaADesactivar) {
            const resultado = await Swal.fire({
                title: '¿Desactivar este usuario?',
                text: 'No podrá entrar en la intranet hasta que lo vuelvas a activar.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#fe2950',
                cancelButtonColor: '#929192',
            });
            if (!resultado.isConfirmed) return;
        }

        try {
            const datos = await enviarConFetch(formulario);

            // Cambiamos el texto y el color del botón
            boton.textContent = datos.active ? 'Desactivar' : 'Activar';
            boton.classList.toggle('btn-secundario', datos.active);

            // Y la etiqueta de estado de la misma fila de la tabla
            const etiqueta = formulario.closest('tr')?.querySelector('.estado-usuario');
            if (etiqueta) {
                etiqueta.textContent = datos.active ? 'Activo' : 'Desactivado';
                etiqueta.classList.toggle('etiqueta-si', datos.active);
            }

            avisar('success', datos.message);
        } catch (error) {
            avisar('error', 'No se ha podido cambiar el estado del usuario.');
        }
    });
});
