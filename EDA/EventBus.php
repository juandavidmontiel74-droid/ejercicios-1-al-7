<?php
// ============================================================
// EJERCICIO 4 — Arquitectura Orientada a Eventos (EDA)
// EventBus extendido con unsubscribe y subscribeOnce
// ============================================================

class EventBus
{
    /** @var array<string, array<int, callable>> */
    private array $listeners = [];

    // ── Suscripción normal ────────────────────────────────────
    public function subscribe(string $event, callable $handler): void
    {
        $this->listeners[$event][] = $handler;
    }

    // ── Suscripción que se ejecuta solo una vez ───────────────
    public function subscribeOnce(string $event, callable $handler): void
    {
        // Envuelve el handler: al ejecutarse se desuscribe a sí mismo
        $wrapper = null;
        $wrapper = function(array $payload) use ($event, $handler, &$wrapper): void {
            $handler($payload);
            $this->unsubscribe($event, $wrapper);
        };

        $this->subscribe($event, $wrapper);
    }

    // ── Elimina un listener específico ───────────────────────
    public function unsubscribe(string $event, callable $handler): void
    {
        if (!isset($this->listeners[$event])) {
            return;
        }

        $this->listeners[$event] = array_values(
            array_filter(
                $this->listeners[$event],
                fn($h) => $h !== $handler
            )
        );
    }

    // ── Publica un evento a todos sus listeners ───────────────
    public function publish(string $event, array $payload): void
    {
        foreach ($this->listeners[$event] ?? [] as $handler) {
            $handler($payload);
        }
    }
}

// ============================================================
// Listeners para el evento user.registered
// ============================================================

$bus = new EventBus();

// 1. Enviar email de bienvenida
$sendWelcomeEmail = function(array $user): void {
    echo "📧 Email: Bienvenido {$user['name']}, enviando correo a {$user['email']}\n";
};

// 2. Crear perfil en la DB
$createProfile = function(array $user): void {
    echo "🗄️  DB: Creando perfil para el usuario ID {$user['id']}\n";
    // $db->insert('profiles', ['user_id' => $user['id'], ...]);
};

// 3. Registrar en analytics (solo una vez por evento — ejemplo de subscribeOnce)
$trackAnalytics = function(array $user): void {
    echo "📊 Analytics: Registrando nuevo usuario {$user['id']}\n";
};

$bus->subscribe('user.registered', $sendWelcomeEmail);
$bus->subscribe('user.registered', $createProfile);
$bus->subscribeOnce('user.registered', $trackAnalytics);   // solo se ejecuta la primera vez

// ── Publicación del evento ────────────────────────────────────
echo "=== Primer registro ===\n";
$bus->publish('user.registered', [
    'id'    => 101,
    'email' => 'ana@example.com',
    'name'  => 'Ana',
]);

echo "\n=== Segundo registro (analytics ya no se dispara) ===\n";
$bus->publish('user.registered', [
    'id'    => 102,
    'email' => 'luis@example.com',
    'name'  => 'Luis',
]);

// ── Demostración de unsubscribe ───────────────────────────────
$bus->unsubscribe('user.registered', $sendWelcomeEmail);

echo "\n=== Tercer registro (sin email) ===\n";
$bus->publish('user.registered', [
    'id'    => 103,
    'email' => 'mia@example.com',
    'name'  => 'Mia',
]);
