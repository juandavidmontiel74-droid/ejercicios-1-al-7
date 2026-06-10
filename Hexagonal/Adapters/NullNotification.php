<?php
// ============================================================
// EJERCICIO 5 — Adaptador: Null (útil en tests)
// No hace nada — evita efectos secundarios en el entorno de prueba
// ============================================================

namespace Hexagonal\Adapters;

use Hexagonal\Domain\NotificationPort;

class NullNotification implements NotificationPort
{
    public function send(string $to, string $message): void
    {
        // Silencio intencional
    }
}
