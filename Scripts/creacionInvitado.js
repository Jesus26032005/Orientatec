function ocultarMensaje(elemento) {
    elemento.classList.add('oculto');
}

function redirigirConRetraso(url, tiempo) {
    setTimeout(() => {
        window.location.href = url;
    }, tiempo);
}

function mostrarBloqueoPantalla() {
    const bloqueo = document.createElement('div');
    bloqueo.style.position = 'fixed';
    bloqueo.style.top = '0';
    bloqueo.style.left = '0';
    bloqueo.style.width = '100vw';
    bloqueo.style.height = '100vh';
    bloqueo.style.backgroundColor = 'transparent';
    bloqueo.style.zIndex = '1';
    document.body.style.overflow = 'hidden';
    document.body.appendChild(bloqueo);
}

function mostrarMensaje(elemento, texto) {
    elemento.textContent = texto;
    elemento.classList.remove('oculto');
}

function iniciarSesionInvitado(mensaje) {
    fetch('../Datos/iniciarInvitado.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'modo=invitado',
        credentials: 'include'
    })
    .then(respuestaFetch => respuestaFetch.text())
    .then(respuesta => {
        if (respuesta.includes("Exito en iniciar invitado")) {
            mostrarMensaje(mensaje, "Iniciando sesión como invitado...");
            mostrarBloqueoPantalla();
            redirigirConRetraso('../index.php', 1500);
        } else {
            mostrarMensaje(mensaje, "Hubo un error al iniciar sesión como invitado.");
        }
    })
    .catch(() => {
        mostrarMensaje(mensaje, "Hubo un problema con la conexión. Inténtalo de nuevo.");
    });
}

function manejarInicioInvitado(event) {
    event.preventDefault();

    const mensaje = document.getElementById('mensajeRegistro');
    ocultarMensaje(mensaje);

    iniciarSesionInvitado(mensaje);
}

document.getElementById('inicioComoInvitado').addEventListener('click', manejarInicioInvitado);