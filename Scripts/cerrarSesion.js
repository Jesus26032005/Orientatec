function mostrarAlerta(mensaje) {
    const alerta = document.createElement('div');
    alerta.classList.add('alerta');
    alerta.innerHTML = '<p><strong>' + mensaje + '</strong></p>';

    const bloqueo = document.createElement('div');
    bloqueo.classList.add('bloqueo'); 
    bloqueo.style.position = 'fixed';
    bloqueo.style.top = '0';
    bloqueo.style.left = '0';
    bloqueo.style.width = '100vw';
    bloqueo.style.height = '100vh';
    bloqueo.style.backgroundColor = 'rgba(0, 0, 0, 0.58)';
    bloqueo.style.zIndex = '1';
    alerta.style.opacity = 0;
    bloqueo.style.opacity=1;

    document.body.appendChild(bloqueo);
    document.body.appendChild(alerta);
    alerta.style.transition = 'opacity 3s ease';
    bloqueo.style.transition = 'opacity 3s ease'

        setTimeout(() => {
            alerta.style.opacity = 1;
        }, 50);
        setTimeout(() => {
            alerta.style.opacity = 0;
            bloqueo.style.opacity=0;
        }, 2500);
        setTimeout(() => {
            alerta.remove();
            bloqueo.remove();
        }, 4500);

        setTimeout(() => {
            if(mensaje.includes("¡adiós!")) {
                window.location.href = '../Subpaginas/inicioSesion.php';
            }
        }, 4300);
}

function cerrarSesion() {
    fetch('../Datos/cerrarSesion.php?modo=1', {
        method: 'POST',
        credentials: 'include'
    })
    .then(respuestaFetch => respuestaFetch.text())
    .then(formateoRespuesta => {
        mostrarAlerta(formateoRespuesta);
    })
    .catch(() => {
        mostrarAlerta("Error al cerrar sesion, realizando el cerrado de sesión forzado");
        window.location.href = './Subpaginas/inicioSesion.php';
    });
}

document.getElementById('cerrarUsuario').addEventListener('click', cerrarSesion);