<?php
// ============================================================
// EJERCICIO 5 — Adaptador: SMS
// ============================================================

namespace Hexagonal\Adapters;

use Hexagonal\Domain\NotificationPort;

class SmsNotification implements NotificationPort
{
    public function send(string $to, string $message): void
    {
        echo "📱 [SMS] Para: {$to} → \"{$message}\"\n";
        // En producción: integración con Twilio, AWS SNS, etc.
    }
}
