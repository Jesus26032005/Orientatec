function animarAlerta(alerta) {
    alerta.style.transition = 'opacity 2s ease';
    alerta.style.opacity = 0;

    setTimeout(() => {
        alerta.style.opacity = 1;
    }, 50);

    setTimeout(() => {
        alerta.style.opacity = 0;
    }, 2000);

    setTimeout(() => {
        alerta.remove();
    }, 3500);
}

function mostrarAlerta(mensaje) {
    const alerta = document.createElement('div');
    alerta.classList.add('alerta');
    alerta.innerHTML = `<p><strong>${mensaje}</strong></p>`;
    document.body.appendChild(alerta);
    animarAlerta(alerta);
}

function enviarFormularioSoporte(formData) {
    fetch('../Datos/soporte.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
    })
    .then(respuesta => respuesta.text())
    .then(texto => mostrarAlerta(texto))
    .catch(() => mostrarAlerta('Error al subir tu mensaje'));
}

function manejarEnvioSoporte(event) {
    event.preventDefault();
    const formData = new FormData(document.querySelector('form'));
    enviarFormularioSoporte(formData);
}

document.getElementById('btnSubmitForm').addEventListener('click', manejarEnvioSoporte);

