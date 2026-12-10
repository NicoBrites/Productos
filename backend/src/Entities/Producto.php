<?php

declare(strict_types=1);

namespace App\Entities;

class Producto {
    private ?int $id;
    private string $nombre;
    private ?string $descripcion;
    private string $precio; 
    private ?string $createdAt; 
    private ?string $updatedAt;

    public function __construct(
        string $nombre,
        string $precio,
        ?string $descripcion = null,
        ?int $id = null,
        ?string $createdAt = null,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    // Getters
    public function getId(): ?int {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getDescripcion(): ?string {
        return $this->descripcion;
    }

    public function getPrecio(): string {
        return $this->precio;
    }

    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    // Setters 
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function setDescripcion(?string $descripcion): void {
        $this->descripcion = $descripcion;
    }

    public function setPrecio(string $precio): void {
        $this->precio = $precio;
    }
}
