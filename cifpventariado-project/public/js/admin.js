'use strict';
/* La ventana «Añadir / Editar» es una sola: al abrirla desde un botón «Editar» se rellena con los data-* de esa fila. */
(function () {
  const ventana = document.getElementById('ventana-formulario');
  if (!ventana) return;

  ventana.addEventListener('show.bs.modal', (evento) => {
    const botonPulsado = evento.relatedTarget;
    const formulario = ventana.querySelector('form');
    const estaEditando = Boolean(botonPulsado && botonPulsado.dataset.idRegistro);
    formulario.reset();
    formulario.classList.remove('was-validated');
    document.getElementById('titulo-ventana').textContent = `${estaEditando ? 'Editar' : 'Añadir'} ${ventana.dataset.nombreRegistro}`;
    formulario.elements.id_registro.value = estaEditando ? botonPulsado.dataset.idRegistro : '';
    if (estaEditando) {
      [...formulario.elements].forEach((campo) => {
        if (campo.name && campo.name !== 'id_registro' && botonPulsado.dataset[campo.name] !== undefined) campo.value = botonPulsado.dataset[campo.name];
      });
    }
    // Contraseña (solo usuarios): obligatoria al crear; al editar, vacía = no cambiarla
    const campoPassword = formulario.elements.password;
    if (campoPassword) {
      campoPassword.required = !estaEditando;
      campoPassword.placeholder = estaEditando ? 'Dejar vacía para no cambiarla' : '';
    }
  });
})();
