<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Entities\Producto;
use App\Services\CotizacionService;
use App\Services\ProductoService;
use App\Validators\CrearProductoValidator;

class ProductoController {
    private CrearProductoValidator $validator;
    private ProductoService $service;
    private CotizacionService $cotizacion;

    public function __construct(
        CrearProductoValidator $validator,
        ProductoService $service,
        CotizacionService $cotizacion
    ) {
        $this->validator = $validator;
        $this->service = $service;
        $this->cotizacion = $cotizacion;
    }

    // GET /productos
    public function listar(): void {
        $productos = array_map(fn (Producto $p) => $this->aArray($p), $this->service->listar());
        Response::json(200, ['data' => $productos]);
    }

    // GET /productos/{id}
    public function obtener(string $id): void {
        $idValido = $this->parsearId($id);
        if ($idValido === null) return;

        $producto = $this->service->obtener($idValido);
        if ($producto === null) {
            $this->noEncontrado($idValido);
            return;
        }

        Response::json(200, ['data' => $this->aArray($producto)]);
    }

    // POST /productos
    public function crear(Request $request): void {
        $datos = $this->leerJsonValido($request);
        if ($datos === null) return;

        $producto = $this->service->crear($datos);
        Response::json(201, ['data' => $this->aArray($producto)]);
    }

    // PUT /productos/{id}
    public function actualizar(string $id, Request $request): void {
        $idValido = $this->parsearId($id);
        if ($idValido === null) return;

        $datos = $this->leerJsonValido($request);
        if ($datos === null) return;

        $producto = $this->service->actualizar($idValido, $datos);
        if ($producto === null) {
            $this->noEncontrado($idValido);
            return;
        }

        Response::json(200, ['data' => $this->aArray($producto)]);
    }

    // DELETE /productos/{id}
    public function eliminar(string $id): void {
        $idValido = $this->parsearId($id);
        if ($idValido === null) return;

        if (!$this->service->eliminar($idValido)) {
            $this->noEncontrado($idValido);
            return;
        }

        Response::json(204);
    }

    private function leerJsonValido(Request $request): ?array {
        $datos = $request->json();

        if ($datos === null) {
            Response::error(400, 'El cuerpo de la petición debe ser un JSON válido.');
            return null;
        }

        $errores = $this->validator->validar($datos);
        if (!empty($errores)) {
            Response::json(422, ['error' => 'Los datos enviados no son válidos.', 'errors' => $errores]);
            return null;
        }

        return $datos;
    }

    private function parsearId(string $id): ?int {
        if (!ctype_digit($id) || (int) $id < 1) {
            Response::error(400, 'El id debe ser un entero positivo.');
            return null;
        }
        return (int) $id;
    }

    private function noEncontrado(int $id): void {
        Response::error(404, "No existe un producto con id $id.");
    }

    private function aArray(Producto $producto): array {
        return [
            'id'          => $producto->getId(),
            'nombre'      => $producto->getNombre(),
            'descripcion' => $producto->getDescripcion(),
            'precio'      => $producto->getPrecio(),
            'precio_usd'  => $this->cotizacion->aDolares($producto->getPrecio()),
            'created_at'  => $producto->getCreatedAt(),
            'updated_at'  => $producto->getUpdatedAt(),
        ];
    }
}
