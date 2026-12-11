const API_URL = 'http://localhost:8080';

async function listarProductos() {
    return leerRespuesta(await llamar('/productos'));
}

async function crearProducto(producto) {
    return leerRespuesta(await llamar('/productos', 'POST', producto));
}

async function actualizarProducto(id, producto) {
    return leerRespuesta(await llamar(`/productos/${id}`, 'PUT', producto));
}

async function eliminarProducto(id) {
    return leerRespuesta(await llamar(`/productos/${id}`, 'DELETE'));
}

async function llamar(ruta, metodo = 'GET', body) {
    try {
        return await fetch(API_URL + ruta, {
            method: metodo,
            headers: { 'Content-Type': 'application/json' },
            body: body ? JSON.stringify(body) : undefined,
        });
    } catch (error) {
        throw new Error('No se pudo conectar con el servidor.');
    }
}

// Devuelve data o lanza un error con el mensaje de la API
async function leerRespuesta(respuesta) {
    if (respuesta.status === 204) return null;

    const json = await respuesta.json();
    if (!respuesta.ok) {
        const detalles = json.errors ? Object.values(json.errors).join(' ') : '';
        throw new Error(detalles || json.error);
    }
    return json.data;
}
