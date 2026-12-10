<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\ProductoRepository;
use App\Services\CotizacionService;
use App\Services\ProductoService;
use App\Validators\CrearProductoValidator;

require __DIR__ . '/../vendor/autoload.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');

$request = new Request();
$metodo = $request->metodo();

if ($metodo === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$partes = $request->segmentos();

if ($partes[0] !== 'productos' || count($partes) > 2) {
    Response::error(404, 'Ruta no encontrada.');
    exit;
}

$id = $partes[1] ?? null;

try {
    $cotizacionService = new CotizacionService((require __DIR__ . '/../config/cotizacion.php')['precio_usd']);
    $productoController = new ProductoController(
        new CrearProductoValidator(),
        new ProductoService(new ProductoRepository(Database::getConexion())),
        $cotizacionService
    );

    switch ($metodo) {
        case 'GET':
            $id === null ? $productoController->listar() : $productoController->obtener($id);
            break;

        case 'POST':
            $id === null ? $productoController->crear($request) : Response::error(405, 'Para crear usar POST /productos.');
            break;

        case 'PUT':
            $id !== null ? $productoController->actualizar($id, $request) : Response::error(405, 'Falta el id: PUT /productos/{id}.');
            break;

        case 'DELETE':
            $id !== null ? $productoController->eliminar($id) : Response::error(405, 'Falta el id: DELETE /productos/{id}.');
            break;

        default:
            Response::error(405, "Método $metodo no permitido.");
    }
} catch (Throwable $e) {
    error_log((string) $e);
    Response::error(500, 'Error interno del servidor.');
}
