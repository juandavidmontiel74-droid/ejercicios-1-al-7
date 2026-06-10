<?php
// ============================================================
// EJERCICIO 7 — CQRS
// Command: CreateProductCommand
// ============================================================

class CreateProductCommand
{
    public function __construct(
        public readonly string $name,
        public readonly float  $price
    ) {}
}
