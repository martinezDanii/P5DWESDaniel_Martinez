<?php
/*
 * VISTA: alta y edición de un elemento (la misma). Controlador: ElementosController::crear() / editar()
 * Variables: $elemento (null en el alta), $categorias, $ubicaciones, $errores.
 * En edición, y al volver tras un error, cada campo se rellena con su valor (escapado).
 * Imagen de ejemplo: docs/pantallas/formulario.png (cada número rojo es el del hueco: TODO N).
 */
$editando = !empty($elemento['id_elemento']);
?>

<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.php?controlador=elementos&amp;accion=listar">Inventario</a></li>
  <li class="breadcrumb-item active"><?php /* TODO 80: «Nuevo elemento» o «Editar Nº ID» */ ?><?php
  if ($editando) {
      echo 'Editar Nº ' . (int) $elemento['id_elemento'];
  } else {
      echo 'Nuevo elemento';
  }
  ?></li></ol></nav>

<h1 class="h3 mb-3"><?php /* TODO 81: «Nuevo elemento» o «Editar elemento» */ ?><?php
if ($editando) {
    echo 'Editar elemento';
} else {
    echo 'Nuevo elemento';
}
?></h1>

<?php /* TODO 82: si hay errores, listarlos:  <div class="alert alert-danger"><ul class="mb-0"><li>ERROR</li></ul></div> */ ?>
<?php if (!empty($errores)) { ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errores as $error) { ?>
        <li><?php echo escapar($error); ?></li>
      <?php } ?>
    </ul>
  </div>
<?php } ?>

<form method="post" action="index.php?controlador=elementos&amp;accion=guardar" class="card card-body needs-validation" novalidate>

  <?php /* TODO 83: rellenar el token CSRF y, solo en edición, el id_elemento. */ ?>
  <input type="hidden" name="csrf_token" value="<?php echo escapar($autenticacion->tokenCsrf()); ?>">
  <input type="hidden" name="id_elemento" value="<?php if ($editando) { echo (int) $elemento['id_elemento']; } ?>">

  <div class="row g-3">

    <div class="col-md-6"><label class="form-label" for="categoria">Categoría</label><select id="categoria" name="id_categoria" class="form-select" required>
      <option value="">Elige una categoría…</option>
      <?php /* TODO 84: una opción por categoría. */ ?>
      <?php $categoriaElegida = (int) ($elemento['id_categoria'] ?? 0); ?>
      <?php foreach ($categorias as $categoria) { ?>
        <option value="<?php echo (int) $categoria['id_categoria']; ?>"<?php if ($categoriaElegida === (int) $categoria['id_categoria']) { echo ' selected'; } ?>><?php echo escapar($categoria['nombre_categoria']); ?></option>
      <?php } ?>
    </select></div>

    <div class="col-md-6"><label class="form-label" for="fecha-alta">Fecha de alta</label>
      <input id="fecha-alta" name="fecha_alta" type="date" class="form-control" value="<?php echo escapar($elemento['fecha_alta'] ?? ''); ?>" required data-no-futura><div class="form-text">Se puede indicar una anterior.</div></div>

    <?php /* TODO 85: los dos campos siguientes solo se escriben en el ALTA; después se cambian desde la ficha. */ ?>
    <?php if (!$editando) { ?>

    <div class="col-md-6"><label class="form-label" for="ubicacion">Ubicación</label><select id="ubicacion" name="id_ubicacion" class="form-select" required>
      <option value="">Elige una ubicación…</option>
      <?php /* TODO 86: una opción por ubicación. */ ?>
      <?php $ubicacionElegida = (int) ($elemento['id_ubicacion'] ?? 0); ?>
      <?php foreach ($ubicaciones as $ubicacion) { ?>
        <option value="<?php echo (int) $ubicacion['id_ubicacion']; ?>"<?php if ($ubicacionElegida === (int) $ubicacion['id_ubicacion']) { echo ' selected'; } ?>><?php echo escapar($ubicacion['descripcion_ubicacion']); ?></option>
      <?php } ?>
    </select></div>

    <div class="col-md-6"><label class="form-label" for="estado">Estado inicial</label><select id="estado" name="estado" class="form-select" required>
      <?php /* TODO 87: una opción por estado; por defecto «alta». */ ?>
      <?php
      $estadoElegido = $elemento['estado'] ?? '';
      if ($estadoElegido === '') {
          $estadoElegido = 'alta';
      }
      ?>
      <?php foreach (ElementoModel::NOMBRES_ESTADOS as $codigoEstado => $nombreEstado) { ?>
        <option value="<?php echo escapar($codigoEstado); ?>"<?php if ($estadoElegido === $codigoEstado) { echo ' selected'; } ?>><?php echo escapar($nombreEstado); ?></option>
      <?php } ?>
    </select></div>

    <?php } ?>

    <?php /* TODO 88: rellenar el value de la fecha de alta (más arriba), el de descripción, marca, modelo y número de serie, y el contenido de los dos textarea (escapado). */ ?>
    <div class="col-12"><label class="form-label" for="descripcion">Descripción</label><input id="descripcion" name="descripcion_elemento" class="form-control" value="<?php echo escapar($elemento['descripcion_elemento'] ?? ''); ?>" required maxlength="255"></div>
    <div class="col-md-4"><label class="form-label" for="marca">Marca</label><input id="marca" name="marca" class="form-control" value="<?php echo escapar($elemento['marca'] ?? ''); ?>" maxlength="100"></div>
    <div class="col-md-4"><label class="form-label" for="modelo">Modelo</label><input id="modelo" name="modelo" class="form-control" value="<?php echo escapar($elemento['modelo'] ?? ''); ?>" maxlength="100"></div>
    <div class="col-md-4"><label class="form-label" for="numero-serie">Número de serie</label><input id="numero-serie" name="numero_serie" class="form-control" value="<?php echo escapar($elemento['numero_serie'] ?? ''); ?>" maxlength="100"></div>

    <div class="col-12"><label class="form-label" for="caracteristicas">Características específicas</label>
      <textarea id="caracteristicas" name="caracteristicas" class="form-control" rows="3"><?php echo escapar($elemento['caracteristicas'] ?? ''); ?></textarea></div>

    <div class="col-12"><label class="form-label" for="notas-acceso">Notas de acceso <i class="bi bi-lock-fill text-warning"></i></label>
      <textarea id="notas-acceso" name="notas_acceso" class="form-control" rows="2" placeholder="Solo si procede (equipos informáticos o audiovisuales)"><?php echo escapar($elemento['notas_acceso'] ?? ''); ?></textarea>
      <div class="form-text">Dato sensible: visible solo para edición y administración. Evita guardar contraseñas reales.</div></div>

    <div class="col-12 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> Guardar</button>
      <a class="btn btn-outline-secondary" href="index.php?controlador=elementos&amp;accion=listar">Cancelar</a></div>

  </div>
</form>