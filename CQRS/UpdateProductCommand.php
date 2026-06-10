<?php
// ============================================================
// EJERCICIO 7 — CQRS
// Command: UpdateProductCommand
// ============================================================

class UpdateProductCommand
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly float  $price
    ) {}
}
