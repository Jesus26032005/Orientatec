function ocultarMensaje(mensaje) {
    mensaje.classList.add('oculto');
}

function mostrarBloqueo() {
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

function mostrarMensaje(mensaje, texto) {
    mensaje.textContent = texto;
    mensaje.classList.remove('oculto');
}

function manejarRespuesta(texto, mensaje) {
     mostrarMensaje(mensaje, texto);
    if (texto.trim() === "Exito") {
        mostrarBloqueo();
        setTimeout(() => {
            window.location.href = '../index.php';
        }, 1500);
    }
}

function realizarPeticion(formData, mensaje) {
    setTimeout(() => {
        fetch('../Datos/inicio_sesion.php', {
            method: 'POST',
            body: formData,
            credentials: 'include'
        })
        .then(respuesta => respuesta.text())
        .then(texto => manejarRespuesta(texto, mensaje))
        .catch(() => {
            mostrarMensaje(mensaje, 'Hubo un error al iniciar sesión, intente de nuevo.');
        });
    }, 300);
}

function manejarEnvioFormulario(event) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    const mensaje = document.getElementById('mensajeRegistro');
    
    ocultarMensaje(mensaje);
    realizarPeticion(formData, mensaje);
}

function inicializarFormulario() {
    const form = document.getElementById('form');
    form.addEventListener('submit', manejarEnvioFormulario);
}

window.addEventListener('DOMContentLoaded', inicializarFormulario);
