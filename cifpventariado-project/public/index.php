<?php
declare(strict_types=1);

/*
 * Punto de entrada único (front controller).
 * Todas las peticiones pasan por aquí:  index.php?controlador=<nombre>&accion=<método>
 * Ejemplos:  index.php                                          → InicioController::index()
 *            index.php?controlador=elementos&accion=listar      → ElementosController::listar()
 *            index.php?controlador=elementos&accion=ver&id=16   → ElementosController::ver()
 */

define('RAIZ', dirname(__DIR__));

require RAIZ . '/app/core/autoload.php';
require RAIZ . '/app/core/helpers.php';
require RAIZ . '/app/config/config.php';

session_start();

$baseDatos = new Database();
$enrutador = new Router($baseDatos);
$enrutador->despachar($_GET);
