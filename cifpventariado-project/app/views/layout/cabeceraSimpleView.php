<?php
/* PLANTILLA COMÚN — cabecera sin menú (pantalla de acceso). Variable: $titulo. */
$titulo = $titulo ?? 'Acceso';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapar($titulo) ?> · Inventario CIFP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="css/cifp.css" rel="stylesheet">
</head>
<body>
  <header class="cifp-header"><div class="container py-2"><a href="index.php"><img src="img/logo.png" alt="CIFP Nº 1 Cuenca" height="56"></a></div></header>
  <main id="contenido" class="container py-5">
