function animarAlerta(alerta) {
  alerta.style.transition = 'opacity 2s ease';
  alerta.style.opacity = 0;
  setTimeout(() => alerta.style.opacity = 1, 50);
  setTimeout(() => alerta.style.opacity = 0, 2000);
  setTimeout(() => alerta.remove(), 3500);
}

function mostrarAlerta(mensaje) {
  const alerta = document.createElement('div');
  alerta.classList.add('alerta');
  alerta.innerHTML = `<p><strong>${mensaje}</strong></p>`;
  document.body.appendChild(alerta);
  animarAlerta(alerta);
}


function ocultarMensaje(mensaje) {
    mensaje.classList.add('oculto');
}

function mostrarMensaje(mensaje, texto) {
    mensaje.textContent = texto;
    mensaje.classList.remove('oculto');
}

function mostrarBloqueo() {
    const bloqueo = document.createElement('div');
    bloqueo.style.position = 'fixed';
    bloqueo.style.top = '0';
    bloqueo.style.left = '0';
    bloqueo.style.width = '100vw';
    bloqueo.style.height = '100vh';
    bloqueo.style.zIndex = '1';
    bloqueo.style.backgroundColor = 'transparent';
    document.body.style.overflow = 'hidden';
    document.body.appendChild(bloqueo);
}

function manejarRespuesta(texto, mensaje, modo) {
    mostrarMensaje(mensaje, texto);
    if (texto.includes("exitosamente") || texto.includes("Exito")) {
        mostrarBloqueo();
        setTimeout(() => {
            if (modo === "registro") {
                window.location.href = '../Subpaginas/inicioSesion.php';
            } else if (modo === "inicioSesion") {
                window.location.href = '../index.php';
            }
        }, 1500);
    }
}

function realizarPeticion(formData, mensaje, modo) {
    let solicitud;
    if (modo === "registro") {
        solicitud = "../Datos/registro_usuario.php";
    } else if (modo === "inicioSesion") {
        solicitud = "../Datos/inicio_sesion.php";
    }

    fetch(solicitud, {
        method: 'POST',
        body: formData,
        credentials: 'include'
    })
    .then(respuesta => respuesta.text())
    .then(texto => manejarRespuesta(texto, mensaje, modo))
    .catch(() => {
        mostrarAlerta(mensaje, 'Hubo un error al registrar el usuario, intente de nuevo o sino espere un rato para volver a intentar.');
    });
}

function manejarEnvioFormulario(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const mensaje = document.getElementById('mensajeRegistro');
    const modo = formData.get('modo');

    ocultarMensaje(mensaje);
    setTimeout(() => realizarPeticion(formData, mensaje, modo), 300);
}

function inicializarFormulario() {
    const form = document.getElementById('form');
    form.addEventListener('submit', manejarEnvioFormulario);
}

window.addEventListener('DOMContentLoaded', inicializarFormulario);
