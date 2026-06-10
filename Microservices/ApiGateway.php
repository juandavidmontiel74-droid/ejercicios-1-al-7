<?php
// ============================================================
// EJERCICIO 3 — Arquitectura de Microservicios
// API Gateway simple con enrutamiento, timeout y logging
// ============================================================

class ApiGateway
{
    /** Mapa servicio → URL base */
    private array $routes = [
        'users'    => 'http://user-service/api',
        'orders'   => 'http://order-service/api',
        'payments' => 'http://payment-service/api',
    ];

    private array $log = [];

    /**
     * Despacha una petición al microservicio correspondiente.
     *
     * @param array{service: string, method: string, path: string, body?: array} $request
     * @return array{status: int, body: mixed}
     */
    public function dispatch(array $request): array
    {
        $service = $request['service'] ?? '';
        $method  = strtoupper($request['method'] ?? 'GET');
        $path    = $request['path'] ?? '';
        $body    = $request['body'] ?? [];

        if (!isset($this->routes[$service])) {
            return $this->error(404, "Servicio '{$service}' no encontrado.");
        }

        $url   = $this->routes[$service] . $path;
        $start = microtime(true);

        try {
            $response = $this->sendRequest($method, $url, $body);
        } catch (RuntimeException $e) {
            $elapsed = round((microtime(true) - $start) * 1000);
            $this->writeLog($method, $service, $elapsed, 'timeout');
            return $this->error(504, "El servicio '{$service}' no respondió a tiempo.");
        }

        $elapsed = round((microtime(true) - $start) * 1000);
        $this->writeLog($method, $service, $elapsed, 'ok');

        return ['status' => 200, 'body' => $response];
    }

    // ── HTTP real con cURL + timeout de 3 s ──────────────────
    private function sendRequest(string $method, string $url, array $body): array
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 3,          // 3 segundos
            CURLOPT_CUSTOMREQUEST  => $method,
        ]);

        if (in_array($method, ['POST', 'PUT', 'PATCH'], true) && !empty($body)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        }

        $raw    = curl_exec($ch);
        $errno  = curl_errno($ch);
        curl_close($ch);

        if ($errno === CURLE_OPERATION_TIMEDOUT) {
            throw new RuntimeException('Timeout');
        }

        return json_decode($raw, true) ?? [];
    }

    // ── Logging ───────────────────────────────────────────────
    private function writeLog(string $method, string $service, int $ms, string $status): void
    {
        $entry = sprintf(
            '[%s] %s → %s  %dms  (%s)',
            date('Y-m-d H:i:s'),
            $method,
            $service,
            $ms,
            $status
        );

        $this->log[] = $entry;
        echo $entry . PHP_EOL;           // en producción: escribir a archivo/logger
    }

    public function getLogs(): array
    {
        return $this->log;
    }

    // ── Respuesta de error estándar ───────────────────────────
    private function error(int $code, string $message): array
    {
        return ['status' => $code, 'body' => ['error' => $message]];
    }
}

// ── Uso ──────────────────────────────────────────────────────
$gateway = new ApiGateway();

$response = $gateway->dispatch([
    'service' => 'users',
    'method'  => 'GET',
    'path'    => '/users/42',
]);

print_r($response);
