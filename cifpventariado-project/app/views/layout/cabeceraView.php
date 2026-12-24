<?php
/*
 * PLANTILLA COMÚN — cabecera y menú. La incluye Controller::render() antes de cada vista.
 * Variables: $autenticacion (objeto Auth), $titulo y $seccionActiva ('inicio' | 'elementos' | 'administracion').
 */
$titulo = $titulo ?? 'Inventario';
$seccionActiva = $seccionActiva ?? '';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapar($titulo) ?> · Inventario CIFP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="css/cifp.css" rel="stylesheet">
</head>
<body>
  <div class="cifp-topbar py-1"><div class="container d-flex justify-content-end align-items-center flex-wrap gap-2">
    <span class="d-flex align-items-center gap-2"><i class="bi bi-person-circle"></i>

      <?php
      // TODO 46: mostrar el nombre y el rol del usuario con sesión iniciada ($autenticacion->usuarioActual()).
      $usuarioActual = $autenticacion->usuarioActual();
      if ($usuarioActual !== null) {
          echo '<span>' . escapar($usuarioActual['nombre_usuario']) . ' · ' . escapar($usuarioActual['rol']) . '</span>';
      }
      ?>

      <a class="btn btn-sm btn-outline-light py-0" href="index.php?controlador=auth&amp;accion=salir"><i class="bi bi-box-arrow-right"></i> Salir</a></span>
  </div></div>

  <header class="cifp-header">
    <div class="container py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
      <a href="index.php"><img src="img/logo.png" alt="CIFP Nº 1 Cuenca" height="56"></a>
      <div class="text-end fw-bold fs-6" style="font-family:var(--cifp-font-heading)">Inventario del centro</div>
    </div>
    <nav class="navbar navbar-expand-lg cifp-nav border-top"><div class="container">
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menú"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link<?= $seccionActiva === 'inicio' ? ' active' : '' ?>" href="index.php"><i class="bi bi-house"></i> Inicio</a></li>
          <li class="nav-item"><a class="nav-link<?= $seccionActiva === 'elementos' ? ' active' : '' ?>" href="index.php?controlador=elementos&amp;accion=listar"><i class="bi bi-box-seam"></i> Inventario</a></li>

          <!-- TODO 47: mostrar la opción «Administración» (el elemento de lista siguiente) solo si $autenticacion->tienePermiso('administracion'). -->
          <?php if ($autenticacion->tienePermiso('administracion')) { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle<?= $seccionActiva === 'administracion' ? ' active' : '' ?>" href="#" data-bs-toggle="dropdown"><i class="bi bi-gear"></i> Administración</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="index.php?controlador=admin&amp;accion=catalogo&amp;seccion=categorias">Categorías</a></li>
              <li><a class="dropdown-item" href="index.php?controlador=admin&amp;accion=catalogo&amp;seccion=ubicaciones">Ubicaciones</a></li>
              <li><a class="dropdown-item" href="index.php?controlador=admin&amp;accion=catalogo&amp;seccion=usuarios">Usuarios</a></li>
            </ul>
          </li>
          <?php } ?>
        </ul>

        <!-- TODO 48: mostrar el botón «Nuevo elemento» solo si $autenticacion->tienePermiso('edicion'). -->
        <?php if ($autenticacion->tienePermiso('edicion')) { ?>
        <a class="btn btn-primary btn-sm" href="index.php?controlador=elementos&amp;accion=crear"><i class="bi bi-plus-lg"></i> Nuevo elemento</a>
        <?php } ?>

      </div>
    </div></nav>
  </header>

  <main id="contenido" class="container py-4">

    <?php
    /*
      TODO 49: mostrar aquí el mensaje pendiente guardado en la sesión (si lo hay) y borrarlo después.
      Lo guarda Controller::avisar() como array: ['tipo' => 'success' | 'danger'…, 'texto' => '…'].
    */
    if (isset($_SESSION['mensaje'])) {
        $mensaje = $_SESSION['mensaje'];
        unset($_SESSION['mensaje']);
        echo '<div class="alert alert-' . escapar($mensaje['tipo']) . '">' . escapar($mensaje['texto']) . '</div>';
    }
    ?>