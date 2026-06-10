<?php
// ============================================================
// EJERCICIO 2 — Arquitectura en Capas (N-Tier)
// Capa de Infraestructura: ProductRepository
//
// ¿Qué cambiaría si guardas en archivo en vez de DB?
// Solo esta clase. La lógica de negocio (use case) y el
// controlador no se tocan — esa es exactamente la ventaja
// de la arquitectura en capas.
// ============================================================

namespace Layered\Infrastructure;

use Layered\Domain\Product;

class ProductRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = new PDO('mysql:host=localhost;dbname=shop', 'user', 'pass');
    }

    /** @return Product[] */
    public function findAll(): array
    {
        $rows = $this->db->query('SELECT * FROM products')->fetchAll(PDO::FETCH_ASSOC);

        return array_map(
            fn($row) => new Product((int)$row['id'], $row['name'], (float)$row['price']),
            $rows
        );
    }

    public function save(Product $product): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (id, name, price) VALUES (:id, :name, :price)
             ON DUPLICATE KEY UPDATE name = :name, price = :price'
        );
        $stmt->execute([
            ':id'    => $product->id,
            ':name'  => $product->name,
            ':price' => $product->price,
        ]);
    }
}
