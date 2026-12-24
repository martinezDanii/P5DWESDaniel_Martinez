<?php
declare(strict_types=1);

/** Acceso y cierre de sesión (RF-08). HUECO PARA EL ALUMNADO. */
final class AuthController extends Controller
{
    private readonly UsuarioModel $modeloUsuario;

    public function __construct(Database $baseDatos)
    {
        parent::__construct($baseDatos);
        $this->modeloUsuario = new UsuarioModel($baseDatos);
    }

    /**
     * GET  index.php?controlador=auth&accion=acceder  → muestra el formulario.
     * POST a la misma dirección                       → procesa las credenciales.
     */
    public function acceder(): void
    {
        // TODO 32 (si la petición es POST):
        //   1. Comprobar el token CSRF ($this->autenticacion->csrfValido()).
        //   2. Buscar al usuario con $this->modeloUsuario->buscarUsuarioPorEmail($_POST['email']).
        //   3. Comprobar la contraseña y que el usuario esté activo.
        //   4. Si es correcto: session_regenerate_id(true), guardar el id del usuario en $_SESSION
        //      y redirigir a la página pedida en ?destino= (solo si es interna) o al inicio.
        //   5. Si falla: volver a mostrar el formulario con $mensajeError,
        //      SIN revelar si fallaron el correo o la contraseña.
        $mensajeError = null;

        if ($this->esPost()) {
            if (!$this->autenticacion->csrfValido()) {
                $mensajeError = 'Error al validar el formulario.';
            } else {
                $email = '';
                if (isset($_POST['email']) && is_string($_POST['email'])) {
                    $email = $_POST['email'];
                }

                $password = '';
                if (isset($_POST['password']) && is_string($_POST['password'])) {
                    $password = $_POST['password'];
                }

                $usuario = $this->modeloUsuario->buscarUsuarioPorEmail($email);

                if ($usuario !== null) {
                    if ((int) $usuario['activo'] === 1 && $usuario['password'] === $password) {
                        session_regenerate_id(true);
                        $_SESSION['id_usuario'] = (int) $usuario['id_usuario'];

                        if (isset($_GET['destino']) && is_string($_GET['destino'])) {
                            $destino = $_GET['destino'];
                            if ($destino === 'index.php' || str_starts_with($destino, 'index.php?')) {
                                header('Location: ' . $destino);
                                exit;
                            }
                        }

                        $this->redirigir('inicio', 'index');
                    }
                }

                $mensajeError = 'Correo o contraseña incorrectos.';
            }
        }

        $this->render('auth/loginView', ['titulo' => 'Acceso', 'mensajeError' => $mensajeError], false);
    }

    /** Cierra la sesión y vuelve al formulario de acceso. */
    public function salir(): void
    {
        // TODO 33: vaciar $_SESSION, destruir la sesión (session_destroy) y redirigir.
        $_SESSION = [];
        session_destroy();
        $this->redirigir('auth', 'acceder');
    }
}