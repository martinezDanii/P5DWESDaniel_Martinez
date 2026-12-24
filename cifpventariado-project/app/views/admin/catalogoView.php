<?php
/*
 * VISTA: administración (una sola vista para las tres secciones). Controlador: AdminController::catalogo()
 * Variables: $seccion, $titulo, $secciones, $registros.
 * Campos de cada sección (el nombre del campo es el nombre de la columna):
 *   categorias  → nombre_categoria
 *   ubicaciones → descripcion_ubicacion
 *   usuarios    → nombre_usuario, email, password (obligatoria al crear; vacía al editar = no cambiarla), rol
 * Imagen de ejemplo: docs/pantallas/administracion.png (cada número rojo es el del hueco: TODO N).
 */
$camposPorSeccion = [
    'categorias' => [
        'nombre_categoria' => 'Nombre',
    ],
    'ubicaciones' => [
        'descripcion_ubicacion' => 'Descripción',
    ],
    'usuarios' => [
        'nombre_usuario' => 'Nombre',
        'email' => 'Correo',
        'rol' => 'Rol',
    ],
];
$campos = $camposPorSeccion[$seccion];

$clavesId = [
    'categorias' => 'id_categoria',
    'ubicaciones' => 'id_ubicacion',
    'usuarios' => 'id_usuario',
];
$claveId = $clavesId[$seccion];

$nombresSingulares = [
    'categorias' => 'categoría',
    'ubicaciones' => 'ubicación',
    'usuarios' => 'usuario',
];
$nombreSingular = $nombresSingulares[$seccion];
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <h1 class="h3 mb-0"><?php /* TODO 89: título de la sección */ ?><?php echo escapar($titulo); ?></h1>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ventana-formulario"><i class="bi bi-plus-lg"></i> Añadir</button>
</div>

<ul class="nav nav-pills mb-3">
  <?php /* TODO 90: una pestaña por sección:  <li class="nav-item"><a class="nav-link active" href="...&amp;seccion=categorias">Categorías</a></li> */ ?>
  <?php
  foreach ($secciones as $clave => $nombreSeccion) {
      $clase = 'nav-link';
      if ($clave === $seccion) {
          $clase = 'nav-link active';
      }
  ?>
    <li class="nav-item"><a class="<?php echo $clase; ?>" href="<?php echo escapar(url('admin', 'catalogo', ['seccion' => $clave])); ?>"><?php echo escapar($nombreSeccion); ?></a></li>
  <?php } ?>
</ul>

<div class="table-responsive card">
  <table class="table table-hover align-middle mb-0">
    <thead><tr>
      <?php /* TODO 91: un <th> por campo (sin la contraseña) y, en usuarios, <th>Estado</th>. */ ?>
      <?php foreach ($campos as $nombreCampo => $etiqueta) { ?>
        <th><?php echo escapar($etiqueta); ?></th>
      <?php } ?>
      <?php if ($seccion === 'usuarios') { ?>
        <th>Estado</th>
      <?php } ?>
      <th></th>
    </tr></thead>
    <tbody>

      <?php /*
        TODO 92: una fila por registro. El botón «Editar» lleva data-id-registro y un data-<campo> por cada campo (sin la contraseña);
        js/admin.js los copia a la ventana. La segunda acción es un formulario POST: «borrar» en categorías y
        ubicaciones; «activar» (icono bi-toggle-on o bi-toggle-off) en usuarios.
      */ ?>
      <?php foreach ($registros as $registro) { ?>
        <tr>
          <?php foreach ($campos as $nombreCampo => $etiqueta) { ?>
            <td><?php echo escapar($registro[$nombreCampo] ?? ''); ?></td>
          <?php } ?>
          <?php if ($seccion === 'usuarios') { ?>
            <td>
              <?php
              if ((int) $registro['activo'] === 1) {
                  echo '<span class="badge bg-success">Activo</span>';
              } else {
                  echo '<span class="badge bg-secondary">Inactivo</span>';
              }
              ?>
            </td>
          <?php } ?>
          <td class="text-end text-nowrap">
            <button class="btn btn-sm btn-outline-primary" title="Editar" data-bs-toggle="modal" data-bs-target="#ventana-formulario" data-id-registro="<?php echo (int) $registro[$claveId]; ?>"<?php
            foreach ($campos as $nombreCampo => $etiqueta) {
                echo ' data-' . $nombreCampo . '="' . escapar($registro[$nombreCampo] ?? '') . '"';
            }
            ?>><i class="bi bi-pencil"></i></button>
            <?php if ($seccion === 'usuarios') { ?>
              <form method="post" action="index.php?controlador=admin&amp;accion=activar" class="d-inline">
                <input type="hidden" name="csrf_token" value="<?php echo escapar($autenticacion->tokenCsrf()); ?>">
                <input type="hidden" name="seccion" value="usuarios">
                <input type="hidden" name="id_registro" value="<?php echo (int) $registro[$claveId]; ?>">
                <?php
                if ((int) $registro['activo'] === 1) {
                    echo '<button class="btn btn-sm btn-outline-warning" title="Desactivar"><i class="bi bi-toggle-on"></i></button>';
                } else {
                    echo '<button class="btn btn-sm btn-outline-success" title="Activar"><i class="bi bi-toggle-off"></i></button>';
                }
                ?>
              </form>
            <?php } else { ?>
              <form method="post" action="index.php?controlador=admin&amp;accion=borrar" class="d-inline" data-confirmar="¿Borrar este registro?">
                <input type="hidden" name="csrf_token" value="<?php echo escapar($autenticacion->tokenCsrf()); ?>">
                <input type="hidden" name="seccion" value="<?php echo escapar($seccion); ?>">
                <input type="hidden" name="id_registro" value="<?php echo (int) $registro[$claveId]; ?>">
                <button class="btn btn-sm btn-outline-danger" title="Borrar"><i class="bi bi-trash"></i></button>
              </form>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>

    </tbody>
  </table>
</div>

<!-- Una sola ventana para añadir y editar: js/admin.js la rellena al pulsar «Editar» -->
<?php /* TODO 93: en data-nombre-registro, el nombre en singular: categoría, ubicación o usuario. */ ?>
<div class="modal fade" id="ventana-formulario" tabindex="-1" data-nombre-registro="<?php echo escapar($nombreSingular); ?>"><div class="modal-dialog"><form class="modal-content needs-validation" method="post" action="index.php?controlador=admin&amp;accion=guardar" novalidate>
  <div class="modal-header"><h2 class="modal-title h5" id="titulo-ventana"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
  <div class="modal-body">
    <?php /* TODO 94: rellenar el token CSRF y la sección. El id_registro lo escribe js/admin.js. */ ?>
    <input type="hidden" name="csrf_token" value="<?php echo escapar($autenticacion->tokenCsrf()); ?>">
    <input type="hidden" name="seccion" value="<?php echo escapar($seccion); ?>">
    <input type="hidden" name="id_registro" value="">

    <?php /* TODO 95: los campos de la sección actual. */ ?>
    <?php if ($seccion === 'categorias') { ?>
      <div class="mb-2"><label class="form-label" for="campo-nombre">Nombre</label>
        <input id="campo-nombre" name="nombre_categoria" type="text" class="form-control" maxlength="100" required></div>
    <?php } elseif ($seccion === 'ubicaciones') { ?>
      <div class="mb-2"><label class="form-label" for="campo-descripcion">Descripción</label>
        <input id="campo-descripcion" name="descripcion_ubicacion" type="text" class="form-control" maxlength="255" required></div>
    <?php } else { ?>
      <div class="mb-2"><label class="form-label" for="campo-nombre-usuario">Nombre</label>
        <input id="campo-nombre-usuario" name="nombre_usuario" type="text" class="form-control" maxlength="100" required></div>
      <div class="mb-2"><label class="form-label" for="campo-email">Correo</label>
        <input id="campo-email" name="email" type="email" class="form-control" maxlength="150" required></div>
      <div class="mb-2"><label class="form-label" for="campo-password">Contraseña</label>
        <input id="campo-password" name="password" type="password" class="form-control">
        <div class="form-text">Obligatoria al crear; déjala vacía al editar para no cambiarla.</div></div>
      <div class="mb-2"><label class="form-label" for="campo-rol">Rol</label>
        <select id="campo-rol" name="rol" class="form-select" required>
          <?php foreach (Auth::NIVELES_ROL as $nombreRol => $nivel) { ?>
            <option value="<?php echo escapar($nombreRol); ?>"><?php echo escapar($nombreRol); ?></option>
          <?php } ?>
        </select></div>
    <?php } ?>

  </div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primary">Guardar</button></div>
</form></div></div>

<script src="js/admin.js" defer></script>