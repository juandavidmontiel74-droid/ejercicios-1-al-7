<?php
// ============================================================
// EJERCICIO 7 — CQRS
// CommandBus genérico: registra y despacha commands por clase
// ============================================================

require_once __DIR__ . '/Handlers.php';

class CommandBus
{
    /** @var array<string, callable> */
    private array $handlers = [];

    /**
     * Registra un handler para una clase de command.
     *
     * @param string   $commandClass Nombre completo de la clase del command
     * @param callable $handler      Función o invokable que recibe el command
     */
    public function register(string $commandClass, callable $handler): void
    {
        $this->handlers[$commandClass] = $handler;
    }

    /**
     * Despacha un command al handler registrado.
     *
     * @throws RuntimeException si no existe handler para el command
     */
    public function dispatch(object $command): mixed
    {
        $class = get_class($command);

        if (!isset($this->handlers[$class])) {
            throw new RuntimeException(
                "No hay handler registrado para el comando '{$class}'."
            );
        }

        return ($this->handlers[$class])($command);
    }
}

// ============================================================
// Prueba del CommandBus con ambos commands
// ============================================================

$bus = new CommandBus();

// Registrar handlers
$bus->register(CreateProductCommand::class, [new CreateProductHandler(), 'handle']);
$bus->register(UpdateProductCommand::class, [new UpdateProductHandler(), 'handle']);

// 1. Crear un producto
$created = $bus->dispatch(new CreateProductCommand('Teclado Mecánico', 49.99));

// 2. Actualizarlo con su ID generado
$bus->dispatch(new UpdateProductCommand($created['id'], 'Teclado Mecánico RGB', 59.99));

// 3. Command sin handler registrado — debe lanzar excepción
echo "\n--- Probando command sin handler ---\n";
try {
    $bus->dispatch(new stdClass());
} catch (RuntimeException $e) {
    echo "⚠️  Excepción capturada: {$e->getMessage()}\n";
}
