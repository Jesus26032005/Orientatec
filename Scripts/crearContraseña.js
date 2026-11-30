function ocultarMensaje() {
    const mensaje = document.getElementById('mensajeRecuperacion');
    mensaje.classList.add('oculto');
}

function mostrarMensaje(texto) {
    const mensaje = document.getElementById('mensajeRecuperacion');
    mensaje.textContent = texto;
    mensaje.classList.remove('oculto');
}

function bloquearPantallaYRedirigir() {
    const overlay = document.createElement('div');
    overlay.style.width = '100%';
    overlay.style.height = '100%';
    overlay.style.backgroundColor = 'transparent';
    overlay.style.zIndex = '1';
    overlay.style.position = 'fixed';
    overlay.style.top = '0';
    overlay.style.left = '0';

    document.body.style.overflow = 'hidden';
    document.body.appendChild(overlay);

    setTimeout(() => {
        window.location.href = '../Subpaginas/inicioSesion.php';
    }, 1500);
}

function obtenerFormDataConToken(form) {
    const formData = new FormData(form);
    const params = new URLSearchParams(window.location.search);
    const token = params.get('token');

    if (token) {
        formData.append('token', token);
    }

    return formData;
}

function enviarNuevaContrasena(formData) {
    fetch('../Datos/crearContraseña.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
    })
    .then(respuesta => respuesta.text())
    .then(texto => {
        mostrarMensaje(texto);

        if (texto.includes("Contraseña actualizada")) {
            bloquearPantallaYRedirigir();
        }
    })
    .catch(() => {
        mostrarMensaje('Hubo un error al enviar la solicitud de recuperación.');
    });
}

function manejarFormularioNuevaContrasena(event) {
    event.preventDefault();

    const form = event.target;
    const formData = obtenerFormDataConToken(form);

    ocultarMensaje();

    setTimeout(() => {
        enviarNuevaContrasena(formData);
    }, 300);
}

document.getElementById('form').addEventListener('submit', manejarFormularioNuevaContrasena);
