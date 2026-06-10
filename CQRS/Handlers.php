<?php
// ============================================================
// EJERCICIO 7 — CQRS
// Handlers para CreateProductCommand y UpdateProductCommand
// (usan almacenamiento en memoria para simular la Write DB)
// ============================================================

require_once __DIR__ . '/CreateProductCommand.php';
require_once __DIR__ . '/UpdateProductCommand.php';

// ── Almacén en memoria (simula la Write DB) ───────────────────
class InMemoryProductStore
{
    private static array $products = [];

    public static function save(array $product): void
    {
        self::$products[$product['id']] = $product;
    }

    public static function find(string $id): ?array
    {
        return self::$products[$id] ?? null;
    }

    public static function all(): array
    {
        return array_values(self::$products);
    }
}

// ── Handler: crear producto ───────────────────────────────────
class CreateProductHandler
{
    public function handle(CreateProductCommand $cmd): array
    {
        if ($cmd->price <= 0) {
            throw new InvalidArgumentException('El precio debe ser mayor a 0.');
        }

        $product = [
            'id'    => uniqid('prod_'),
            'name'  => $cmd->name,
            'price' => $cmd->price,
        ];

        InMemoryProductStore::save($product);

        echo "✅ Producto creado: {$product['name']} ({$product['id']}) — \${$product['price']}\n";

        return $product;
    }
}

// ── Handler: actualizar producto ──────────────────────────────
class UpdateProductHandler
{
    public function handle(UpdateProductCommand $cmd): array
    {
        $existing = InMemoryProductStore::find($cmd->id);

        if (!$existing) {
            throw new RuntimeException("Producto '{$cmd->id}' no encontrado.");
        }

        if ($cmd->price <= 0) {
            throw new InvalidArgumentException('El precio debe ser mayor a 0.');
        }

        $updated = [
            'id'    => $cmd->id,
            'name'  => $cmd->name,
            'price' => $cmd->price,
        ];

        InMemoryProductStore::save($updated);

        echo "✏️  Producto actualizado: {$updated['name']} ({$updated['id']}) — \${$updated['price']}\n";

        return $updated;
    }
}
