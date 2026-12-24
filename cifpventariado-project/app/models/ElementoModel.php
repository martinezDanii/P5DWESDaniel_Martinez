<?php
declare(strict_types=1);

/**
 * Elementos del inventario (tabla `elementos` y sus dos históricos). HUECO PARA EL ALUMNADO.
 * Es el modelo más importante: aquí viven las reglas de negocio.
 */
final class ElementoModel extends Modelo
{
    /** Estados válidos. Un elemento está DISPONIBLE solo en estado 'alta'. */
    public const ESTADOS = ['alta', 'baja', 'pendiente_retirada', 'obsoleto', 'deslocalizado'];

    /** Texto legible de cada estado, para mostrarlo en las vistas: ElementoModel::NOMBRES_ESTADOS['alta'] → 'Alta'. */
    public const NOMBRES_ESTADOS = [
        'alta'               => 'Alta',
        'baja'               => 'Baja',
        'pendiente_retirada' => 'Pendiente de retirada',
        'obsoleto'           => 'Obsoleto',
        'deslocalizado'      => 'Deslocalizado',
    ];

    /**
     * Listado paginado con filtros combinables: texto, categoria, ubicacion y estado (todos opcionales).
     * TODO 19: construir el WHERE solo con los filtros presentes, con parámetros preparados;
     *           'texto' busca en descripcion_elemento, marca, modelo y numero_serie (LIKE).
     *           JOIN con categorias y ubicaciones. Paginar con LIMIT/OFFSET.
     *           Cada fila lleva: id_elemento, descripcion_elemento, marca, modelo, estado,
     *           categoria (el nombre) y ubicacion (la descripción).
     */
    public function listarElementos(array $filtros, int $paginaActual, int $elementosPorPagina): array
    {
        $desplazamiento = ($paginaActual - 1) * $elementosPorPagina;

        $sql = 'SELECT e.id_elemento, e.descripcion_elemento, e.marca, e.modelo, e.estado,
                       c.nombre_categoria AS categoria, u.descripcion_ubicacion AS ubicacion
                FROM elementos e
                JOIN categorias c ON e.id_categoria = c.id_categoria
                JOIN ubicaciones u ON e.id_ubicacion = u.id_ubicacion
                ORDER BY e.id_elemento
                LIMIT ? OFFSET ?';

        $consulta = $this->conexion()->prepare($sql);
        $consulta->bindValue(1, $elementosPorPagina, PDO::PARAM_INT);
        $consulta->bindValue(2, $desplazamiento, PDO::PARAM_INT);
        $consulta->execute();

        $elementos = $consulta->fetchAll(PDO::FETCH_ASSOC);

        return $elementos;
    }

    /** Cuántos elementos cumplen los filtros (mismos criterios que listarElementos()). */
    public function contarElementos(array $filtros): int
    {
        // TODO 20: COUNT con el mismo WHERE que listarElementos().
        return 0;
    }

    /** Un elemento (todas sus columnas) más `categoria` (nombre) y `ubicacion` (descripción), o null si no existe. */
    /*  TODO 21: SELECT con JOIN a categorias y ubicaciones; fetch() o null.*/
    public function buscarElemento(int $idElemento): ?array
    {
        $sql = 'SELECT e.*, c.nombre_categoria AS categoria, u.descripcion_ubicacion AS ubicacion
                FROM elementos e
                JOIN categorias c ON e.id_categoria = c.id_categoria
                JOIN ubicaciones u ON e.id_ubicacion = u.id_ubicacion
                WHERE e.id_elemento = ?';

        $consulta = $this->conexion()->prepare($sql);
        $consulta->execute([$idElemento]);
        $elemento = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($elemento === false) {
            return null;
        }

        return $elemento;
    }

    /** Comprueba si existe una fila con ese id en la tabla indicada. */
    private function existeRegistro(string $tabla, string $columnaId, int $id): bool
    {
        $sql = "SELECT COUNT(*) FROM $tabla WHERE $columnaId = ?";
        $consulta = $this->conexion()->prepare($sql);
        $consulta->execute([$id]);
        $cantidad = (int) $consulta->fetchColumn();

        return $cantidad > 0;
    }

    /** Quita espacios alrededor; si queda vacío o es null, devuelve null. */
    private function textoONulo(?string $texto): ?string
    {
        if ($texto === null) {
            return null;
        }

        $texto = trim($texto);
        if ($texto === '') {
            return null;
        }

        return $texto;
    }

    /**
     * Comprueba las reglas de los datos de un elemento; lanza DomainException con un mensaje comprensible si alguna falla.
     * REGLA: descripción obligatoria, categoría existente y fecha de alta válida y no futura.
     * REGLA: en el alta ($esAlta), además, ubicación existente y estado dentro de self::ESTADOS.
     */
    private function validarDatosElemento(array $datosElemento, bool $esAlta): void
    {
        // TODO 22: comprobar cada regla y lanzar DomainException en la primera que no se cumpla.
        if (trim($datosElemento['descripcion_elemento'] ?? '') === '') {
            throw new DomainException('La descripción es obligatoria.');
        }

        if (!$this->existeRegistro('categorias', 'id_categoria', (int) ($datosElemento['id_categoria'] ?? 0))) {
            throw new DomainException('La categoría no existe.');
        }

        $fechaTexto = trim($datosElemento['fecha_alta'] ?? '');
        $fecha = DateTimeImmutable::createFromFormat('Y-m-d', $fechaTexto);
        if ($fecha === false || $fecha->format('Y-m-d') !== $fechaTexto) {
            throw new DomainException('La fecha de alta no es válida.');
        }
        if ($fecha->format('Y-m-d') > date('Y-m-d')) {
            throw new DomainException('La fecha de alta no puede ser futura.');
        }

        if ($esAlta) {
            if (!$this->existeRegistro('ubicaciones', 'id_ubicacion', (int) ($datosElemento['id_ubicacion'] ?? 0))) {
                throw new DomainException('La ubicación no existe.');
            }
            if (!in_array($datosElemento['estado'] ?? '', self::ESTADOS, true)) {
                throw new DomainException('El estado inicial no es válido.');
            }
        }
    }

    /**
     * Da de alta un elemento.
     * REGLA: los datos tienen que ser válidos (validarDatosElemento).
     * REGLA: en UNA transacción, insertar el elemento y la primera fila de los dos históricos
     *        (ubicación de origen y estado anterior vacíos).
     *
     * @return int id del elemento creado
     */
    public function crearElemento(array $datosElemento, int $idUsuario): int
    {
        // TODO 23: validar datos, transacción: INSERT en elementos + primera fila de historial_ubicaciones y de historial_estados; devolver el id.
        $this->validarDatosElemento($datosElemento, true);

        $conexion = $this->conexion();
        $conexion->beginTransaction();

        try {
            $sql = 'INSERT INTO elementos
                    (id_categoria, id_ubicacion, descripcion_elemento, marca, modelo, numero_serie, caracteristicas, notas_acceso, estado, fecha_alta)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                (int) $datosElemento['id_categoria'],
                (int) $datosElemento['id_ubicacion'],
                trim($datosElemento['descripcion_elemento']),
                $this->textoONulo($datosElemento['marca'] ?? null),
                $this->textoONulo($datosElemento['modelo'] ?? null),
                $this->textoONulo($datosElemento['numero_serie'] ?? null),
                $this->textoONulo($datosElemento['caracteristicas'] ?? null),
                $this->textoONulo($datosElemento['notas_acceso'] ?? null),
                $datosElemento['estado'],
                trim($datosElemento['fecha_alta']),
            ]);

            $idElemento = (int) $conexion->lastInsertId();

            $sqlUbicacion = 'INSERT INTO historial_ubicaciones
                             (id_elemento, id_ubicacion_origen, id_ubicacion_destino, id_usuario, motivo_cambio_ubicacion)
                             VALUES (?, NULL, ?, ?, ?)';
            $consultaUbicacion = $conexion->prepare($sqlUbicacion);
            $consultaUbicacion->execute([
                $idElemento,
                (int) $datosElemento['id_ubicacion'],
                $idUsuario,
                'Alta inicial',
            ]);

            $sqlEstado = 'INSERT INTO historial_estados
                          (id_elemento, estado_anterior, estado_nuevo, id_usuario, motivo_cambio_estado)
                          VALUES (?, NULL, ?, ?, ?)';
            $consultaEstado = $conexion->prepare($sqlEstado);
            $consultaEstado->execute([
                $idElemento,
                $datosElemento['estado'],
                $idUsuario,
                'Alta inicial',
            ]);

            $conexion->commit();
            return $idElemento;
        } catch (Throwable $error) {
            $conexion->rollBack();
            throw $error;
        }
    }

    /** Modifica los datos de un elemento (NO su ubicación ni su estado: tienen sus propios métodos). */
    public function actualizarElemento(int $idElemento, array $datosElemento): void
    {
        // TODO 24: validar datos y UPDATE de los campos del elemento (sin ubicación ni estado).
        if (!$this->existeRegistro('elementos', 'id_elemento', $idElemento)) {
            throw new DomainException('El elemento no existe.');
        }

        $this->validarDatosElemento($datosElemento, false);

        $sql = 'UPDATE elementos
                SET id_categoria = ?, descripcion_elemento = ?, marca = ?, modelo = ?,
                    numero_serie = ?, caracteristicas = ?, notas_acceso = ?, fecha_alta = ?
                WHERE id_elemento = ?';
        $consulta = $this->conexion()->prepare($sql);
        $consulta->execute([
            (int) $datosElemento['id_categoria'],
            trim($datosElemento['descripcion_elemento']),
            $this->textoONulo($datosElemento['marca'] ?? null),
            $this->textoONulo($datosElemento['modelo'] ?? null),
            $this->textoONulo($datosElemento['numero_serie'] ?? null),
            $this->textoONulo($datosElemento['caracteristicas'] ?? null),
            $this->textoONulo($datosElemento['notas_acceso'] ?? null),
            trim($datosElemento['fecha_alta']),
            $idElemento,
        ]);
    }

    /** REGLA: actualizar `elementos` e insertar en historial_ubicaciones dentro de UNA transacción. */
    public function cambiarUbicacionElemento(int $idElemento, int $idUbicacion, ?string $motivo, int $idUsuario): void
    {
        // TODO 25: transacción: UPDATE de elementos + INSERT en historial_ubicaciones.
        if (!$this->existeRegistro('ubicaciones', 'id_ubicacion', $idUbicacion)) {
            throw new DomainException('La ubicación no existe.');
        }

        $conexion = $this->conexion();
        $conexion->beginTransaction();

        try {
            $consultaActual = $conexion->prepare('SELECT id_ubicacion FROM elementos WHERE id_elemento = ?');
            $consultaActual->execute([$idElemento]);
            $idUbicacionOrigen = $consultaActual->fetchColumn();

            if ($idUbicacionOrigen === false) {
                throw new DomainException('El elemento no existe.');
            }
            $idUbicacionOrigen = (int) $idUbicacionOrigen;

            if ($idUbicacionOrigen === $idUbicacion) {
                throw new DomainException('La nueva ubicación tiene que ser distinta de la actual.');
            }

            $consultaUpdate = $conexion->prepare('UPDATE elementos SET id_ubicacion = ? WHERE id_elemento = ?');
            $consultaUpdate->execute([$idUbicacion, $idElemento]);

            $sqlHistorial = 'INSERT INTO historial_ubicaciones
                             (id_elemento, id_ubicacion_origen, id_ubicacion_destino, id_usuario, motivo_cambio_ubicacion)
                             VALUES (?, ?, ?, ?, ?)';
            $consultaHistorial = $conexion->prepare($sqlHistorial);
            $consultaHistorial->execute([
                $idElemento,
                $idUbicacionOrigen,
                $idUbicacion,
                $idUsuario,
                $this->textoONulo($motivo),
            ]);

            $conexion->commit();
        } catch (Throwable $error) {
            $conexion->rollBack();
            throw $error;
        }
    }

    /**
     * REGLA: actualizar `elementos` e insertar en historial_estados dentro de UNA transacción.
     * REGLA: el estado tiene que estar en self::ESTADOS y el motivo es obligatorio.
     */
    public function cambiarEstadoElemento(int $idElemento, string $estadoNuevo, string $motivo, int $idUsuario): void
    {
        // TODO 26: validar estado y motivo; transacción: UPDATE de elementos + INSERT en historial_estados.
        if (!in_array($estadoNuevo, self::ESTADOS, true)) {
            throw new DomainException('El estado no es válido.');
        }

        $motivo = trim($motivo);
        if ($motivo === '') {
            throw new DomainException('El motivo es obligatorio.');
        }

        $conexion = $this->conexion();
        $conexion->beginTransaction();

        try {
            $consultaActual = $conexion->prepare('SELECT estado FROM elementos WHERE id_elemento = ?');
            $consultaActual->execute([$idElemento]);
            $estadoAnterior = $consultaActual->fetchColumn();

            if ($estadoAnterior === false) {
                throw new DomainException('El elemento no existe.');
            }

            if ($estadoAnterior === $estadoNuevo) {
                throw new DomainException('El nuevo estado tiene que ser distinto del actual.');
            }

            $consultaUpdate = $conexion->prepare('UPDATE elementos SET estado = ? WHERE id_elemento = ?');
            $consultaUpdate->execute([$estadoNuevo, $idElemento]);

            $sqlHistorial = 'INSERT INTO historial_estados
                             (id_elemento, estado_anterior, estado_nuevo, id_usuario, motivo_cambio_estado)
                             VALUES (?, ?, ?, ?, ?)';
            $consultaHistorial = $conexion->prepare($sqlHistorial);
            $consultaHistorial->execute([
                $idElemento,
                $estadoAnterior,
                $estadoNuevo,
                $idUsuario,
                $motivo,
            ]);

            $conexion->commit();
        } catch (Throwable $error) {
            $conexion->rollBack();
            throw $error;
        }
    }

    /** Cambios de ubicación del elemento, del más reciente al más antiguo. Claves: fecha_cambio_ubicacion, origen, destino, usuario, motivo_cambio_ubicacion. */
    public function historialUbicacionesElemento(int $idElemento): array
    {
        // TODO 27: SELECT de historial_ubicaciones del elemento, más reciente primero.
        return [];
    }

    /** Cambios de estado del elemento, del más reciente al más antiguo. Claves: fecha_cambio_estado, estado_anterior, estado_nuevo, usuario, motivo_cambio_estado. */
    public function historialEstadosElemento(int $idElemento): array
    {
        // TODO 28: SELECT de historial_estados del elemento, más reciente primero.
        return [];
    }

    /** Cifras del panel de inicio (COUNT agrupando por estado). */
    public function resumenElementos(): array
    {
        // TODO 29: COUNT agrupado por estado.
        return ['total' => 0, 'disponibles' => 0, 'pendientes_retirada' => 0, 'deslocalizados' => 0];
    }

    /** Número de elementos de cada categoría. Claves de cada fila: categoria (nombre) y cantidad. */
    public function contarElementosPorCategoria(): array
    {
        // TODO 30: COUNT con GROUP BY categoría.
        return [];
    }

    /**
     * Los últimos cambios de ubicación y de estado, mezclados y ordenados por fecha.
     * Claves de cada fila: tipo ('ubicacion' o 'estado'), fecha, id_elemento, descripcion_elemento y texto
     * (p. ej. «de Almacén a Aula 1» o «de Alta a Baja»; los estados con su nombre legible).
     */
    public function ultimosMovimientosElementos(int $cantidad): array
    {
        // TODO 31: UNION de los dos históricos, ORDER BY fecha DESC y LIMIT $cantidad.
        return [];
    }
}