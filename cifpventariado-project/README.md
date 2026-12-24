# Práctica UT5 · Inventario CIFP — proyecto MVC en PHP

Punto de partida para el alumnado. **Sin datos de ejemplo y sin lógica de negocio**: las vistas tienen el HTML y los estilos definitivos, y cada sitio donde hay que escribir PHP está marcado con un comentario `TODO`.

## Cómo ejecutarlo

Requisitos: PHP 8.5.13 recomendado (mínimo 8.4.28 u 8.3.37) con `pdo_mysql`, y MySQL 8 o MariaDB 10.4+.

```
# ajusta usuario y clave en app/config/config.php
mysql -u root -p < ../db/schema.sql
mysql -u root -p < ../db/seed.sql
php -S localhost:8000 -t public
```

Abrir http://localhost:8000. Sin implementar nada ya se puede navegar por las pantallas (se ven vacías).

## Estructura (MVC)

```
public/            ← lo único accesible desde el navegador
  index.php        ← punto de entrada único
  css/ img/ js/    ← estilos, logo y JavaScript de cliente
app/
  config/          ← config.php (constantes BD_* con los datos de conexión)
  core/            ← ya hecho: Router, Controller, Database, Modelo, helpers. Auth está por hacer
  controllers/     ← POR HACER: recogen la petición, llaman a los modelos y eligen la vista
  models/          ← POR HACER: acceso a datos con PDO y reglas de negocio
  views/           ← plantillas «…View.php», HTML con comentarios TODO donde hay que generar contenido
```

## Trabajo con objetos

No hay métodos estáticos. `public/index.php` crea la base de datos y el enrutador; el enrutador crea el controlador, y cada controlador crea en su constructor los modelos que usa:

```php
public function __construct(Database $baseDatos)
{
    parent::__construct($baseDatos);
    $this->modeloElemento = new ElementoModel($baseDatos);
}

public function ver(): void
{
    $this->autenticacion->requerirSesion();
    $elemento = $this->modeloElemento->buscarElemento($idElemento);
    $this->render('elementos/fichaView', ['elemento' => $elemento]);
}
```

Dentro de un modelo, la conexión PDO se pide con `$this->conexion()`; no se abre hasta que se usa. Las listas fijas, como `ElementoModel::ESTADOS`, son constantes de clase.

## Rutas

Todas son `index.php?controlador=…&accion=…`

| Controlador | Acciones | Vista |
|---|---|---|
| `inicio` | `index` | `inicio/indexView` |
| `auth` | `acceder` (GET y POST), `salir` | `auth/loginView` |
| `elementos` | `listar`, `ver&id_elemento=N`, `crear`, `editar&id_elemento=N` | `elementos/listadoView`, `fichaView`, `formularioView` |
| `elementos` | `guardar`, `cambiarUbicacion`, `cambiarEstado` (POST) | redirigen |
| `admin` | `catalogo&seccion=categorias\|ubicaciones\|usuarios` | `admin/catalogoView` |
| `admin` | `guardar`, `borrar`, `activar` (POST) | redirigen |

## Qué hay que hacer

Localiza los huecos con `grep -rn "TODO" app`.

Orden sugerido: 1) `CategoriaModel` y `UbicacionModel` con su administración → 2) listado → 3) ficha → 4) alta y edición → 5) cambios de ubicación y de estado (transacciones) → 6) panel de inicio → 7) usuarios → 8) `Auth` y `UsuarioModel` (acceso, roles y CSRF).

Las reglas de negocio están descritas en cada modelo y en `../docs/requisitos.md`.
