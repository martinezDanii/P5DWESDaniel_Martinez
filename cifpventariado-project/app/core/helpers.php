<?php
declare(strict_types=1);

/** Escapa un valor para imprimirlo en HTML. Úsalo SIEMPRE al mostrar datos:  <?= escapar($elemento['descripcion_elemento']) ?> */
function escapar(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Construye una URL interna:  url('elementos', 'ver', ['id_elemento' => 16])  →  index.php?controlador=elementos&accion=ver&id_elemento=16 */
function url(string $controlador, string $accion = 'index', array $parametros = []): string
{
    return 'index.php?' . http_build_query(['controlador' => $controlador, 'accion' => $accion] + $parametros);
}
