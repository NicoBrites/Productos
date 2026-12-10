<?php

declare(strict_types=1);

namespace App\Services;

use App\Entities\Producto;
use App\Repositories\ProductoRepositoryInterface;

class ProductoService {
    private ProductoRepositoryInterface $repository;

    public function __construct(ProductoRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function listar(): array {
        return $this->repository->listar();
    }

    public function obtener(int $id): ?Producto {
        return $this->repository->buscarPorId($id);
    }

    public function crear(array $datos): Producto {
        $producto = new Producto(
            trim($datos['nombre']),
            $this->formatearPrecio($datos['precio']),
            $this->limpiarDescripcion($datos['descripcion'] ?? null)
        );
        $this->repository->guardar($producto);

        return $this->repository->buscarPorId($producto->getId());
    }

    public function actualizar(int $id, array $datos): ?Producto {
        $producto = $this->repository->buscarPorId($id);
        if ($producto === null) {
            return null;
        }

        $producto->setNombre(trim($datos['nombre']));
        $producto->setPrecio($this->formatearPrecio($datos['precio']));
        $producto->setDescripcion($this->limpiarDescripcion($datos['descripcion'] ?? null));
        $this->repository->guardar($producto);

        return $this->repository->buscarPorId($id);
    }

    public function eliminar(int $id): bool {
        return $this->repository->eliminar($id);
    }

    private function formatearPrecio(int|float|string $precio): string {
        return number_format((float) $precio, 2, '.', '');
    }

    private function limpiarDescripcion(?string $descripcion): ?string {
        $descripcion = $descripcion === null ? null : trim($descripcion);
        return $descripcion === '' ? null : $descripcion;
    }
}
