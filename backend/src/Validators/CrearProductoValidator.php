<?php

declare(strict_types=1);

namespace App\Validators;

class CrearProductoValidator {
    private const NOMBRE_MAX = 255;
    private const PRECIO_MAX = 99999999.99; 

    public function validar(array $datos): array {
        $errores = [
            'nombre'      => $this->validarNombre($datos['nombre'] ?? null),
            'descripcion' => $this->validarDescripcion($datos['descripcion'] ?? null),
            'precio'      => $this->validarPrecio($datos['precio'] ?? null),
        ];

        return array_filter($errores, fn (?string $error) => $error !== null);
    }

    private function validarNombre(mixed $nombre): ?string {
        if (!is_string($nombre) || trim($nombre) === '') {
            return 'El nombre es obligatorio.';
        }
        if (mb_strlen(trim($nombre)) > self::NOMBRE_MAX) {
            return 'El nombre no puede superar los ' . self::NOMBRE_MAX . ' caracteres.';
        }
        return null;
    }

    private function validarDescripcion(mixed $descripcion): ?string {
        if ($descripcion !== null && !is_string($descripcion)) {
            return 'La descripción debe ser un texto.';
        }
        return null;
    }

    private function validarPrecio(mixed $precio): ?string {
        if ($precio === null || $precio === '') {
            return 'El precio es obligatorio.';
        }
        if (!is_int($precio) && !is_float($precio) && !(is_string($precio) && is_numeric($precio))) {
            return 'El precio debe ser un número.';
        }

        $valor = (float) $precio;

        if ($valor < 0) {
            return 'El precio no puede ser negativo.';
        }
        if (round($valor, 2) != $valor) {
            return 'El precio puede tener como máximo 2 decimales.';
        }
        if ($valor > self::PRECIO_MAX) {
            return 'El precio no puede superar 99.999.999,99.';
        }
        return null;
    }
}
