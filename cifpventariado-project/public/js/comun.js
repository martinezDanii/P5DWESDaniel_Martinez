'use strict';
/* Dinamismo de cliente común. Es interfaz, no lógica de negocio: el servidor tiene que validar TODO. */

// Fechas que no pueden ser futuras
const ahora = new Date();
const fechaDeHoy = new Date(ahora.getTime() - ahora.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
document.querySelectorAll('[data-no-futura]').forEach((campoFecha) => {
  campoFecha.max = fechaDeHoy;
  if (!campoFecha.value) campoFecha.value = fechaDeHoy;
});

// Botón para ver la contraseña: data-ver-clave lleva el id del campo
document.querySelectorAll('[data-ver-clave]').forEach((boton) => boton.addEventListener('click', () => {
  const campoPassword = document.getElementById(boton.dataset.verClave);
  campoPassword.type = campoPassword.type === 'password' ? 'text' : 'password';
}));

// Validación en el navegador y confirmación antes de borrar
document.addEventListener('submit', (evento) => {
  const formulario = evento.target;
  if (formulario.classList.contains('needs-validation') && !formulario.checkValidity()) {
    evento.preventDefault();
    formulario.classList.add('was-validated');
    return;
  }
  if (formulario.dataset.confirmar && !confirm(formulario.dataset.confirmar)) evento.preventDefault();
});
