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

function obtenerConsultas() {
    fetch('../Datos/ObtenerSoporte.php')
        .then(response => response.json())
        .then(data => {
            let contenedorConsultas = document.getElementById('consultas');
            data.forEach(consulta => {
                let div = document.createElement('div');
                div.classList.add('consulta');
                div.id = 'consulta-' + consulta.id_consulta;
                
                div.innerHTML = `
                    <p><strong>Nombre:</strong> ${consulta.nombre}</p>
                    <p><strong>Correo:</strong> ${consulta.correo}</p>
                    <p><strong>Asunto:</strong> ${consulta.asunto}</p>
                    <p><strong>Mensaje:</strong> ${consulta.mensaje}</p>
                    <p><strong>Fecha de Envío:</strong> ${consulta.fecha_envio}</p>
                    <p><strong>Estado:</strong> ${consulta.estado}</p>
                    <button class="btnMarcarChequeado" data-id="${consulta.id_consulta}">Marcar como Chequeado</button>
                `;
                contenedorConsultas.appendChild(div);
            });

            asignarEventosBotones();
        })
        .catch(() => {
            mostrarAlerta("Error en algún procedimiento o la base de datos");
        }
    );
}

function asignarEventosBotones() {
    const botones = document.querySelectorAll('.btnMarcarChequeado');
    botones.forEach(boton => {
        boton.addEventListener('click', function () {
            const idConsulta = boton.getAttribute('data-id');
            marcarComoChequeado(idConsulta);
        });
    });
}

function marcarComoChequeado(idConsulta) {
    fetch('../Datos/actualizacionSoporte.php', {
        method: 'POST',
        body: new URLSearchParams({ id_consulta: idConsulta })
    })
    .then(response => response.text())
    .then(data => {
        console.log(data)
        if (data.includes("Éxito")) {
            const divConsulta = document.getElementById('consulta-' + idConsulta);
            divConsulta.classList.add('remover');
            setTimeout(() => {
                divConsulta.remove();
            }, 500);
        } else {
            console.error('Error al marcar la consulta como chequeada: ' + data);
        }
    })
    .catch(()=> mostrarAlerta("Error en algun procedimiento o la base de datos"));
}

window.onload = obtenerConsultas;
