<?php
// ============================================================
// EJERCICIO 5 — Arquitectura Hexagonal (Ports & Adapters)
// Puerto de notificaciones
// ============================================================

namespace Hexagonal\Domain;

interface NotificationPort
{
    /**
     * Envía un mensaje al destinatario indicado.
     *
     * @param string $to      Dirección de destino (email, teléfono, etc.)
     * @param string $message Contenido del mensaje
     */
    public function send(string $to, string $message): void;
}
