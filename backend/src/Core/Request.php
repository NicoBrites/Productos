<?php

declare(strict_types=1);

namespace App\Core;

class Request {
    private string $metodo;
    private string $uri;
    private string $body;

    public function __construct(?string $metodo = null, ?string $uri = null, ?string $body = null) {
        $this->metodo = $metodo ?? $_SERVER['REQUEST_METHOD'];
        $this->uri = $uri ?? $_SERVER['REQUEST_URI'];
        $this->body = $body ?? (string) file_get_contents('php://input');
    }

    // 'GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'
    public function metodo(): string {
        return $this->metodo;
    }

    public function segmentos(): array {
        $path = trim((string) parse_url($this->uri, PHP_URL_PATH), '/');
        return explode('/', $path);
    }

    // Body JSON como array, o null si no es un JSON válido
    public function json(): ?array {
        $datos = json_decode($this->body, true);
        return is_array($datos) ? $datos : null;
    }
}
