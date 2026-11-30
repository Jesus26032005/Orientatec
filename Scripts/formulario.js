function mostrarConstraseña(icono) {
  let contenedor = icono.parentElement;
  let input = contenedor.querySelector('input');

  input.classList.add('oculto');
  icono.classList.add('oculto');

  setTimeout(function () {
    if (input.type === 'password') {
      input.type = 'text';
      icono.textContent = '🙈';
    } else {
      input.type = 'password';
      icono.textContent = '👁️';
    }
    
    input.classList.remove('oculto');
    icono.classList.remove('oculto');
  }, 300);
}