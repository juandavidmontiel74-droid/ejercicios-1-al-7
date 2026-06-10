<?php
// ============================================================
// EJERCICIO 2 — Arquitectura en Capas (N-Tier)
// Capa de Presentación: ProductController
// ============================================================

namespace Layered\Presentation;

use Layered\Application\CreateProductUseCase;
use Layered\Infrastructure\ProductRepository;

class ProductController
{
    /**
     * Recibe los datos del request y delega al use case.
     * Devuelve un array listo para serializar a JSON.
     *
     * @param array{id: int, name: string, price: float} $data
     */
    public function store(array $data): array
    {
        $useCase = new CreateProductUseCase(new ProductRepository());

        $product = $useCase->execute(
            (int)   $data['id'],
                    $data['name'],
            (float) $data['price']
        );

        return [
            'id'    => $product->id,
            'name'  => $product->name,
            'price' => $product->price,
        ];
    }
}
