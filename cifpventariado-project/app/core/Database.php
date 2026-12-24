<?php
declare(strict_types=1);

/**
 * Conexión con la base de datos. Se crea un objeto en public/index.php y lo comparten los modelos.
 * La conexión PDO se abre la primera vez que se pide y después se reutiliza.
 */
final class Database
{
    private ?PDO $conexionAbierta = null;

    public function conexion(): PDO
    {
        if ($this->conexionAbierta === null) {
            $origenDatos = 'mysql:host=' . BD_SERVIDOR . ';dbname=' . BD_NOMBRE . ';charset=utf8mb4';
            $this->conexionAbierta = new PDO($origenDatos, BD_USUARIO, BD_CLAVE, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return $this->conexionAbierta;
    }
}
