<?php
// ============================================================
// EJERCICIO 6 — MVC
// Model: TaskModel — gestiona tareas en memoria
// (en un caso real persistiría en DB)
// ============================================================

class TaskModel
{
    private array $tasks = [
        ['id' => 1, 'title' => 'Aprender PHP',     'done' => true],
        ['id' => 2, 'title' => 'Estudiar patrones', 'done' => false],
        ['id' => 3, 'title' => 'Hacer ejercicios',  'done' => false],
    ];

    private int $nextId = 4;

    // ── Lectura ───────────────────────────────────────────────
    public function all(): array
    {
        return $this->tasks;
    }

    public function findById(int $id): ?array
    {
        foreach ($this->tasks as $task) {
            if ($task['id'] === $id) {
                return $task;
            }
        }
        return null;
    }

    // ── Escritura ─────────────────────────────────────────────
    public function create(string $title): array
    {
        $task = ['id' => $this->nextId++, 'title' => $title, 'done' => false];
        $this->tasks[] = $task;
        return $task;
    }

    public function update(int $id, array $data): ?array
    {
        foreach ($this->tasks as &$task) {
            if ($task['id'] === $id) {
                if (isset($data['title'])) {
                    $task['title'] = $data['title'];
                }
                if (isset($data['done'])) {
                    $task['done'] = (bool) $data['done'];
                }
                return $task;
            }
        }
        return null;
    }

    public function delete(int $id): bool
    {
        foreach ($this->tasks as $key => $task) {
            if ($task['id'] === $id) {
                array_splice($this->tasks, $key, 1);
                return true;
            }
        }
        return false;
    }
}
