<?php
/*
 * VISTA: acceso. Controlador: AuthController::acceder(). Variable: $mensajeError (si las credenciales fallan).
 * Imagen de ejemplo: docs/pantallas/acceso.png (cada número rojo es el del hueco: TODO N).
 */
?>
<div class="row justify-content-center"><div class="col-md-8 col-lg-6 col-xl-5">
  <div class="card shadow-sm">
    <div class="card-header fs-5"><i class="bi bi-box-arrow-in-right"></i> Acceso al inventario</div>

    <!--TODO 50: conservar en el action del formulario el parámetro destino de la URL (solo si es una ruta interna).-->

    <?php if ($mensajeError !== null): ?>
        <div class="alert alert-danger" role="alert"><?php echo escapar($mensajeError); ?></div>
    <?php endif; ?>


    <form class="card-body p-4 needs-validation" method="post" action="index.php?controlador=auth&amp;accion=acceder" novalidate>

      <?php /* TODO 51: poner el token CSRF de la sesión en el value del campo oculto. */ ?>
      <input type="hidden" name="csrf_token" value="">

      <?php /*
        TODO 52: si hay mensaje de error, mostrarlo (escapado).

            <div class="alert alert-danger" role="alert">TEXTO DEL ERROR</div>
      */ ?>

      <?php /* TODO 53: tras un error, rellenar el value del correo con lo que escribió el usuario (escapado). */ ?>
      <div class="mb-3"><label class="form-label" for="email">Correo electrónico</label>
        <input id="email" name="email" type="email" class="form-control" autocomplete="username" required autofocus></div>
      <div class="mb-3"><label class="form-label" for="password">Contraseña</label>
        <div class="input-group"><input id="password" name="password" type="password" class="form-control" autocomplete="current-password" required>
          <button class="btn btn-outline-secondary" type="button" data-ver-clave="password" aria-label="Mostrar contraseña"><i class="bi bi-eye"></i></button></div></div>
      <button class="btn btn-primary w-100">Entrar</button>
    </form>
  </div>
</div></div>
