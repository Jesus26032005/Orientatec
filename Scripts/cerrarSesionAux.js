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
    bloqueo.style.backgroundColor = 'rgba(0, 0, 0, 0.58)'; // Fondo semitransparente
    bloqueo.style.zIndex = '1';
    alerta.style.opacity = 0;
    bloqueo.style.opacity=1;

    document.body.appendChild(bloqueo);
    document.body.appendChild(alerta);
    alerta.style.transition = 'opacity 4s ease';
    bloqueo.style.transition = 'opacity 4s ease'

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
        }, 4000);

        setTimeout(() => {
            if(mensaje.includes("Debes")) {
                window.location.href = '../Subpaginas/inicioSesion.php';
            }
        }, 4000);
}

function cargarContenidoConAlerta() {
    fetch('../Datos/cerrarSesion.php?modo=2')
        .then(respuestaFetch => respuestaFetch.text())
        .then(resultado => {
            if(resultado.includes("Se ha cerrado la sesión") || resultado.includes("Error al cerrar la sesión")) {
                mostrarAlerta(resultado)
            }
        })
        .catch(() => {
            mostrarAlerta("Error al  cerrar sesión, procediendo al cerrazo forzado");
            window.location.href = '../Subpaginas/inicioSesion.php';
        });
}
window.addEventListener("pageshow", cargarContenidoConAlerta);