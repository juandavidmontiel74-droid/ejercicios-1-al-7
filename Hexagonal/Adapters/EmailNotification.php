<?php
// ============================================================
// EJERCICIO 5 — Adaptador: Email
// ============================================================

namespace Hexagonal\Adapters;

use Hexagonal\Domain\NotificationPort;

class EmailNotification implements NotificationPort
{
    public function send(string $to, string $message): void
    {
        echo "📧 [EMAIL] Para: {$to} → \"{$message}\"\n";
        // En producción: mail($to, 'Notificación', $message);
    }
}
