<?php
declare(strict_types=1);

/** Categorías, ubicaciones y usuarios; solo para administración (RF-04 y RF-07). HUECO PARA EL ALUMNADO. */
final class AdminController extends Controller
{
    /** Secciones permitidas: clave de la URL → título. */
    private const SECCIONES = [
        'categorias'  => 'Categorías',
        'ubicaciones' => 'Ubicaciones',
        'usuarios'    => 'Usuarios',
    ];

    private readonly CategoriaModel $modeloCategoria;
    private readonly UbicacionModel $modeloUbicacion;
    private readonly UsuarioModel $modeloUsuario;

    public function __construct(Database $baseDatos)
    {
        parent::__construct($baseDatos);
        $this->modeloCategoria = new CategoriaModel($baseDatos);
        $this->modeloUbicacion = new UbicacionModel($baseDatos);
        $this->modeloUsuario = new UsuarioModel($baseDatos);
    }

    /** GET index.php?controlador=admin&accion=catalogo&seccion=categorias */
    public function catalogo(): void {

        $this->autenticacion->requerirRol('administracion');

        // TODO 42:
        //   1. $seccion = $_GET['seccion'] si está en self::SECCIONES; si no, 'categorias'.
        //   2. Cargar los registros con el modelo de esa sección (listarCategorias(), listarUbicaciones() o listarUsuarios()).
        //   3. Pasar a la vista: seccion, secciones (self::SECCIONES), registros y titulo.
        $seccion = 'categorias';
        if (isset($_GET['seccion']) && is_string($_GET['seccion']) && isset(self::SECCIONES[$_GET['seccion']])) {
            $seccion = $_GET['seccion'];
        }

        if ($seccion === 'categorias') {
            $registros = $this->modeloCategoria->listarCategorias();
        } elseif ($seccion === 'ubicaciones') {
            $registros = $this->modeloUbicacion->listarUbicaciones();
        } else {
            $registros = $this->modeloUsuario->listarUsuarios();
        }

        $this->render('admin/catalogoView', [
            'titulo' => self::SECCIONES[$seccion],
            'seccionActiva' => 'administracion',
            'seccion' => $seccion,
            'secciones' => self::SECCIONES,
            'registros' => $registros,
        ]);
    }

    /** POST  → crea o edita un registro de la sección indicada (campo oculto `id_registro` vacío = alta). */
    public function guardar(): void {
        
        $this->autenticacion->requerirRol('administracion');

        // TODO 43: CSRF + sección permitida + validar sus campos (obligatorios, sin repetidos, correo válido,
        //           rol permitido) → modelo correspondiente → redirigir a la sección.
        if (!$this->esPost() || !$this->autenticacion->csrfValido()) {
            http_response_code(400);
            echo 'Petición no válida.';
            return;
        }

        $seccion = '';
        if (isset($_POST['seccion']) && is_string($_POST['seccion'])) {
            $seccion = $_POST['seccion'];
        }

        if ($seccion !== 'categorias' && $seccion !== 'ubicaciones') {
            $this->avisar('Sección no disponible.', 'danger');
            $this->redirigir('admin', 'catalogo');
        }

        $idTexto = '';
        if (isset($_POST['id_registro']) && is_string($_POST['id_registro'])) {
            $idTexto = trim($_POST['id_registro']);
        }

        $idRegistro = null;
        if ($idTexto !== '') {
            $idRegistro = (int) $idTexto;
        }

        try {
            if ($seccion === 'categorias') {
                $nombre = '';
                if (isset($_POST['nombre_categoria']) && is_string($_POST['nombre_categoria'])) {
                    $nombre = $_POST['nombre_categoria'];
                }

                $this->modeloCategoria->guardarCategoria($nombre, $idRegistro);

                if ($idRegistro === null) {
                    $this->avisar('Categoría creada.', 'success');
                } else {
                    $this->avisar('Categoría actualizada.', 'success');
                }
            } else {
                $descripcion = '';
                if (isset($_POST['descripcion_ubicacion']) && is_string($_POST['descripcion_ubicacion'])) {
                    $descripcion = $_POST['descripcion_ubicacion'];
                }

                $this->modeloUbicacion->guardarUbicacion($descripcion, $idRegistro);

                if ($idRegistro === null) {
                    $this->avisar('Ubicación creada.', 'success');
                } else {
                    $this->avisar('Ubicación actualizada.', 'success');
                }
            }
        } catch (DomainException $error) {
            $this->avisar($error->getMessage(), 'danger');
        }

        $this->redirigir('admin', 'catalogo', ['seccion' => $seccion]);
    }

    /** POST  → borra una categoría o una ubicación. */
    public function borrar(): void
    {
        $this->autenticacion->requerirRol('administracion');

        // TODO 44: CSRF + sección (categorias o ubicaciones) + id → el modelo solo borra si no está en uso.
        //           Redirigir con un mensaje ($this->avisar(...)).
        if (!$this->esPost() || !$this->autenticacion->csrfValido()) {
            http_response_code(400);
            echo 'Petición no válida.';
            return;
        }

        $seccion = '';
        if (isset($_POST['seccion']) && is_string($_POST['seccion'])) {
            $seccion = $_POST['seccion'];
        }

        if ($seccion !== 'categorias' && $seccion !== 'ubicaciones') {
            $this->avisar('No se pueden borrar registros de esta sección.', 'danger');
            $this->redirigir('admin', 'catalogo');
        }

        $idRegistro = 0;
        if (isset($_POST['id_registro']) && is_string($_POST['id_registro'])) {
            $idRegistro = (int) $_POST['id_registro'];
        }

        try {
            if ($seccion === 'categorias') {
                $this->modeloCategoria->borrarCategoria($idRegistro);
                $this->avisar('Categoría borrada.', 'success');
            } else {
                $this->modeloUbicacion->borrarUbicacion($idRegistro);
                $this->avisar('Ubicación borrada.', 'success');
            }
        } catch (DomainException $error) {
            $this->avisar($error->getMessage(), 'danger');
        }

        $this->redirigir('admin', 'catalogo', ['seccion' => $seccion]);
    }

    /** POST  → activa o desactiva un usuario. */
    public function activar(): void
    {
        $this->autenticacion->requerirRol('administracion');

        // TODO 45: CSRF + id → un administrador no puede desactivar su propio usuario. Redirigir con un mensaje ($this->avisar(...)).
        $this->redirigir('admin', 'catalogo', ['seccion' => 'usuarios']);
    }
}