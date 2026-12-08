# FREEZY — Tienda web de hielo

Plantilla full stack para una empresa de venta de hielo. Incluye frontend responsive, API REST con Node.js/Express y base de datos SQLite.

## Requisitos
- Node.js 18 o superior
- npm

## Ejecutar en Windows
1. Descomprime el proyecto.
2. Abre la carpeta en Visual Studio Code.
3. Abre la terminal dentro de la carpeta del proyecto.
4. Instala las dependencias:

   ```bash
   npm install
   ```

5. Inicia el servidor:

   ```bash
   npm start
   ```

6. Abre en el navegador: http://localhost:3000

La base de datos `data/hielos.db` se crea automáticamente al iniciar el servidor, junto con tres productos de ejemplo.

## Estructura
```text
freezy-hielos-web/
├── data/                 # SQLite (se genera automáticamente)
├── public/
│   ├── index.html        # Páginas/secciones y navegación
│   ├── styles.css        # Diseño responsive
│   └── app.js            # Interacción con la API
├── server.js             # Backend y endpoints REST
├── package.json
└── README.md
```

## API
- `GET /api/health` — estado del servidor y base de datos.
- `GET /api/products` — lista de productos activos.
- `POST /api/orders` — registra un pedido y sus detalles.

Ejemplo de cuerpo para `POST /api/orders`:
```json
{
  "customer": {
    "name": "Cliente de ejemplo",
    "phone": "70000000",
    "address": "Zona, calle y referencia",
    "notes": "Entregar por la tarde"
  },
  "items": [
    { "productId": 1, "quantity": 2 }
  ]
}
```

## Personalización antes de publicar
- Cambia el nombre FREEZY, textos, datos de contacto y productos.
- Ajusta precios, presentaciones y descripciones.
- Configura un proveedor de hosting y una base de datos adecuada para producción.
- Añade autenticación y un panel administrativo si necesitas gestionar productos y pedidos desde la web.
- Configura HTTPS, validación adicional, copias de seguridad y políticas de privacidad antes de usar datos reales.

Esta es una base funcional para desarrollo local; no incluye pasarela de pagos ni panel administrativo.
