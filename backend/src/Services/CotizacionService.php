<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

class CotizacionService {
    private float $precioUsd;

    public function __construct(mixed $precioUsd) {
        if (!is_numeric($precioUsd) || (float) $precioUsd <= 0) {
            throw new RuntimeException('PRECIO_USD tiene que ser un número mayor a 0 (ej. 1200.50).');
        }
        $this->precioUsd = (float) $precioUsd;
    }

    public function aDolares(string $precioArs): float {
        return round((float) $precioArs / $this->precioUsd, 2);
    }
}
