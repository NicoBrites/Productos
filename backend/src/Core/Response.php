<?php

declare(strict_types=1);

namespace App\Core;

// Envía las respuestas JSON de la API
class Response {
    public static function json(int $status, ?array $cuerpo = null): void {
        http_response_code($status);
        if ($cuerpo !== null) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($cuerpo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
    }

    public static function error(int $status, string $mensaje): void {
        self::json($status, ['error' => $mensaje]);
    }
}
