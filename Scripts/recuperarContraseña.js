function ocultarMensaje() {
    const mensaje = document.getElementById('mensajeRecuperacion');
    mensaje.classList.add('oculto');
}

function mostrarMensaje(texto) {
    const mensaje = document.getElementById('mensajeRecuperacion');
    mensaje.textContent = texto;
    mensaje.classList.remove('oculto');
}

function enviarSolicitudRecuperacion(formData) {
    fetch('../Datos/recuperar_contrasena.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
    })
    .then(respuesta => respuesta.text())
    .then(mostrarMensaje)
    .catch(() => {
        mostrarMensaje('Hubo un error al enviar la solicitud de recuperación.');
    });
}

function manejarEnvioFormulario(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    ocultarMensaje();
    setTimeout(() => {
        enviarSolicitudRecuperacion(formData);
    }, 300);
}

document.getElementById('form').addEventListener('submit', manejarEnvioFormulario);
