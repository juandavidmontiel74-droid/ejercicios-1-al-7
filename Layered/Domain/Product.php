<?php
// ============================================================
// EJERCICIO 2 — Arquitectura en Capas (N-Tier)
// Capa de Dominio: entidad Product
// ============================================================

namespace Layered\Domain;

class Product
{
    public function __construct(
        public readonly int    $id,
        public readonly string $name,
        public readonly float  $price
    ) {}
}
