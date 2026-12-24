<?php
declare(strict_types=1);

// Carga automática de clases: ElementoModel → app/models/ElementoModel.php, ElementosController → app/controllers/..., etc.
spl_autoload_register(function (string $nombreClase): void {
    foreach (['core', 'controllers', 'models'] as $carpeta) {
        $archivo = RAIZ . '/app/' . $carpeta . '/' . $nombreClase . '.php';
        if (is_file($archivo)) {
            require $archivo;
            return;
        }
    }
});
