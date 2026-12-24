<?php
/*
 * VISTA: listado con filtros y paginación. Controlador: ElementosController::listar()
 * Variables: $elementos, $total, $filtros, $paginaActual, $totalPaginas, $categorias, $ubicaciones.
 * Imagen de ejemplo: docs/pantallas/listado.png (cada número rojo es el del hueco: TODO N).
 */
?>
<h1 class="h3 mb-3">Inventario</h1>

<form method="get" action="index.php" class="card card-body mb-3">
  <input type="hidden" name="controlador" value="elementos">
  <input type="hidden" name="accion" value="listar">
  <div class="row g-2">
    <div class="col-md-6 col-lg-3"><label class="form-label small mb-0" for="filtro-texto">Buscar</label>
      <?php /* TODO 60: rellenar el value con el texto buscado (escapado). */ ?>
      <input id="filtro-texto" name="texto" class="form-control" placeholder="Descripción, marca, nº de serie…"></div>
    <div class="col-md-6 col-lg-2"><label class="form-label small mb-0" for="filtro-categoria">Categoría</label>
      <select id="filtro-categoria" name="categoria" class="form-select">
        <option value="">Todas</option>
        <?php /* TODO 61: una opción por categoría; marcar con selected la filtrada:  <option value="ID" selected>NOMBRE</option> */ ?>
      </select></div>
    <div class="col-md-6 col-lg-3"><label class="form-label small mb-0" for="filtro-ubicacion">Ubicación</label>
      <select id="filtro-ubicacion" name="ubicacion" class="form-select">
        <option value="">Todas</option>
        <?php /* TODO 62: una opción por ubicación; marcar la filtrada. */ ?>
      </select></div>
    <div class="col-md-6 col-lg-2"><label class="form-label small mb-0" for="filtro-estado">Estado</label>
      <select id="filtro-estado" name="estado" class="form-select">
        <option value="">Todos</option>
        <?php /* TODO 63: una opción por cada estado de ElementoModel::ESTADOS, con su nombre legible; marcar el filtrado. */ ?>
      </select></div>
    <div class="col-lg-2 d-flex align-items-end gap-2"><button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel"></i> Filtrar</button>
      <a class="btn btn-outline-primary" href="index.php?controlador=elementos&amp;accion=listar" title="Limpiar filtros"><i class="bi bi-x-lg"></i></a></div>
  </div>
</form>

<div class="mb-2 text-muted"><?php /* TODO 64: «N elementos» */ ?></div>
<div class="table-responsive card">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nº</th><th>Descripción</th><th>Categoría</th><th>Ubicación</th><th>Estado</th><th></th></tr></thead>
    <tbody>
      
      <?php /*
        TODO 65: una fila por elemento. El botón de editar solo se escribe con permiso de edición.
        Si no hay resultados:  <tr><td colspan="6" class="text-center text-muted py-4">Ningún elemento coincide con los filtros.</td></tr>

            <tr>
              <td class="text-nowrap"><a href="index.php?controlador=elementos&amp;accion=ver&amp;id_elemento=ID" class="fw-bold">ID</a></td>
              <td>DESCRIPCIÓN<div class="small text-muted">MARCA MODELO</div></td>
              <td class="small">CATEGORÍA</td>
              <td class="small">UBICACIÓN</td>
              <td><span class="badge estado-alta">Alta</span></td>
              <td class="text-nowrap text-end"><a class="btn btn-sm btn-outline-primary" href="index.php?controlador=elementos&amp;accion=ver&amp;id_elemento=ID" title="Ver"><i class="bi bi-eye"></i></a>
                <a class="btn btn-sm btn-outline-primary" href="index.php?controlador=elementos&amp;accion=editar&amp;id_elemento=ID" title="Editar"><i class="bi bi-pencil"></i></a></td>
            </tr>
      */ ?>

      <?php if (empty($elementos)) { ?>
        <tr><td colspan="6" class="text-center text-muted py-4">Ningún elemento coincide con los filtros.</td></tr>
      <?php } else { ?>
        <?php foreach ($elementos as $elemento) { ?>
          <tr>
            <td class="text-nowrap">
              <a href="<?php echo escapar(url('elementos', 'ver', ['id_elemento' => (int) $elemento['id_elemento']])); ?>" class="fw-bold"><?php echo (int) $elemento['id_elemento']; ?></a>
            </td>
            <td>
              <?php echo escapar($elemento['descripcion_elemento']); ?>
              <div class="small text-muted"><?php echo escapar(trim(($elemento['marca'] ?? '') . ' ' . ($elemento['modelo'] ?? ''))); ?></div>
            </td>
            <td class="small"><?php echo escapar($elemento['categoria']); ?></td>
            <td class="small"><?php echo escapar($elemento['ubicacion']); ?></td>
            <td>
              <span class="badge estado-<?php echo escapar($elemento['estado']); ?>"><?php echo escapar(ElementoModel::NOMBRES_ESTADOS[$elemento['estado']]); ?></span>
            </td>
            <td class="text-nowrap text-end">
              <a class="btn btn-sm btn-outline-primary" href="<?php echo escapar(url('elementos', 'ver', ['id_elemento' => (int) $elemento['id_elemento']])); ?>" title="Ver"><i class="bi bi-eye"></i></a>
              <?php if ($autenticacion->tienePermiso('edicion')) { ?>
                <a class="btn btn-sm btn-outline-primary" href="<?php echo escapar(url('elementos', 'editar', ['id_elemento' => (int) $elemento['id_elemento']])); ?>" title="Editar"><i class="bi bi-pencil"></i></a>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      <?php } ?>
     
    </tbody>
  </table>
</div>
<nav class="mt-3" aria-label="Paginación">

  <?php /*
    TODO 66: enlaces de paginación, conservando los filtros en la dirección.

        <ul class="pagination justify-content-center">
          <li class="page-item disabled"><a class="page-link" href="...">«</a></li>
          <li class="page-item active"><a class="page-link" href="...&amp;pagina=1">1</a></li>
          <li class="page-item"><a class="page-link" href="...&amp;pagina=2">»</a></li>
        </ul>
  */ ?>

</nav>