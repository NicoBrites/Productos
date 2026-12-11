# Backend

API REST en PHP 8.3 con MySQL 8.4 para el ABM de productos.

## Levantar el proyecto

Se necesita Docker con Docker Compose. Desde la carpeta `backend/`:

```bash
cp .env.example .env
docker compose up -d --build
```

La primera vez se crea la tabla `productos` y se cargan algunos productos de ejemplo (scripts en `database/init/`). La API queda en `http://localhost:8080`.

Para apagarlo: `docker compose down` (con `-v` se borra también la base).

## Variables de entorno

Están en `.env.example`:

- `APP_PORT`: puerto de la API (8080 por defecto)
- `PRECIO_USD`: cotización del dólar en pesos
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: conexión a MySQL

### PRECIO_USD

Los precios se guardan en pesos. En cada respuesta la API agrega el campo `precio_usd`, que se calcula como `precio / PRECIO_USD` redondeado a 2 decimales. Por ejemplo, con `PRECIO_USD=1200` un producto de $4500.50 da 3.75 dólares.

Para cambiar la cotización se edita el `.env` y se vuelve a correr `docker compose up -d`. Tiene que ser un número mayor a 0; si no, la API devuelve error 500.

## Endpoints

- `GET /productos`: lista todos
- `GET /productos/{id}`: trae un producto
- `POST /productos`: crea un producto (201)
- `PUT /productos/{id}`: actualiza un producto
- `DELETE /productos/{id}`: elimina un producto (204)

POST y PUT reciben un JSON con `nombre` (obligatorio), `precio` (obligatorio, en pesos) y `descripcion` (opcional).

Ejemplos:

```bash
curl http://localhost:8080/productos

curl -X POST http://localhost:8080/productos -H "Content-Type: application/json" -d '{"nombre": "Yerba Mate 500g", "descripcion": "Con palo", "precio": 4500.50}'

curl -X PUT http://localhost:8080/productos/1 -H "Content-Type: application/json" -d '{"nombre": "Yerba Mate 500g", "precio": 4800}'

curl -X DELETE http://localhost:8080/productos/1
```

Respuesta de `GET /productos/1`:

```json
{
  "data": {
    "id": 1,
    "nombre": "Yerba Mate 1kg",
    "descripcion": "Yerba mate elaborada con palo.",
    "precio": "4500.50",
    "precio_usd": 3.75,
    "created_at": "2026-12-10 21:56:05",
    "updated_at": "2026-12-10 21:56:05"
  }
}
```

Los errores devuelven `{"error": "mensaje"}` con el código que corresponda (400, 404, 405 o 500). Si falla la validación se devuelve 422 con el detalle por campo:

```json
{
  "error": "Los datos enviados no son válidos.",
  "errors": {
    "nombre": "El nombre es obligatorio."
  }
}
```
