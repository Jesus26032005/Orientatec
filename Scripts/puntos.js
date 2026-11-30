const contenedor = document.getElementById("contenedorTarjetas");
contenedor.innerHTML="<p>Realizando la carga de tarjetas...</p>"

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

function mostrarPuntos(puntos) {
  contenedor.innerHTML = "";

  if (puntos.length === 0) {
    contenedor.innerHTML = "<p>No hay resultados de esta categoría.</p>";
    return;
  }

  puntos.forEach((punto, i) => {
    const tarjeta = document.createElement("div");
    tarjeta.classList.add("tarjeta");
    tarjeta.style.animationDelay = `${i * 0.1}s`;
    tarjeta.innerHTML = `
      <h4>${punto.nombre}</h4>
      <p>${punto.descripcion}</p>
      <p>Piso: ${punto.piso}</p>
      <img src="${punto.imagen_url}" alt="${punto.nombre}">
    `;  

    contenedor.appendChild(tarjeta);
  });
}

function obtenerPuntosDeCategoria(categoria) {
  fetch("../Datos/puntos.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "categoria=" + encodeURIComponent(categoria)
  })
  .then(respuesta => respuesta.json())
  .then(mostrarPuntos)
  .catch(() => {
        mostrarAlerta("Error al cargar los puntos, intente de nuevo recargando la pá");
  });
}

function manejarClickFiltro(categoria) {
  setTimeout(() => {
    obtenerPuntosDeCategoria(categoria);
  }, 400);
}

function inicializarFiltros() {
  const botonesFiltro = document.querySelectorAll("button.filtro");
  botonesFiltro.forEach(boton => {
    boton.addEventListener("click", () => manejarClickFiltro(boton.value));
  });

  botonesFiltro[0].click();
}

inicializarFiltros();
