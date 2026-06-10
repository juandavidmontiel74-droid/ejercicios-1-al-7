<?php
// ============================================================
// EJERCICIO 1 — Arquitectura Monolítica
// Extiende BlogApp con createPost, deletePost y validación
// ============================================================

class BlogApp
{
    private PDO $db;

    public function __construct()
    {
        $this->db = new PDO('mysql:host=localhost;dbname=blog', 'user', 'pass');
    }

    // ── UI ───────────────────────────────────────────────────
    public function render(array $posts): void
    {
        foreach ($posts as $post) {
            echo "<h2>{$post['title']}</h2>";
            echo "<p>{$post['body']}</p>";
        }
    }

    // ── Lógica de negocio ────────────────────────────────────
    public function getPublishedPosts(): array
    {
        $posts = $this->fetchFromDb();
        return array_filter($posts, fn($p) => $p['status'] === 'published');
    }

    /**
     * Crea un nuevo post.
     * Validación: título no vacío y < 100 caracteres.
     *
     * REFLEXIÓN: si otro módulo necesita la misma validación
     * hay que duplicar el código o extraerlo a una función/clase
     * auxiliar — señal clara de que el monolito está creciendo
     * más allá de sus límites naturales.
     */
    public function createPost(string $title, string $body): void
    {
        $this->validateTitle($title);          // validación centralizada aquí

        $stmt = $this->db->prepare(
            'INSERT INTO posts (title, body, status) VALUES (:title, :body, :status)'
        );
        $stmt->execute([
            ':title'  => $title,
            ':body'   => $body,
            ':status' => 'draft',
        ]);
    }

    /**
     * Elimina un post por ID.
     */
    public function deletePost(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    // ── Acceso a datos ───────────────────────────────────────
    private function fetchFromDb(): array
    {
        return $this->db->query('SELECT * FROM posts')->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── Validación (privada — problema del monolito: no reutilizable) ──
    private function validateTitle(string $title): void
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException('El título no puede estar vacío.');
        }
        if (strlen($title) >= 100) {
            throw new InvalidArgumentException('El título debe tener menos de 100 caracteres.');
        }
    }
}

// ── Uso ──────────────────────────────────────────────────────
$app = new BlogApp();
$app->render($app->getPublishedPosts());

$app->createPost('Mi nuevo post', 'Contenido del post...');
$app->deletePost(3);
