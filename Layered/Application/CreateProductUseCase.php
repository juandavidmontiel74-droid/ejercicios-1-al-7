<?php
// ============================================================
// EJERCICIO 2 — Arquitectura en Capas (N-Tier)
// Capa de Aplicación: CreateProductUseCase
// ============================================================

namespace Layered\Application;

use Layered\Domain\Product;
use Layered\Infrastructure\ProductRepository;
use InvalidArgumentException;

class CreateProductUseCase
{
    public function __construct(private ProductRepository $repo) {}

    public function execute(int $id, string $name, float $price): Product
    {
        if ($price <= 0) {
            throw new InvalidArgumentException('El precio debe ser mayor a 0.');
        }

        $product = new Product($id, $name, $price);
        $this->repo->save($product);

        return $product;
    }
}
