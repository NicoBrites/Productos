# Frontend

Página hecha con HTML, CSS y JavaScript sin frameworks. Muestra los productos en una tabla y permite agregar, editar y borrar usando la API del backend.

- `index.html`: tabla y formulario
- `styles.css`: estilos
- `js/api.js`: llamadas a la API
- `js/main.js`: lógica de la tabla y el formulario

## Cómo usarlo

1. Levantar el backend (ver [backend/README.md](../backend/README.md)).
2. Abrir `index.html` en el navegador.

Si la API corre en otro puerto hay que cambiar `API_URL` en `js/api.js`.

## Funcionamiento

Al abrir la página se piden los productos con `GET /productos`. Los botones Agregar, Editar y Borrar llaman a `POST`, `PUT` y `DELETE`, y después de cada cambio se vuelve a cargar la tabla.

Si la API devuelve un error (por ejemplo un dato inválido o un producto que no existe) se muestra el mensaje en el formulario o arriba de la tabla.
