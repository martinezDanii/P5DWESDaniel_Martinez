<?php
declare(strict_types=1);

/**
 * Inventario: listado, ficha, alta, edición y cambios de ubicación y de estado. HUECO PARA EL ALUMNADO.
 * Los modelos ya están creados como objetos en el constructor: $this->modelo…
 */
final class ElementosController extends Controller
{
    private readonly ElementoModel $modeloElemento;
    private readonly CategoriaModel $modeloCategoria;
    private readonly UbicacionModel $modeloUbicacion;

    public function __construct(Database $baseDatos)
    {
        parent::__construct($baseDatos);
        $this->modeloElemento = new ElementoModel($baseDatos);
        $this->modeloCategoria = new CategoriaModel($baseDatos);
        $this->modeloUbicacion = new UbicacionModel($baseDatos);
    }

    /** GET index.php?controlador=elementos&accion=listar[&texto=..&categoria=..&ubicacion=..&estado=..&pagina=2] */
    /* TODO 35:
    1. Recoger de $_GET solo los filtros permitidos (texto, categoria, ubicacion, estado) y la página (1 por defecto).
    2. $elementos = $this->modeloElemento->listarElementos($filtros, $paginaActual, 10);  $total = $this->modeloElemento->contarElementos($filtros);
    3. Cargar categorías y ubicaciones para los desplegables.
    4. Pasar a la vista: elementos, total, filtros, paginaActual, totalPaginas, categorias, ubicaciones.
    */
    public function listar(): void
    {
        $this->autenticacion->requerirSesion();

        $filtros = [
            'texto' => '',
            'categoria' => '',
            'ubicacion' => '',
            'estado' => '',
        ];
        $paginaActual = 1;

        $elementos = $this->modeloElemento->listarElementos($filtros, $paginaActual, 10);
        $total = $this->modeloElemento->contarElementos($filtros);

        $totalPaginas = (int) ceil($total / 10);
        if ($totalPaginas < 1) {
            $totalPaginas = 1;
        }

        $categorias = $this->modeloCategoria->listarCategorias();
        $ubicaciones = $this->modeloUbicacion->listarUbicaciones();

        $this->render('elementos/listadoView', [
            'titulo' => 'Inventario',
            'seccionActiva' => 'elementos',
            'elementos' => $elementos,
            'total' => $total,
            'filtros' => $filtros,
            'paginaActual' => $paginaActual,
            'totalPaginas' => $totalPaginas,
            'categorias' => $categorias,
            'ubicaciones' => $ubicaciones,
        ]);
    }

    /** GET index.php?controlador=elementos&accion=ver&id_elemento=16 */
    /* TODO 36:
    1. Leer el id; $elemento = $this->modeloElemento->buscarElemento($idElemento); si es null → $this->noEncontrado().
    2. Cargar los dos históricos y las ubicaciones (para la ventana «Cambiar ubicación»).
    3. Pasar a la vista: elemento, historialUbicaciones, historialEstados, ubicaciones.
    */
    public function ver(): void
    {
        $this->autenticacion->requerirSesion();

        $idElemento = 0;
        if (isset($_GET['id_elemento']) && is_string($_GET['id_elemento'])) {
            $idElemento = (int) $_GET['id_elemento'];
        }

        $elemento = $this->modeloElemento->buscarElemento($idElemento);

        if ($elemento === null) {
            $this->noEncontrado();
            return;
        }

        $historialUbicaciones = $this->modeloElemento->historialUbicacionesElemento($idElemento);
        $historialEstados = $this->modeloElemento->historialEstadosElemento($idElemento);
        $ubicaciones = $this->modeloUbicacion->listarUbicaciones();

        $this->render('elementos/fichaView', [
            'titulo' => 'Ficha de elemento',
            'seccionActiva' => 'elementos',
            'elemento' => $elemento,
            'historialUbicaciones' => $historialUbicaciones,
            'historialEstados' => $historialEstados,
            'ubicaciones' => $ubicaciones,
        ]);
    }

    /** GET  → formulario de alta. */
    public function crear(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 37: cargar categorías y ubicaciones. $elemento = null.
        $categorias = $this->modeloCategoria->listarCategorias();
        $ubicaciones = $this->modeloUbicacion->listarUbicaciones();

        $this->render('elementos/formularioView', [
            'titulo' => 'Nuevo elemento',
            'seccionActiva' => 'elementos',
            'elemento' => null,
            'categorias' => $categorias,
            'ubicaciones' => $ubicaciones,
            'errores' => [],
        ]);
    }

    /** GET index.php?controlador=elementos&accion=editar&id_elemento=3  → el mismo formulario, con los datos del elemento. */
    public function editar(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 38: igual que crear(), pero con $elemento = $this->modeloElemento->buscarElemento($idElemento) (404 si no existe).
        $idElemento = 0;
        if (isset($_GET['id_elemento']) && is_string($_GET['id_elemento'])) {
            $idElemento = (int) $_GET['id_elemento'];
        }

        $elemento = $this->modeloElemento->buscarElemento($idElemento);

        if ($elemento === null) {
            $this->noEncontrado();
            return;
        }

        $categorias = $this->modeloCategoria->listarCategorias();
        $ubicaciones = $this->modeloUbicacion->listarUbicaciones();

        $this->render('elementos/formularioView', [
            'titulo' => 'Editar elemento',
            'seccionActiva' => 'elementos',
            'elemento' => $elemento,
            'categorias' => $categorias,
            'ubicaciones' => $ubicaciones,
            'errores' => [],
        ]);
    }

    /** POST  → guarda el alta o la edición (el campo oculto `id_elemento` solo llega con valor en edición). */
    public function guardar(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 39:
        //   1. Solo POST y con token CSRF válido.
        //   2. Validar: descripción obligatoria, categoría existente, fecha de alta obligatoria y no futura;
        //      en el alta, además, ubicación existente y estado dentro de ElementoModel::ESTADOS.
        //   3. Si hay errores: volver a mostrar el formulario con los errores y los valores escritos.
        //   4. Si es correcto: $this->modeloElemento->crearElemento(...) o actualizarElemento(...) y redirigir a la ficha.
        if (!$this->esPost() || !$this->autenticacion->csrfValido()) {
            http_response_code(400);
            echo 'Petición no válida.';
            return;
        }

        $idTexto = '';
        if (isset($_POST['id_elemento']) && is_string($_POST['id_elemento'])) {
            $idTexto = trim($_POST['id_elemento']);
        }

        $esAlta = ($idTexto === '');
        $idElemento = (int) $idTexto;

        if (!$esAlta && $this->modeloElemento->buscarElemento($idElemento) === null) {
            $this->noEncontrado();
            return;
        }

        $campos = [
            'id_categoria',
            'id_ubicacion',
            'estado',
            'fecha_alta',
            'descripcion_elemento',
            'marca',
            'modelo',
            'numero_serie',
            'caracteristicas',
            'notas_acceso',
        ];

        $datosElemento = [];
        foreach ($campos as $campo) {
            $datosElemento[$campo] = '';
            if (isset($_POST[$campo]) && is_string($_POST[$campo])) {
                $datosElemento[$campo] = $_POST[$campo];
            }
        }
        $datosElemento['fecha_alta'] = trim($datosElemento['fecha_alta']);

        if (!$esAlta) {
            $datosElemento['id_elemento'] = $idElemento;
        }

        $categorias = $this->modeloCategoria->listarCategorias();
        $ubicaciones = $this->modeloUbicacion->listarUbicaciones();
        $errores = [];

        if (trim($datosElemento['descripcion_elemento']) === '') {
            $errores[] = 'La descripción es obligatoria.';
        }

        $categoriaExiste = false;
        foreach ($categorias as $categoria) {
            if ((int) $categoria['id_categoria'] === (int) $datosElemento['id_categoria']) {
                $categoriaExiste = true;
            }
        }
        if (!$categoriaExiste) {
            $errores[] = 'La categoría no existe.';
        }

        $fecha = DateTimeImmutable::createFromFormat('Y-m-d', $datosElemento['fecha_alta']);
        if ($datosElemento['fecha_alta'] === '' || $fecha === false || $fecha->format('Y-m-d') !== $datosElemento['fecha_alta']) {
            $errores[] = 'La fecha de alta no es válida.';
        } elseif ($fecha->format('Y-m-d') > date('Y-m-d')) {
            $errores[] = 'La fecha de alta no puede ser futura.';
        }

        if ($esAlta) {
            $ubicacionExiste = false;
            foreach ($ubicaciones as $ubicacion) {
                if ((int) $ubicacion['id_ubicacion'] === (int) $datosElemento['id_ubicacion']) {
                    $ubicacionExiste = true;
                }
            }
            if (!$ubicacionExiste) {
                $errores[] = 'La ubicación no existe.';
            }
            if (!in_array($datosElemento['estado'], ElementoModel::ESTADOS, true)) {
                $errores[] = 'El estado no es válido.';
            }
        }

        if (empty($errores)) {
            $usuario = $this->autenticacion->usuarioActual();
            $idUsuario = (int) $usuario['id_usuario'];

            try {
                if ($esAlta) {
                    $idGuardado = $this->modeloElemento->crearElemento($datosElemento, $idUsuario);
                    $this->avisar('Elemento creado.', 'success');
                } else {
                    $this->modeloElemento->actualizarElemento($idElemento, $datosElemento);
                    $idGuardado = $idElemento;
                    $this->avisar('Elemento actualizado.', 'success');
                }
                $this->redirigir('elementos', 'ver', ['id_elemento' => $idGuardado]);
            } catch (DomainException $error) {
                $errores[] = $error->getMessage();
            }
        }

        $titulo = 'Nuevo elemento';
        if (!$esAlta) {
            $titulo = 'Editar elemento';
        }

        $this->render('elementos/formularioView', [
            'titulo' => $titulo,
            'seccionActiva' => 'elementos',
            'elemento' => $datosElemento,
            'categorias' => $categorias,
            'ubicaciones' => $ubicaciones,
            'errores' => $errores,
        ]);
    }

    /** POST  → ventana «Cambiar ubicación» de la ficha. */
    public function cambiarUbicacion(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 40: CSRF + validar id_elemento y id_ubicacion (distinta de la actual)
        //           → $this->modeloElemento->cambiarUbicacionElemento(...) y redirigir a la ficha.
        if (!$this->esPost() || !$this->autenticacion->csrfValido()) {
            http_response_code(400);
            echo 'Petición no válida.';
            return;
        }

        $idElemento = 0;
        if (isset($_POST['id_elemento']) && is_string($_POST['id_elemento'])) {
            $idElemento = (int) $_POST['id_elemento'];
        }

        if ($this->modeloElemento->buscarElemento($idElemento) === null) {
            $this->noEncontrado();
            return;
        }

        $idUbicacion = 0;
        if (isset($_POST['id_ubicacion']) && is_string($_POST['id_ubicacion'])) {
            $idUbicacion = (int) $_POST['id_ubicacion'];
        }

        $motivo = '';
        if (isset($_POST['motivo']) && is_string($_POST['motivo'])) {
            $motivo = trim($_POST['motivo']);
        }
        if ($motivo === '') {
            $motivo = null;
        }

        $usuario = $this->autenticacion->usuarioActual();
        $idUsuario = (int) $usuario['id_usuario'];

        try {
            $this->modeloElemento->cambiarUbicacionElemento($idElemento, $idUbicacion, $motivo, $idUsuario);
            $this->avisar('Ubicación cambiada.', 'success');
        } catch (DomainException $error) {
            $this->avisar($error->getMessage(), 'danger');
        }

        $this->redirigir('elementos', 'ver', ['id_elemento' => $idElemento]);
    }

    /** POST  → ventana «Cambiar estado» de la ficha. */
    public function cambiarEstado(): void
    {
        $this->autenticacion->requerirRol('edicion');

        // TODO 41: CSRF + validar id_elemento, estado (ElementoModel::ESTADOS) y motivo obligatorio
        //           → $this->modeloElemento->cambiarEstadoElemento(...) y redirigir a la ficha.
        if (!$this->esPost() || !$this->autenticacion->csrfValido()) {
            http_response_code(400);
            echo 'Petición no válida.';
            return;
        }

        $idElemento = 0;
        if (isset($_POST['id_elemento']) && is_string($_POST['id_elemento'])) {
            $idElemento = (int) $_POST['id_elemento'];
        }

        if ($this->modeloElemento->buscarElemento($idElemento) === null) {
            $this->noEncontrado();
            return;
        }

        $estadoNuevo = '';
        if (isset($_POST['estado']) && is_string($_POST['estado'])) {
            $estadoNuevo = $_POST['estado'];
        }

        $motivo = '';
        if (isset($_POST['motivo']) && is_string($_POST['motivo'])) {
            $motivo = trim($_POST['motivo']);
        }

        $usuario = $this->autenticacion->usuarioActual();
        $idUsuario = (int) $usuario['id_usuario'];

        try {
            $this->modeloElemento->cambiarEstadoElemento($idElemento, $estadoNuevo, $motivo, $idUsuario);
            $this->avisar('Estado cambiado.', 'success');
        } catch (DomainException $error) {
            $this->avisar($error->getMessage(), 'danger');
        }

        $this->redirigir('elementos', 'ver', ['id_elemento' => $idElemento]);
    }
}