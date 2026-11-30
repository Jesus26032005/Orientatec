let mapa, lineaCamino = null;
let sesionActiva = false;
let todosLosMarcadores = [];
let categoriasVisibles = ["lab"];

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

function obtenerFavoritos() {
  fetch("../Datos/solicitarFrecuencia.php")
    .then(res => res.json())
    .then(favoritos => {
      const favoritosSection = document.getElementById("favoritos");
      if (favoritos.mensaje) {
        favoritosSection.innerHTML = "<h3>Actualmente no tienes registro favoritos</h3>";
      } else {
        favoritosSection.innerHTML = "<h3>Registros favoritos</h3>";
        const listaFavoritos = document.createElement('ul');
        favoritos.forEach(favorito => {
          const li = document.createElement("li");
          const link = document.createElement("a");
          link.href = "#";
          link.textContent = favorito.nombre;
          link.addEventListener("click", () => {
            const marcador = todosLosMarcadores.find(m => m.id == favorito.id_punto);
            if (marcador) {
              if (!mapa.hasLayer(marcador)) {
                marcador.addTo(mapa);
              }
              centrarMarcador(marcador);
            }
            solicitarRuta(favorito.id_punto);
          });
          li.appendChild(link);
          listaFavoritos.appendChild(li);
        });
        favoritosSection.appendChild(listaFavoritos);
      }
    })
    .catch(() => mostrarAlerta("Error al obtener los favoritos"));
}

function filtrarCategorias() {
  categoriasVisibles = Array.from(document.querySelectorAll('.filtros input:checked')).map(categoria => categoria.value);

  todosLosMarcadores.forEach(marcador => {
    const marcadorMostrar = categoriasVisibles.includes(marcador.categoria);

    if (marcadorMostrar && !mapa.hasLayer(marcador)) {
      marcador.addTo(mapa);
      marcador._icon.style.opacity = 0;
      marcador._icon.style.transition = 'opacity 0.15s ease-in-out';
      setTimeout(() => {
        marcador._icon.style.opacity = 1;
      }, 50);
    }

    if (!marcadorMostrar && mapa.hasLayer(marcador)) {
      marcador._icon.style.opacity = 1;
      marcador._icon.style.transition = 'opacity 0.15s ease-in-out';
      marcador._icon.style.opacity = 0;
      setTimeout(() => {
        marcador.removeFrom(mapa);
      }, 150);
    }
  });
}

function buscarPunto() {
  if (lineaCamino) {
    mapa.removeLayer(lineaCamino);
    lineaCamino = null;
  }

  const inputBusqueda = document.getElementById("busquedaPunto");
  const listaSugerencias = document.getElementById("sugerencias");
  const texto = inputBusqueda.value.toUpperCase().trim();
  listaSugerencias.innerHTML = "";

  if (texto == "") {
    listaSugerencias.style.display = "none";

    todosLosMarcadores.forEach(marcador => {
      const visible = categoriasVisibles.includes(marcador.categoria);
      if (visible && !mapa.hasLayer(marcador)) {
        marcador.addTo(mapa);
      }
      if (!visible && mapa.hasLayer(marcador)) {
        marcador.removeFrom(mapa);
      }
    });
    return;
  }

  const coincidencias = todosLosMarcadores.filter(marcador =>
    marcador.titulo.toUpperCase().includes(texto) && categoriasVisibles.includes(marcador.categoria)
  );

  coincidencias.slice(0, 10).forEach(marcador => {
    const li = document.createElement("li");
    li.textContent = marcador.titulo;
    li.addEventListener("click", () => {
      inputBusqueda.value = marcador.titulo;
      listaSugerencias.innerHTML = "";
      centrarMarcador(marcador);
    });
    listaSugerencias.appendChild(li);
  });

  listaSugerencias.style.display = coincidencias.length ? "flex" : "none";
  todosLosMarcadores.forEach(marcador => {
    if (coincidencias.includes(marcador)) {
      if (!mapa.hasLayer(marcador)) marcador.addTo(mapa);
    } else {
      if (mapa.hasLayer(marcador)) mapa.removeLayer(marcador);
    }
  });
}

function centrarMarcador(marcador) {
  const latLng = marcador.getLatLng();
  mapa.flyTo(latLng, 2, {
    animate: true,
    duration: 1.5,
    easeLinearity: 0.25
  });
  marcador.openPopup();
}

function animarRuta(puntos) {
  let linea = L.polyline([], {
    color: '#007ACC',
    weight: 4,
    opacity: 0.9
  }).addTo(mapa);

  let i = 0;
  let intervalo = setInterval(() => {
    if (i < puntos.length) {
      linea.addLatLng(puntos[i]);
      i++;
    } else {
      clearInterval(intervalo);
    }
  }, 80);

  lineaCamino = linea;
}

function actualizarFrecuencia(id) {
  fetch("../Datos/actualizarFrecuencia.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `id=${id}`
  })
    .then(respuesta => respuesta.text())
    .then(respuesaServidor => {
      if (!respuesaServidor.includes("frcActualizada")) {
        mostrarAlerta("Error al actualizar frecuencia");
      }
    })
    .catch(() => mostrarAlerta("Error al enviar la calificación"));
}

function solicitarRuta(id) {
  if (lineaCamino) {
    mapa.removeLayer(lineaCamino);
    lineaCamino = null;
  }

  fetch("../Datos/camino.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `id=${id}`
  })
    .then(res => res.json())
    .then(data => {
      if (data.ruta && Array.isArray(data.ruta)) {
        let puntosConvertidos = data.ruta.map(p => [p.y, p.x]);
        animarRuta(puntosConvertidos);
        if (data.instrucciones && Array.isArray(data.instrucciones)) {
          const instruccionesDiv = document.getElementById('instrucciones');
          const ol = document.createElement('ol');
          data.instrucciones.forEach(instr => {
            const li = document.createElement('li');
            li.textContent = instr;
            ol.appendChild(li);
          });
          instruccionesDiv.appendChild(ol);
          instruccionesDiv.style.opacity = 0;
          instruccionesDiv.style.transition = 'opacity 0.7s';
          setTimeout(() => {
            instruccionesDiv.style.opacity = 1;
          }, 500);
        }
      } else {
        mostrarAlerta("No se ha encontrado una ruta para este punto");
      }
    });
}

function enviarCalificacion(id, valor, boton) {
  const calificacion = parseInt(valor);
  if (calificacion >= 1 && calificacion <= 5) {
    const data = new URLSearchParams();
    data.append('id', id);
    data.append('calificacion', calificacion);

    fetch("../Datos/registrarCalificacion.php", {
      method: "POST",
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: data.toString(),
      credentials: 'include'
    })
      .then(res => res.text())
      .then(data => {
        if (data.includes("registrada")) {
          mostrarAlerta("Calificación registrada con éxito");
          boton.disabled = true;
          boton.innerText = "Enviado";
        } else {
          mostrarAlerta("No se pudo registrar la calificación");
        }
      })
      .catch(() => mostrarAlerta("Error al enviar la calificación"));
  } else {
    mostrarAlerta("Introduce un número entre 1 y 5");
  }
}

function manejarEventosPopup(id) {
  const botonDireccion = document.getElementById('btnDirecciones' + id);
  const califInput = document.getElementById('calif' + id);
  const btnEnviarCalif = document.getElementById('btnEnviarCalif' + id);

  if (btnEnviarCalif && califInput) {
    btnEnviarCalif.addEventListener('click', () => {
      enviarCalificacion(id, califInput.value, btnEnviarCalif);
    });
  }

  if (botonDireccion) {
    botonDireccion.addEventListener('click', () => {
      solicitarRuta(id);
      actualizarFrecuencia(id);
      obtenerFavoritos();
    });
  }
}

function ocultarInfoMarcador() {
  const panel = document.getElementById('infoMarcador');
  panel.classList.remove('visible');
  panel.classList.add('oculto');
}

function mostrarInfoMarcador(html) {
  const panel = document.getElementById('infoMarcador');
  panel.innerHTML = html;
  panel.classList.remove('oculto');
  panel.classList.add('visible');
}

function obtenerColorCategoria(categoria) {
  const colores = {
    'lab': '#09b570',
    'acdm y adm': '#2980b9',
    'dep y alim': '#b50909',
    'infr y serv': '#c29e0d'
  };
  return colores[categoria] || '#404040';
}

function construirPopupHTML(id, titulo, descripcion, calificacion, imgurl) {
  if (calificacion == null) {
    calificacion = 0;
  }

  let html = `<div class="popupCard">
    <p><span class="popupLabel">Nombre: </span>${titulo}</p>
    <p><span class="popupLabel">Descripción: </span>${descripcion}</p>
    <p><span class="popupLabel">Calificación: </span>${calificacion}</p>`;


  if (imgurl) {
    html += `<img src="${imgurl}" alt="Imagen de ${titulo}" style="width: 100%; height: auto; margin-top: 10px;">`;
  }

  if (sesionActiva) {
    html += `  
      <div id="valores">
        <label for="calif${id}">Nueva calificación:</label>
        <input type="number" id="calif${id}" min="1" max="5" step="1">
      </div>
      <div id="botones">
        <button id="btnEnviarCalif${id}" class="popupBoton">Enviar calificación</button>
        <button id="btnDirecciones${id}" class="popupBoton">Cómo llegar</button>
      </div>`;
  } else {
    html += `<p class="alertaNoInicio">Inicia sesión para calificar o usar “Cómo llegar”.</p>`;
  }

  html += `</div>`;
  return html;
}

function anadirMarcador(id, titulo, descripcion, latitud, longitud, categoria, calificacion, imgurl) {
  const popupHTML = construirPopupHTML(id, titulo, descripcion, calificacion, imgurl);  // Pasar la URL de la imagen

  const icono = L.divIcon({
    className: 'marcadorPersonalizado',
    html: `<div class="circuloMarcador" style="background-color:${obtenerColorCategoria(categoria)}"></div>`,
    iconSize: [20, 20],
    iconAnchor: [10, 10]
  });

  const marcador = L.marker([latitud, longitud], { icon: icono });

  marcador.id = id;
  marcador.categoria = categoria;
  marcador.titulo = titulo.toUpperCase();
  marcador.descripcion = descripcion;
  todosLosMarcadores.push(marcador);

  if (categoriasVisibles.includes(categoria)) {
    marcador.addTo(mapa);
  }

  marcador.on('click', () => {
    mostrarInfoMarcador(popupHTML);
    manejarEventosPopup(id);
  });
}

function cargarPuntos() {
  let categorias = ["acdm y adm", "lab", "infr y serv", "dep y alim"];
  categorias.forEach(categoria => {
    fetch("../Datos/puntos.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "categoria=" + encodeURIComponent(categoria)
    })
      .then(response => response.json())
      .then(data => {
        data.forEach(point => {
          if (point.coordenada_x && point.coordenada_y) {
            anadirMarcador(point.id_punto, point.nombre, point.descripcion, point.coordenada_y, point.coordenada_x, point.categoria, point.calificacion, point.imgurl);
          }
        });
      })
      .catch(() => mostrarAlerta("Error al obtener puntos"))
  });
}

function inicializarMapa() {
  mapa = L.map('mapaDiv', {
    crs: L.CRS.Simple,
    minZoom: 0,
    maxZoom: 3,
    maxBounds: L.latLngBounds([0, 0], [1000, 1000]),
    maxBoundsViscosity: 1.0,
    doubleClickZoom: true,
  }).setView([500, 500], 1);


  const limites = [[0, 0], [1000, 1000]];
  const imageUrl = '../Imagenes/mapaENMH.jpeg';
  L.imageOverlay(imageUrl, limites).addTo(mapa);
  mapa.fitBounds(limites);

  mapa.on("popupopen", (evento) => {
    mapa.panTo(evento.popup._latlng);
    if (lineaCamino) {
      mapa.removeLayer(lineaCamino);
      lineaCamino = null;
    }
  });
}

async function checarSesionUsuario() {
  try {
    const respuesta = await fetch("../Datos/verificarSesionMapa.php");
    const data = await respuesta.text();
    sesionActiva = data.includes("aceptado");
  } catch {
    mostrarAlerta("Error al verificar usuario");
  }
}

document.addEventListener('DOMContentLoaded', async () => {
  await checarSesionUsuario();
  inicializarMapa();
  cargarPuntos();
  obtenerFavoritos();

  const inputBusqueda = document.getElementById("busquedaPunto");
  const listaSugerencias = document.getElementById("sugerencias");

  inputBusqueda.addEventListener("input", buscarPunto);
  document.addEventListener("click", (evento) => {
    if (!inputBusqueda.contains(evento.target) && !listaSugerencias.contains(evento.target)) {
      listaSugerencias.style.display = "none";
    }
  });

  document.addEventListener('click', (evento) => {
    const panel = document.getElementById('infoMarcador');
    const mapa = document.getElementById('mapaDiv');
    const marcador = evento.target;
    if (!panel.contains(evento.target) && mapa.contains(evento.target) && !marcador.classList.contains('circuloMarcador')) {
      ocultarInfoMarcador();
    }
  });

  ;
});

