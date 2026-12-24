<?php
declare(strict_types=1);

/**
 * Autenticación y permisos (RF-08). HUECO PARA EL ALUMNADO.
 * Los controladores ya llaman a estos métodos; de momento no hacen nada para que
 * se pueda navegar por el proyecto. Hasta que los implementes, cualquiera puede entrar.
 */
final class Auth
{
    /** Orden de los roles: cada rol incluye los permisos de los anteriores. */
    public const NIVELES_ROL = ['consulta' => 1, 'edicion' => 2, 'administracion' => 3];

    public function __construct(private readonly UsuarioModel $modeloUsuario){
    }

    /**
     * Usuario con sesión iniciada, o null.
     * TODO 2: leer el id guardado en $_SESSION y cargarlo con $this->modeloUsuario->buscarUsuarioPorId();
     *           devolver null si no hay sesión o si el usuario está desactivado.
     *
     * @return array|null fila de `usuarios`
     */
    public function usuarioActual(): ?array
    {
        if (!isset($_SESSION['id_usuario']) || !is_int($_SESSION['id_usuario'])) {
            return null;
        }

        $idUsuario = $_SESSION['id_usuario'];
        $usuario = $this->modeloUsuario->buscarUsuarioPorId($idUsuario);

        if ($usuario === null) {
            return null;
        }

        if ((int) $usuario['activo'] !== 1) {
            return null;
        }

        return $usuario;
    }

    /**
     * Exige sesión iniciada.
     * TODO 3: si no hay usuario, redirigir al acceso (con ?destino= para volver a la página pedida,
     *           aceptando solo destinos internos).
     */
    public function requerirSesion(): void
    {
        if ($this->usuarioActual() === null) {
            $destino = 'index.php';
            if (isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '') {
                $destino = 'index.php?' . $_SERVER['QUERY_STRING'];
            }

            header('Location: ' . url('auth', 'acceder', ['destino' => $destino]));
            exit;
        }
    }

    /**
     * Exige un rol mínimo ('consulta' < 'edicion' < 'administracion').
     * TODO 4: llamar a $this->requerirSesion() y, si el rol del usuario no alcanza el mínimo, responder 403.
     *           IMPORTANTE: esta comprobación se hace SIEMPRE en el servidor, aunque la vista ya oculte botones.
     */
    public function requerirRol(string $rolMinimo): void
    {
        $this->requerirSesion();

        if (!$this->tienePermiso($rolMinimo)) {
            http_response_code(403);
            echo '<h1>403 - Acceso denegado</h1>';
            echo '<p>No tienes permiso para acceder a esta sección.</p>';
            echo '<a href="index.php">Volver al inicio</a>';
            exit;
        }
    }

    /**
     * ¿El usuario actual tiene al menos este rol? Útil en las vistas para mostrar u ocultar botones.
     * TODO 5: comparar self::NIVELES_ROL[$usuario['rol']] con self::NIVELES_ROL[$rolMinimo].
     */
    public function tienePermiso(string $rolMinimo): bool
    {
        $usuario = $this->usuarioActual();
        if ($usuario === null) {
            return false;
        }

        $rolUsuario = $usuario['rol'];
        if (!isset(self::NIVELES_ROL[$rolUsuario]) || !isset(self::NIVELES_ROL[$rolMinimo])) {
            return false;
        }

        if (self::NIVELES_ROL[$rolUsuario] >= self::NIVELES_ROL[$rolMinimo]) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Token CSRF de la sesión (se crea si no existe) para los formularios POST.
     * TODO 6: generar con bin2hex(random_bytes(32)), guardarlo en $_SESSION y devolverlo.
     */
    public function tokenCsrf(): string
    {
        return '';
    }

    /**
     * Comprueba el token CSRF recibido por POST.
     * TODO 7: comparar $_POST['csrf_token'] con el de la sesión usando hash_equals().
     */
    public function csrfValido(): bool
    {
        return true;
    }
}