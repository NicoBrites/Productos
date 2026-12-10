<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Producto;
use PDO;

class ProductoRepository implements ProductoRepositoryInterface {
    private const COLUMNAS = 'id, nombre, descripcion, precio, created_at, updated_at';

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar(): array {
        $stmt = $this->pdo->query('SELECT ' . self::COLUMNAS . ' FROM productos ORDER BY id');

        return array_map(fn (array $fila) => $this->aEntidad($fila), $stmt->fetchAll());
    }

    public function buscarPorId(int $id): ?Producto {
        $stmt = $this->pdo->prepare('SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $fila = $stmt->fetch();

        return $fila ? $this->aEntidad($fila) : null;
    }

    public function guardar(Producto $producto): void {
        if ($producto->getId() === null) {
            // Insertar nuevo
            $stmt = $this->pdo->prepare(
                'INSERT INTO productos (nombre, descripcion, precio) VALUES (:nombre, :descripcion, :precio)'
            );
            $stmt->execute([
                'nombre'      => $producto->getNombre(),
                'descripcion' => $producto->getDescripcion(),
                'precio'      => $producto->getPrecio(),
            ]);
            $producto->setId((int) $this->pdo->lastInsertId());
        } else {
            // Actualizar existente
            $stmt = $this->pdo->prepare(
                'UPDATE productos SET nombre = :nombre, descripcion = :descripcion, precio = :precio WHERE id = :id'
            );
            $stmt->execute([
                'id'          => $producto->getId(),
                'nombre'      => $producto->getNombre(),
                'descripcion' => $producto->getDescripcion(),
                'precio'      => $producto->getPrecio(),
            ]);
        }
    }

    public function eliminar(int $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM productos WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    // Reconstruye la entidad a partir de una fila de la base
    private function aEntidad(array $fila): Producto {
        return new Producto(
            $fila['nombre'],
            (string) $fila['precio'],
            $fila['descripcion'],
            (int) $fila['id'],
            (string) $fila['created_at'],
            (string) $fila['updated_at']
        );
    }
}
