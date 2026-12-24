<?php
declare(strict_types=1);

/** Categorías (tabla `categorias`). HUECO PARA EL ALUMNADO. */
final class CategoriaModel extends Modelo
{
    /** Todas las categorías ordenadas por nombre. */
    /* TODO 13: SELECT de `categorias` ordenado por nombre_categoria. */
    public function listarCategorias(): array
    {
        $sql = 'SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria';
        $consulta = $this->conexion()->query($sql);
        $categorias = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return $categorias;
    }

    /**
     * Inserta (si $idCategoria es null) o actualiza una categoría.
     * REGLA: el nombre es obligatorio y no se repite.
     */
    public function guardarCategoria(string $nombre, ?int $idCategoria = null): int
    {
        // TODO 14: validar nombre (obligatorio y único); INSERT o UPDATE según $idCategoria; devolver el id.
        $nombre = trim($nombre);

        if ($nombre === '') {
            throw new DomainException('El nombre de la categoría es obligatorio.');
        }

        $idExcluir = 0;
        if ($idCategoria !== null) {
            $idExcluir = $idCategoria;
        }

        $sqlComprobar = 'SELECT COUNT(*) FROM categorias WHERE nombre_categoria = ? AND id_categoria <> ?';
        $consultaComprobar = $this->conexion()->prepare($sqlComprobar);
        $consultaComprobar->execute([$nombre, $idExcluir]);
        $cantidad = (int) $consultaComprobar->fetchColumn();

        if ($cantidad > 0) {
            throw new DomainException('Ya existe una categoría con ese nombre.');
        }

        if ($idCategoria === null) {
            $sql = 'INSERT INTO categorias (nombre_categoria) VALUES (?)';
            $consulta = $this->conexion()->prepare($sql);
            $consulta->execute([$nombre]);

            return (int) $this->conexion()->lastInsertId();
        } else {
            $sql = 'UPDATE categorias SET nombre_categoria = ? WHERE id_categoria = ?';
            $consulta = $this->conexion()->prepare($sql);
            $consulta->execute([$nombre, $idCategoria]);

            return $idCategoria;
        }
    }

    /** REGLA: solo se borra si ningún elemento la usa. */
    public function borrarCategoria(int $idCategoria): void
    {
        // TODO 15: comprobar que ningún elemento usa la categoría y, si no, DELETE.
        $sqlComprobar = 'SELECT COUNT(*) FROM elementos WHERE id_categoria = ?';
        $consultaComprobar = $this->conexion()->prepare($sqlComprobar);
        $consultaComprobar->execute([$idCategoria]);
        $cantidad = (int) $consultaComprobar->fetchColumn();

        if ($cantidad > 0) {
            throw new DomainException('No se puede borrar la categoría porque tiene elementos asociados.');
        }

        $sql = 'DELETE FROM categorias WHERE id_categoria = ?';
        $consulta = $this->conexion()->prepare($sql);
        $consulta->execute([$idCategoria]);
    }
}