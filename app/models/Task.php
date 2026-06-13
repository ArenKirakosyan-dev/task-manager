<?php

namespace App\Models;

use App\Config\Database;
use PDO;

/**
 * Task Model
 *
 * Handles all database interactions related to tasks:
 * CRUD operations, filtering by status and search.
 */
class Task
{
    private PDO $db;

    public const STATUSES = ['pending', 'in_progress', 'completed'];

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all tasks belonging to a user, optionally filtered by status and/or search term.
     *
     * @param int         $userId
     * @param string|null $status  One of Task::STATUSES, or null for all
     * @param string|null $search  Search term matched against title/description
     * @return array
     */
    public function getAllByUser(int $userId, ?string $status = null, ?string $search = null): array
    {
        $sql = 'SELECT * FROM tasks WHERE user_id = :user_id';
        $params = ['user_id' => $userId];

        if ($status !== null && in_array($status, self::STATUSES, true)) {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        if ($search !== null && $search !== '') {
            $sql .= ' AND (title LIKE :search OR description LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Find a single task by ID, scoped to the owning user for security.
     */
    public function findByIdForUser(int $id, int $userId): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->fetch();
    }

    /**
     * Create a new task.
     *
     * @return int Newly created task ID.
     */
    public function create(int $userId, string $title, string $description, string $status, ?string $dueDate): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (user_id, title, description, status, due_date)
             VALUES (:user_id, :title, :description, :status, :due_date)'
        );

        $stmt->execute([
            'user_id'     => $userId,
            'title'       => $title,
            'description' => $description,
            'status'      => $status,
            'due_date'    => $dueDate ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an existing task. Scoped to the owning user.
     */
    public function update(int $id, int $userId, string $title, string $description, string $status, ?string $dueDate): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks
             SET title = :title, description = :description, status = :status, due_date = :due_date
             WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute([
            'title'       => $title,
            'description' => $description,
            'status'      => $status,
            'due_date'    => $dueDate ?: null,
            'id'          => $id,
            'user_id'     => $userId,
        ]);
    }

    /**
     * Delete a task. Scoped to the owning user.
     */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    /**
     * Get task counts grouped by status for a user (used on the dashboard).
     *
     * @return array<string,int>
     */
    public function getStatusCounts(int $userId): array
    {
        $counts = [
            'pending'     => 0,
            'in_progress' => 0,
            'completed'   => 0,
        ];

        $stmt = $this->db->prepare(
            'SELECT status, COUNT(*) AS total FROM tasks WHERE user_id = :user_id GROUP BY status'
        );
        $stmt->execute(['user_id' => $userId]);

        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }
}
