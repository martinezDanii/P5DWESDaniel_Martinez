<?php
declare(strict_types=1);

/**
 * Enrutador: traduce  ?controlador=<nombre>&accion=<método>  en una llamada a un controlador.
 * Solo se admiten los controladores de la lista blanca RUTAS (nunca se crea un objeto
 * a partir de un texto que venga directamente del usuario).
 */
final class Router
{
    /** Controladores permitidos: nombre en la URL → clase */
    private const RUTAS = [
        'inicio'    => 'InicioController',
        'auth'      => 'AuthController',
        'elementos' => 'ElementosController',
        'admin'     => 'AdminController',
    ];

    public function __construct(private readonly Database $baseDatos)
    {
    }

    /** @param array $parametros normalmente $_GET */
    public function despachar(array $parametros): void 
    {
        $nombreControlador = $parametros['controlador'] ?? 'inicio';
        $accion = $parametros['accion'] ?? 'index';

        // Si por la URL llega algo que no es texto, devolvemos 404
        if (!is_string($nombreControlador) || !is_string($accion)) {
            $inicioController = new InicioController($this->baseDatos);
            $inicioController->noEncontrado();
            return;
        }

        // Comprobamos que el controlador exista en RUTAS
        if (!isset(self::RUTAS[$nombreControlador])) {
            $inicioController = new InicioController($this->baseDatos);
            $inicioController->noEncontrado();
            return;
        }

        $nombreClase = self::RUTAS[$nombreControlador];
        $controlador = new $nombreClase($this->baseDatos);

        // Primero miramos si el método existe en el controlador
        if (!method_exists($controlador, $accion)) {
            $controlador->noEncontrado();
            return;
        }

        // Comprobamos con ReflectionMethod que se pueda llamar desde la URL
        $metodo = new ReflectionMethod($controlador, $accion);

        if (!$metodo->isPublic()) {
            $controlador->noEncontrado();
            return;
        }

        if ($metodo->isConstructor()) {
            $controlador->noEncontrado();
            return;
        }

        $claseDeclarada = $metodo->getDeclaringClass();
        if ($claseDeclarada->getName() !== $nombreClase) {
            $controlador->noEncontrado();
            return;
        }

        $controlador->$accion();
    }
}
