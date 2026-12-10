<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Producto;

interface ProductoRepositoryInterface {
    
    public function listar(): array;

    public function buscarPorId(int $id): ?Producto;

    public function guardar(Producto $producto): void;

    public function eliminar(int $id): bool;
}
