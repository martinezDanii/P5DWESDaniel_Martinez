<?php
declare(strict_types=1);

/** Panel de inicio (RF-03). HUECO PARA EL ALUMNADO. */
final class InicioController extends Controller
{
    private readonly ElementoModel $modeloElemento;

    public function __construct(Database $baseDatos)
    {
        parent::__construct($baseDatos);
        $this->modeloElemento = new ElementoModel($baseDatos);
    }

    /** GET index.php */
    public function index(): void
    {
        $this->autenticacion->requerirSesion();

        // TODO 34: pedir los datos al modelo y pasarlos a la vista (clave => variable de la vista):
        //   'resumen'             => $this->modeloElemento->resumenElementos(),
        //   'totalesPorCategoria' => $this->modeloElemento->contarElementosPorCategoria(),
        //   'movimientos'         => $this->modeloElemento->ultimosMovimientosElementos(8),
        $this->render('inicio/indexView', ['titulo' => 'Inicio', 'seccionActiva' => 'inicio']);
    }
}
