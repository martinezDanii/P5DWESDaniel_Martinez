<?php
/*
 * VISTA: ficha de un elemento. Controlador: ElementosController::ver()
 * Variables: $elemento, $historialUbicaciones, $historialEstados, $ubicaciones.
 * Imagen de ejemplo: docs/pantallas/ficha.png (cada número rojo es el del hueco: TODO N).
 */
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="index.php?controlador=elementos&amp;accion=listar">Inventario</a></li>
  <li class="breadcrumb-item active"><?php /* TODO 67: «Nº » y el id del elemento */ ?><?php echo 'Nº ' . (int) $elemento['id_elemento']; ?></li>
</ol></nav>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div><h1 class="h3 mb-1"><?php /* TODO 68: descripción */ ?><?php echo escapar($elemento['descripcion_elemento']); ?></h1>
    <div class="text-muted"><?php /* TODO 69: «Nº » y el id · <span class="badge estado-alta">Alta</span> */ ?><?php echo 'Nº ' . (int) $elemento['id_elemento']; ?> · <span class="badge estado-<?php echo escapar($elemento['estado']); ?>"><?php echo escapar(ElementoModel::NOMBRES_ESTADOS[$elemento['estado']]); ?></span></div></div>

  <?php /* TODO 70: mostrar las acciones siguientes solo con permiso de edición, y añadir el id al enlace «Editar». */ ?>
  <?php if ($autenticacion->tienePermiso('edicion')) { ?>
  <div class="d-flex gap-2 flex-wrap">
    <a class="btn btn-outline-primary btn-sm" href="<?php echo escapar(url('elementos', 'editar', ['id_elemento' => (int) $elemento['id_elemento']])); ?>"><i class="bi bi-pencil"></i> Editar</a>
    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ventana-ubicacion"><i class="bi bi-geo-alt"></i> Cambiar ubicación</button>
    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ventana-estado"><i class="bi bi-flag"></i> Cambiar estado</button>
  </div>
  <?php } ?>
</div>

<div class="card"><div class="card-header">Datos del elemento</div><div class="card-body"><dl class="row mb-0">

  <?php /*
    TODO 71: escribir cada valor (escapado) en su dd; si está vacío:  <span class="text-muted">—</span>
    Las notas de acceso (dt y dd) solo se escriben con permiso de edición.
  */ ?>

  <dt class="col-sm-4">Categoría</dt>
  <dd class="col-sm-8"><?php echo escapar($elemento['categoria']); ?></dd>

  <dt class="col-sm-4">Ubicación</dt>
  <dd class="col-sm-8"><?php echo escapar($elemento['ubicacion']); ?></dd>

  <dt class="col-sm-4">Marca / modelo</dt>
  <dd class="col-sm-8">
    <?php
    $marcaModelo = trim(($elemento['marca'] ?? '') . ' ' . ($elemento['modelo'] ?? ''));
    if ($marcaModelo !== '') {
        echo escapar($marcaModelo);
    } else {
        echo '<span class="text-muted">—</span>';
    }
    ?>
  </dd>

  <dt class="col-sm-4">Número de serie</dt>
  <dd class="col-sm-8">
    <?php
    if (($elemento['numero_serie'] ?? '') !== '') {
        echo escapar($elemento['numero_serie']);
    } else {
        echo '<span class="text-muted">—</span>';
    }
    ?>
  </dd>

  <dt class="col-sm-4">Características</dt>
  <dd class="col-sm-8">
    <?php
    if (($elemento['caracteristicas'] ?? '') !== '') {
        echo escapar($elemento['caracteristicas']);
    } else {
        echo '<span class="text-muted">—</span>';
    }
    ?>
  </dd>

  <?php if ($autenticacion->tienePermiso('edicion')) { ?>
  <dt class="col-sm-4">Notas de acceso <i class="bi bi-lock-fill text-warning" title="Dato sensible"></i></dt>
  <dd class="col-sm-8">
    <?php
    if (($elemento['notas_acceso'] ?? '') !== '') {
        echo escapar($elemento['notas_acceso']);
    } else {
        echo '<span class="text-muted">—</span>';
    }
    ?>
  </dd>
  <?php } ?>

  <dt class="col-sm-4">Fecha de alta</dt>
  <dd class="col-sm-8">
    <?php
    if (($elemento['fecha_alta'] ?? '') !== '') {
        echo escapar(date('d/m/Y', strtotime($elemento['fecha_alta'])));
    } else {
        echo '<span class="text-muted">—</span>';
    }
    ?>
  </dd>
</dl></div></div>

<ul class="nav nav-tabs mt-4" role="tablist">
  <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pestana-ubicaciones">Ubicaciones <span class="badge bg-secondary"><?php /* TODO 72: número de cambios */ ?></span></button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#pestana-estados">Estados <span class="badge bg-secondary"><?php /* TODO 73: número de cambios */ ?></span></button></li>
</ul>
<div class="tab-content card border-top-0 rounded-top-0">
  <div class="tab-pane fade show active p-3" id="pestana-ubicaciones">
    <div class="table-responsive"><table class="table table-sm mb-0">
      <thead><tr><th>Fecha</th><th>Origen</th><th>Destino</th><th>Usuario</th><th>Motivo</th></tr></thead>
      <tbody><?php /* TODO 74: una fila (<tr> con cinco <td>) por cambio de ubicación. */ ?></tbody>
    </table></div>
  </div>
  <div class="tab-pane fade p-3" id="pestana-estados">
    <div class="table-responsive"><table class="table table-sm mb-0">
      <thead><tr><th>Fecha</th><th>Anterior</th><th>Nuevo</th><th>Usuario</th><th>Motivo</th></tr></thead>
      <tbody><?php /* TODO 75: una fila por cambio de estado. */ ?></tbody>
    </table></div>
  </div>
</div>

<!-- Ventanas de las acciones -->
<div class="modal fade" id="ventana-ubicacion" tabindex="-1"><div class="modal-dialog"><form class="modal-content needs-validation" method="post" action="index.php?controlador=elementos&amp;accion=cambiarUbicacion" novalidate>
  <div class="modal-header"><h2 class="modal-title h5">Cambiar ubicación</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
  <div class="modal-body">
    <?php /* TODO 76: rellenar el value del token CSRF y del id del elemento. */ ?>
    <input type="hidden" name="csrf_token" value="<?php echo escapar($autenticacion->tokenCsrf()); ?>">
    <input type="hidden" name="id_elemento" value="<?php echo (int) $elemento['id_elemento']; ?>">

    <div class="mb-2"><label class="form-label" for="nueva-ubicacion">Nueva ubicación</label><select id="nueva-ubicacion" name="id_ubicacion" class="form-select" required>
      <option value="">Elige una ubicación…</option>
      <?php /* TODO 77: una opción por ubicación, salvo la actual del elemento. */ ?>
      <?php foreach ($ubicaciones as $ubicacion) { ?>

        <?php if ((int) $ubicacion['id_ubicacion'] !== (int) $elemento['id_ubicacion']) { ?>
          <option value="<?php echo (int) $ubicacion['id_ubicacion']; ?>"><?php echo escapar($ubicacion['descripcion_ubicacion']); ?></option>
        <?php } ?>

      <?php } ?>
    </select></div>
    <div class="mb-2"><label class="form-label" for="motivo-ubicacion">Motivo</label><input id="motivo-ubicacion" name="motivo" class="form-control" maxlength="255"></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primary">Guardar cambio</button></div>
</form></div></div>

<div class="modal fade" id="ventana-estado" tabindex="-1"><div class="modal-dialog"><form class="modal-content needs-validation" method="post" action="index.php?controlador=elementos&amp;accion=cambiarEstado" novalidate>
  <div class="modal-header"><h2 class="modal-title h5">Cambiar estado</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
  <div class="modal-body">
    <?php /* TODO 78: rellenar el value del token CSRF y del id del elemento. */ ?>
    <input type="hidden" name="csrf_token" value="<?php echo escapar($autenticacion->tokenCsrf()); ?>">
    <input type="hidden" name="id_elemento" value="<?php echo (int) $elemento['id_elemento']; ?>">

    <div class="mb-2"><label class="form-label" for="nuevo-estado">Nuevo estado</label><select id="nuevo-estado" name="estado" class="form-select" required>
      <option value="">Elige un estado…</option>
      <?php /* TODO 79: una opción por estado, salvo el actual. */ ?>
      <?php foreach (ElementoModel::NOMBRES_ESTADOS as $codigoEstado => $nombreEstado) { ?>

        <?php if ($codigoEstado !== $elemento['estado']) { ?>
          <option value="<?php echo escapar($codigoEstado); ?>"><?php echo escapar($nombreEstado); ?></option>
        <?php } ?>

      <?php } ?>
    </select></div>
    <div class="mb-2"><label class="form-label" for="motivo-estado">Motivo</label><input id="motivo-estado" name="motivo" class="form-control" maxlength="255" required></div>
    <div class="form-text">Solo los elementos en estado «Alta» cuentan como disponibles.</div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primary">Guardar cambio</button></div>
</form></div></div>