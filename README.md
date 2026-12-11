# Productos

ABM de productos con una API REST en PHP y un frontend en HTML, CSS y JavaScript.

- `backend/`: API en PHP 8.3 + MySQL 8.4, corre con Docker. Ver [backend/README.md](backend/README.md).
- `frontend/`: página con la tabla de productos. Ver [frontend/README.md](frontend/README.md).

## Cómo levantarlo

Hace falta tener Docker instalado.

```bash
cd backend
cp .env.example .env
docker compose up -d --build
```

La API queda en `http://localhost:8080`. Después abrir `frontend/index.html` en el navegador.
