# FREEZY — tienda de hielo

Sitio web cuyas páginas son servidas por Laravel, con catálogo y carrito manejados por el frontend. La aplicación no requiere ni consulta una base de datos. El carrito se guarda únicamente en el almacenamiento local del navegador (`localStorage`).

> El formulario arma un pedido en el navegador, pero no lo envía a FREEZY ni lo guarda en un servidor. Para recibir pedidos se necesitaría integrar un canal externo, como WhatsApp, o volver a incorporar un backend.

## Requisitos

- PHP 8.2 o superior.
- Composer 2.
- Node.js y npm para compilar Bootstrap y los estilos.

## Instalación en Windows

Desde PowerShell, en la carpeta del proyecto:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm.cmd install
npm.cmd run build
php artisan serve
```

Abre http://127.0.0.1:8000. No ejecutes migraciones ni necesitas configurar SQLite u otro motor de base de datos.

Si ya existe un archivo `.env`, conserva su configuración y asegúrate de usar `SESSION_DRIVER=file`, `CACHE_STORE=file` y `QUEUE_CONNECTION=sync`.

## Páginas

- `/` — Inicio.
- `/productos` — Catálogo.
- `/nosotros` — Información de FREEZY.
- `/contacto` — Información de contacto.
- `/pedido` — Carrito y formulario local.

El catálogo está definido en `resources/js/app.js`; edita allí los nombres, descripciones, precios y presentaciones. Los productos y el carrito funcionan en el navegador, sin solicitudes a una API.

## Pruebas

```powershell
php artisan test
```

## Fotografías

Las imágenes locales son ilustrativas, no fotos oficiales de los productos FREEZY:

- [Cubos de hielo en agua](https://commons.wikimedia.org/wiki/File:Ice_cubes_on_water.jpg), Cleiton Andrade, CC0.
- [Cubos de hielo en un vaso](https://commons.wikimedia.org/wiki/File:Ice_cubes_in_a_glass.jpg), Nattu, CC BY 2.0.
