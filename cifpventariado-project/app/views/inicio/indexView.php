<?php
/*
 * VISTA: panel de inicio. Controlador: InicioController::index()
 * Variables: $resumen, $totalesPorCategoria, $movimientos.
 * Imagen de ejemplo: docs/pantallas/inicio.png (cada número rojo es el del hueco: TODO N).
 */
?>
<h1 class="h3 mb-3">Panel de inventario</h1>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <i class="bi bi-box-seam fs-1 text-primary"></i><div><div class="fs-2 fw-bold lh-1"><?php /* TODO 54: imprimir $resumen['total'] */ ?></div><div class="text-muted small">Elementos registrados</div></div>
  </div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <i class="bi bi-check-circle fs-1 text-success"></i><div><div class="fs-2 fw-bold lh-1"><?php /* TODO 55: imprimir $resumen['disponibles'] */ ?></div><div class="text-muted small">Disponibles (alta)</div></div>
  </div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <i class="bi bi-trash fs-1 text-warning"></i><div><div class="fs-2 fw-bold lh-1"><?php /* TODO 56: imprimir $resumen['pendientes_retirada'] */ ?></div><div class="text-muted small">Pendientes de retirada</div></div>
  </div></div></div>
  <div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <i class="bi bi-question-circle fs-1 text-danger"></i><div><div class="fs-2 fw-bold lh-1"><?php /* TODO 57: imprimir $resumen['deslocalizados'] */ ?></div><div class="text-muted small">Deslocalizados</div></div>
  </div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-5"><div class="card h-100"><div class="card-header">Elementos por categoría</div><div class="card-body">

    <?php /*
      TODO 58: un bloque por categoría. El ancho de la barra es proporcional a la categoría con más elementos.

          <div class="mb-2"><div class="d-flex justify-content-between small"><span>CATEGORÍA</span><strong>CANTIDAD</strong></div>
            <div class="progress" style="height:8px"><div class="progress-bar" style="width:75%"></div></div></div>
    */ ?>

  </div></div></div>
  <div class="col-lg-7"><div class="card h-100"><div class="card-header">Últimos movimientos</div>
    <ul class="list-group list-group-flush">

      <?php /*
        TODO 59: un elemento de lista por movimiento (icono bi-geo-alt si es de ubicación, bi-flag si es de estado).

            <li class="list-group-item d-flex align-items-center gap-3"><i class="bi bi-geo-alt text-primary"></i>
              <div class="flex-grow-1"><a href="index.php?controlador=elementos&amp;accion=ver&amp;id_elemento=ID">Nº ID</a> · DESCRIPCIÓN — TEXTO DEL MOVIMIENTO</div><small class="text-muted">FECHA</small></li>
      */ ?>

    </ul></div></div>
</div>
