const aviso = document.getElementById('aviso');
const tabla = document.getElementById('tabla');
const modal = document.getElementById('modal');
const form = document.getElementById('form');
const formTitulo = document.getElementById('form-titulo');
const formError = document.getElementById('form-error');
const inputNombre = document.getElementById('nombre');
const inputDescripcion = document.getElementById('descripcion');
const inputPrecio = document.getElementById('precio');
const btnGuardar = document.getElementById('btn-guardar');

// null cuando se agrega uno nuevo
let idEditando = null;
let timerAviso = null;

// Avisos

function mostrarAviso(texto, tipo = 'exito') {
    aviso.textContent = texto;
    aviso.className = 'aviso aviso-' + tipo;
    aviso.style.display = 'block';

    clearTimeout(timerAviso);
    timerAviso = setTimeout(function () {
        aviso.style.display = 'none';
    }, 4000);
}

// Tabla

function formatearPrecio(precio) {
    return Number(precio).toFixed(2);
}

function crearCelda(fila, texto, clase) {
    const td = document.createElement('td');
    td.textContent = texto;
    if (clase) {
        td.className = clase;
    }
    fila.appendChild(td);
    return td;
}

function crearBoton(texto, clase, alHacerClic) {
    const boton = document.createElement('button');
    boton.type = 'button';
    boton.textContent = texto;
    boton.className = clase;
    boton.onclick = alHacerClic;
    return boton;
}

function mostrarMensaje(texto) {
    tabla.innerHTML = '';
    const fila = document.createElement('tr');
    const td = crearCelda(fila, texto, 'vacio');
    td.colSpan = 6;
    tabla.appendChild(fila);
}

function crearFila(producto) {
    const fila = document.createElement('tr');

    crearCelda(fila, producto.id);
    crearCelda(fila, producto.nombre);
    crearCelda(fila, producto.descripcion || '', 'descripcion');
    crearCelda(fila, '$ ' + formatearPrecio(producto.precio), 'num');
    crearCelda(fila, 'US$ ' + formatearPrecio(producto.precio_usd), 'num');

    const acciones = crearCelda(fila, '', 'acciones-fila');
    acciones.appendChild(crearBoton('Editar', 'btn', function () {
        abrirFormulario(producto);
    }));
    acciones.appendChild(crearBoton('Borrar', 'btn btn-peligro', function () {
        borrar(producto);
    }));

    return fila;
}

async function cargarProductos() {
    try {
        const productos = await listarProductos();

        if (productos.length === 0) {
            mostrarMensaje('No hay productos.');
            return;
        }

        tabla.innerHTML = '';
        for (let i = 0; i < productos.length; i++) {
            tabla.appendChild(crearFila(productos[i]));
        }
    } catch (e) {
        mostrarMensaje('No se pudo cargar el listado.');
        mostrarAviso(e.message, 'error');
    }
}

// Formulario

function abrirFormulario(producto) {
    form.reset();
    formError.textContent = '';

    if (producto) {
        idEditando = producto.id;
        formTitulo.textContent = 'Editar producto';
        inputNombre.value = producto.nombre;
        inputDescripcion.value = producto.descripcion || '';
        inputPrecio.value = producto.precio;
    } else {
        idEditando = null;
        formTitulo.textContent = 'Agregar producto';
    }

    modal.style.display = 'flex';
}

function cerrarFormulario() {
    modal.style.display = 'none';
}

async function guardar(evento) {
    evento.preventDefault();

    const producto = {
        nombre: inputNombre.value.trim(),
        descripcion: inputDescripcion.value.trim() || null,
        precio: Number(inputPrecio.value),
    };

    formError.textContent = '';
    btnGuardar.disabled = true;
    try {
        if (idEditando === null) {
            await crearProducto(producto);
            mostrarAviso('Producto creado correctamente.');
        } else {
            await actualizarProducto(idEditando, producto);
            mostrarAviso('Producto actualizado correctamente.');
        }
        cerrarFormulario();
        cargarProductos();
    } catch (e) {
        formError.textContent = e.message;
    }
    btnGuardar.disabled = false;
}

async function borrar(producto) {
    if (!confirm('¿Borrar "' + producto.nombre + '"?')) {
        return;
    }
    try {
        await eliminarProducto(producto.id);
        mostrarAviso('Producto eliminado.');
    } catch (e) {
        mostrarAviso(e.message, 'error');
    }
    cargarProductos();
}

// Eventos

document.getElementById('btn-agregar').onclick = function () {
    abrirFormulario(null);
};
document.getElementById('btn-cancelar').onclick = cerrarFormulario;
form.addEventListener('submit', guardar);

mostrarMensaje('Cargando...');
cargarProductos();
