<?php
declare(strict_types=1);

/**
 * Controlador base. Cada controlador es un OBJETO que, al crearse, crea los objetos que usa:
 * la autenticación aquí y sus modelos en su propio constructor.
 */
abstract class Controller
{
    protected readonly Auth $autenticacion;

    public function __construct(protected readonly Database $baseDatos)
    {
        $this->autenticacion = new Auth(new UsuarioModel($baseDatos));
    }

    /**
     * Pinta una vista dentro de la plantilla común (cabecera + vista + pie).
     * Cada clave de $datosVista se convierte en una variable dentro de la vista:
     *   $this->render('elementos/listadoView', ['elementos' => $listaElementos]);   →   en la vista: $elementos
     * Además, todas las vistas tienen el objeto $autenticacion.
     *
     * @param string $vista      ruta dentro de app/views, sin ".php" (p. ej. 'elementos/listadoView')
     * @param array  $datosVista datos que necesita la vista
     * @param bool   $conMenu    false para pantallas sin menú (acceso)
     */
    protected function render(string $vista, array $datosVista = [], bool $conMenu = true): void
    {
        $autenticacion = $this->autenticacion;
        extract($datosVista, EXTR_SKIP);
        require RAIZ . '/app/views/layout/' . ($conMenu ? 'cabeceraView' : 'cabeceraSimpleView') . '.php';
        require RAIZ . '/app/views/' . $vista . '.php';
        require RAIZ . '/app/views/layout/pieView.php';
    }

    /**
     * Guarda un aviso para mostrarlo en la SIGUIENTE página (tras redirigir). La plantilla lo lee de $_SESSION['mensaje'].
     * $tipo es una clase de Bootstrap: 'success' (por defecto), 'danger', 'warning'…
     */
    protected function avisar(string $texto, string $tipo = 'success'): void
    {
        $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    public function noEncontrado(): void
    {
        http_response_code(404);
        $this->render('errores/404View', ['titulo' => 'Página no encontrada']);
    }

    /** Redirige a otra acción (patrón Post/Redirect/Get tras guardar un formulario). */
    protected function redirigir(string $controlador, string $accion = 'index', array $parametros = []): never
    {
        header('Location: ' . url($controlador, $accion, $parametros));
        exit;
    }

    protected function esPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
