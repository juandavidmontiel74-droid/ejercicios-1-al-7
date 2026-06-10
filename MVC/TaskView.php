<?php
// ============================================================
// EJERCICIO 6 — MVC
// View: TaskView — renderiza tareas y formulario de creación
// ============================================================

class TaskView
{
    // ── Lista de tareas ───────────────────────────────────────
    public function renderList(array $tasks): string
    {
        if (empty($tasks)) {
            return '<p>No hay tareas.</p>';
        }

        $html = '<ul>';
        foreach ($tasks as $task) {
            $icon  = $task['done'] ? '✓' : '✗';
            $style = $task['done'] ? 'text-decoration:line-through;color:gray' : '';
            $html .= sprintf(
                '<li style="%s">[%s] %s (ID: %d)</li>',
                $style,
                $icon,
                htmlspecialchars($task['title']),
                $task['id']
            );
        }
        return $html . '</ul>';
    }

    // ── Formulario de creación separado ───────────────────────
    public function renderCreateForm(): string
    {
        return <<<HTML
        <form method="POST" action="/tasks">
            <label for="title">Nueva tarea:</label>
            <input type="text" id="title" name="title" placeholder="Título de la tarea" required />
            <button type="submit">Crear</button>
        </form>
        HTML;
    }

    // ── Mensaje de error ──────────────────────────────────────
    public function renderError(string $message): string
    {
        return '<p style="color:red;">⚠ ' . htmlspecialchars($message) . '</p>';
    }
}
