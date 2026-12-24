<?php
declare(strict_types=1);

/**
 * Clase base de los modelos. Cada modelo es un OBJETO que recibe la base de datos al crearse:
 *
 *     $modeloElemento = new ElementoModel($baseDatos);
 *     $listaElementos = $modeloElemento->listarElementos($filtros, 1, 10);
 *
 * Dentro de los métodos del modelo, la conexión PDO se pide con $this->conexion():
 *     $consulta = $this->conexion()->prepare('SELECT * FROM elementos WHERE id_elemento = :id_elemento');
 *     $consulta->execute(['id_elemento' => $idElemento]);
 *     $fila = $consulta->fetch();                  // array asociativo o false
 *
 * Usa SIEMPRE sentencias preparadas: nunca concatenes datos del usuario dentro del SQL.
 */
abstract class Modelo
{
    public function __construct(private readonly Database $baseDatos)
    {
    }

    protected function conexion(): PDO
    {
        return $this->baseDatos->conexion();
    }
}
