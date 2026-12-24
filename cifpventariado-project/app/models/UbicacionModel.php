<?php
declare(strict_types=1);

/** Ubicaciones (tabla `ubicaciones`). HUECO PARA EL ALUMNADO. */
final class UbicacionModel extends Modelo
{
    /** Todas las ubicaciones ordenadas por descripción. */
    /* TODO 16: SELECT de `ubicaciones` ordenado por descripción. */
    public function listarUbicaciones(): array
    {
        $sql = 'SELECT id_ubicacion, descripcion_ubicacion FROM ubicaciones ORDER BY descripcion_ubicacion';
        $consulta = $this->conexion()->query($sql);
        $ubicaciones = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return $ubicaciones;
    }

    /**
     * Inserta (si $idUbicacion es null) o actualiza una ubicación.
     * REGLA: la descripción es obligatoria y no se repite.
     */
    public function guardarUbicacion(string $descripcion, ?int $idUbicacion = null): int
    {
        // TODO 17: validar descripción (obligatoria y única); INSERT o UPDATE según $idUbicacion; devolver el id.
        $descripcion = trim($descripcion);

        if ($descripcion === '') {
            throw new DomainException('La descripción de la ubicación es obligatoria.');
        }

        $idExcluir = 0;
        if ($idUbicacion !== null) {
            $idExcluir = $idUbicacion;
        }

        $sqlComprobar = 'SELECT COUNT(*) FROM ubicaciones WHERE descripcion_ubicacion = ? AND id_ubicacion <> ?';
        $consultaComprobar = $this->conexion()->prepare($sqlComprobar);
        $consultaComprobar->execute([$descripcion, $idExcluir]);
        $cantidad = (int) $consultaComprobar->fetchColumn();

        if ($cantidad > 0) {
            throw new DomainException('Ya existe una ubicación con esa descripción.');
        }

        if ($idUbicacion === null) {
            $sql = 'INSERT INTO ubicaciones (descripcion_ubicacion) VALUES (?)';
            $consulta = $this->conexion()->prepare($sql);
            $consulta->execute([$descripcion]);

            return (int) $this->conexion()->lastInsertId();
        } else {
            $sql = 'UPDATE ubicaciones SET descripcion_ubicacion = ? WHERE id_ubicacion = ?';
            $consulta = $this->conexion()->prepare($sql);
            $consulta->execute([$descripcion, $idUbicacion]);

            return $idUbicacion;
        }
    }

    /** REGLA: solo se borra si no se usa en ningún elemento ni en el histórico. */
    public function borrarUbicacion(int $idUbicacion): void
    {
        // TODO 18: comprobar que no se usa en elementos ni en el histórico y, si no, DELETE.
        $sqlElementos = 'SELECT COUNT(*) FROM elementos WHERE id_ubicacion = ?';
        $consultaElementos = $this->conexion()->prepare($sqlElementos);
        $consultaElementos->execute([$idUbicacion]);
        $enElementos = (int) $consultaElementos->fetchColumn();

        if ($enElementos > 0) {
            throw new DomainException('No se puede borrar la ubicación porque hay elementos en ella.');
        }

        $sqlHistorial = 'SELECT COUNT(*) FROM historial_ubicaciones WHERE id_ubicacion_origen = ? OR id_ubicacion_destino = ?';
        $consultaHistorial = $this->conexion()->prepare($sqlHistorial);
        $consultaHistorial->execute([$idUbicacion, $idUbicacion]);
        $enHistorial = (int) $consultaHistorial->fetchColumn();

        if ($enHistorial > 0) {
            throw new DomainException('No se puede borrar la ubicación porque aparece en el histórico.');
        }

        $sql = 'DELETE FROM ubicaciones WHERE id_ubicacion = ?';
        $consulta = $this->conexion()->prepare($sql);
        $consulta->execute([$idUbicacion]);
    }
}