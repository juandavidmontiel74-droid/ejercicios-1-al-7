<?php
// ============================================================
// EJERCICIO 5 — Use case que usa el puerto de notificaciones
// ============================================================

namespace Hexagonal\Application;

use Hexagonal\Domain\NotificationPort;

class SendWelcomeUseCase
{
    public function __construct(private NotificationPort $notifier) {}

    public function execute(string $userEmail, string $userName): void
    {
        $message = "Hola {$userName}, ¡bienvenido a la plataforma!";
        $this->notifier->send($userEmail, $message);
    }
}

// ── Prueba con cada adaptador ─────────────────────────────────
// (solo se ejecuta si este archivo se llama directamente)
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    require_once __DIR__ . '/../Adapters/EmailNotification.php';
    require_once __DIR__ . '/../Adapters/SmsNotification.php';
    require_once __DIR__ . '/../Adapters/NullNotification.php';

    $email = new SendWelcomeUseCase(new \Hexagonal\Adapters\EmailNotification());
    $email->execute('ana@example.com', 'Ana');

    $sms = new SendWelcomeUseCase(new \Hexagonal\Adapters\SmsNotification());
    $sms->execute('+52-555-0000', 'Luis');

    $null = new SendWelcomeUseCase(new \Hexagonal\Adapters\NullNotification());
    $null->execute('test@test.com', 'TestUser');   // sin salida — correcto en tests
    echo "✅ NullNotification ejecutada (sin output esperado)\n";
}
