<?php
// ============================================================
// EJERCICIO 6 — MVC
// Controller: TaskController — CRUD completo
// ============================================================

require_once __DIR__ . '/TaskModel.php';
require_once __DIR__ . '/TaskView.php';

class TaskController
{
    private TaskModel $model;
    private TaskView  $view;

    public function __construct()
    {
        $this->model = new TaskModel();
        $this->view  = new TaskView();
    }

    // ── GET /tasks — lista todas las tareas ───────────────────
    public function index(): string
    {
        $tasks = $this->model->all();
        return $this->view->renderList($tasks)
             . $this->view->renderCreateForm();
    }

    // ── POST /tasks — crea una nueva tarea ───────────────────
    public function store(array $data): string
    {
        $title = trim($data['title'] ?? '');

        // Validación en el controlador antes de delegar al modelo
        if ($title === '') {
            return $this->view->renderError('El título no puede estar vacío.');
        }

        $task = $this->model->create($title);

        return "<p>✅ Tarea \"{$task['title']}\" creada con ID {$task['id']}.</p>"
             . $this->index();
    }

    // ── PUT /tasks/{id} — actualiza título y/o estado ────────
    public function update(int $id, array $data): string
    {
        $title = trim($data['title'] ?? '');

        if (isset($data['title']) && $title === '') {
            return $this->view->renderError('El título no puede estar vacío.');
        }

        $updated = $this->model->update($id, $data);

        if (!$updated) {
            return $this->view->renderError("Tarea con ID {$id} no encontrada.");
        }

        return "<p>✅ Tarea {$id} actualizada.</p>" . $this->index();
    }

    // ── DELETE /tasks/{id} — elimina una tarea ────────────────
    public function destroy(int $id): string
    {
        $deleted = $this->model->delete($id);

        if (!$deleted) {
            return $this->view->renderError("Tarea con ID {$id} no encontrada.");
        }

        return "<p>🗑️ Tarea {$id} eliminada.</p>" . $this->index();
    }
}

// ── Demo ──────────────────────────────────────────────────────
$ctrl = new TaskController();

echo "=== Lista inicial ===\n";
echo strip_tags($ctrl->index()) . "\n";

echo "\n=== Crear tarea ===\n";
echo strip_tags($ctrl->store(['title' => 'Nueva tarea de prueba'])) . "\n";

echo "\n=== Validación: título vacío ===\n";
echo strip_tags($ctrl->store(['title' => ''])) . "\n";

echo "\n=== Marcar tarea 2 como completada ===\n";
echo strip_tags($ctrl->update(2, ['done' => true])) . "\n";

echo "\n=== Eliminar tarea 3 ===\n";
echo strip_tags($ctrl->destroy(3)) . "\n";
