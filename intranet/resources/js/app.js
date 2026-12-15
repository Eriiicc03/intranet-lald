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
