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
        }, 3500);

        setTimeout(() => {
            if(mensaje.includes("Debes")) {
                window.location.href = './Subpaginas/inicioSesion.php';
            }
        }, 3500);
}

function cargarContenidoConAlerta() {
    fetch('../Datos/verifiacionUsrRegular.php')
        .then(respuestaFetch => respuestaFetch.text())
        .then(resultado => {
            if(resultado.includes("usuario") || resultado.includes("invitado")){
                if(resultado.includes("normal")) {
                    const itemsNavegacion = document.querySelectorAll('.nav_item');
                    for (let i = 0; i < itemsNavegacion.length; i++) {
                        const item = itemsNavegacion[i];
                        const link = item.querySelector('a');
                        if (link.textContent == "Acceder") {
                            item.remove();
                        }
                        if (link.textContent == "Registrarse") {
                            link.textContent = "Cerrar sesión";
                            link.href = "#";
                            link.id="cerrarUsuario"
                        }
                    }; 
                } else if (resultado.includes("admin")) {
                    const itemsNavegacion = document.querySelectorAll('.nav_item');
                    for (let i = 0; i < itemsNavegacion.length; i++) {
                        const item = itemsNavegacion[i];
                        const link = item.querySelector('a');
                        if (link.textContent == "Acceder") {
                            link.textContent = "Administración";
                            link.href = "administracion.php";
                        }
                        if (link.textContent == "Registrarse") {
                            link.textContent = "Cerrar sesión";
                            link.href = "#";
                            link.id="cerrarUsuario"
                        }
                    };
                } else if(resultado.includes("invitado")) {
                    const navLinks = document.querySelector('.nav_links');
                    if (!document.getElementById("cerrarUsuario")) {
                        const nuevoItem = document.createElement('li');
                        nuevoItem.classList.add('nav_item');

                        const nuevoLink = document.createElement('a');
                        nuevoLink.textContent = "Cerrar sesión";
                        nuevoLink.href = "#";
                        nuevoLink.id = "cerrarUsuario";
                        nuevoLink.classList.add("nav_link");

                        nuevoItem.appendChild(nuevoLink);
                        navLinks.appendChild(nuevoItem);
                    }
                }
                const script = document.createElement('script');
                script.src = "../Scripts/cerrarSesion.js";
                script.defer = true;
                document.body.appendChild(script);
            } else {
                mostrarAlerta(resultado);
            }
        })
        .catch(() => {
            mostrarAlerta("Error al cargar el contenido");
        });
}
window.addEventListener("pageshow", cargarContenidoConAlerta);