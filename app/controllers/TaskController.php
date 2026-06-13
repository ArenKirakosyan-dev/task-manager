<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Task;

/**
 * TaskController
 *
 * Handles listing, searching, creating, editing, updating
 * and deleting tasks for the authenticated user.
 */
class TaskController extends Controller
{
    private Task $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    /**
     * List all tasks for the current user, with optional status filter and search.
     */
    public function index(): void
    {
        $this->requireAuth();

        $userId = $this->currentUserId();
        $status = $_GET['status'] ?? null;
        $search = trim($_GET['q'] ?? '');

        // Validate status filter against allowed values
        if ($status !== null && !in_array($status, Task::STATUSES, true)) {
            $status = null;
        }

        $tasks = $this->taskModel->getAllByUser($userId, $status, $search);

        $this->view('tasks/index', [
            'tasks'     => $tasks,
            'statuses'  => Task::STATUSES,
            'status'    => $status,
            'search'    => $search,
            'csrf'      => $this->csrfToken(),
            'pageTitle' => 'My Tasks',
        ]);
    }

    /**
     * Show the create task form.
     */
    public function create(): void
    {
        $this->requireAuth();

        $this->view('tasks/create', [
            'errors'    => $_SESSION['errors'] ?? [],
            'old'       => $_SESSION['old'] ?? [],
            'statuses'  => Task::STATUSES,
            'csrf'      => $this->csrfToken(),
            'pageTitle' => 'Create Task',
        ]);

        unset($_SESSION['errors'], $_SESSION['old']);
    }

    /**
     * Handle creation of a new task.
     */
    public function store(): void
    {
        $this->requireAuth();
        $this->requireMethod('POST');
        $this->verifyCsrf();

        $userId      = $this->currentUserId();
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status      = $_POST['status'] ?? 'pending';
        $dueDate     = trim($_POST['due_date'] ?? '');

        $errors = $this->validateTask($title, $status, $dueDate);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('/tasks/create');
        }

        $this->taskModel->create($userId, $title, $description, $status, $dueDate ?: null);

        $_SESSION['success'] = 'Task created successfully.';
        $this->redirect('/tasks');
    }

    /**
     * Show the edit form for a specific task.
     */
    public function edit(): void
    {
        $this->requireAuth();

        $id = (int) ($_GET['id'] ?? 0);
        $task = $this->taskModel->findByIdForUser($id, $this->currentUserId());

        if (!$task) {
            http_response_code(404);
            $this->view('tasks/not_found', ['pageTitle' => 'Task Not Found']);
            return;
        }

        $this->view('tasks/edit', [
            'task'      => $task,
            'errors'    => $_SESSION['errors'] ?? [],
            'old'       => $_SESSION['old'] ?? [],
            'statuses'  => Task::STATUSES,
            'csrf'      => $this->csrfToken(),
            'pageTitle' => 'Edit Task',
        ]);

        unset($_SESSION['errors'], $_SESSION['old']);
    }

    /**
     * Handle update of an existing task.
     */
    public function update(): void
    {
        $this->requireAuth();
        $this->requireMethod('POST');
        $this->verifyCsrf();

        $userId = $this->currentUserId();
        $id     = (int) ($_POST['id'] ?? 0);

        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $status      = $_POST['status'] ?? 'pending';
        $dueDate     = trim($_POST['due_date'] ?? '');

        // Ensure the task exists and belongs to the current user
        $task = $this->taskModel->findByIdForUser($id, $userId);
        if (!$task) {
            http_response_code(404);
            $this->view('tasks/not_found', ['pageTitle' => 'Task Not Found']);
            return;
        }

        $errors = $this->validateTask($title, $status, $dueDate);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('/tasks/edit?id=' . $id);
        }

        $this->taskModel->update($id, $userId, $title, $description, $status, $dueDate ?: null);

        $_SESSION['success'] = 'Task updated successfully.';
        $this->redirect('/tasks');
    }

    /**
     * Handle deletion of a task.
     */
    public function delete(): void
    {
        $this->requireAuth();
        $this->requireMethod('POST');
        $this->verifyCsrf();

        $userId = $this->currentUserId();
        $id     = (int) ($_POST['id'] ?? 0);

        $this->taskModel->delete($id, $userId);

        $_SESSION['success'] = 'Task deleted successfully.';
        $this->redirect('/tasks');
    }

    /**
     * Shared validation rules for create/update.
     *
     * @return array<string,string>
     */
    private function validateTask(string $title, string $status, string $dueDate): array
    {
        $errors = [];

        if ($title === '' || mb_strlen($title) < 3) {
            $errors['title'] = 'Title must be at least 3 characters long.';
        }

        if (mb_strlen($title) > 150) {
            $errors['title'] = 'Title must not exceed 150 characters.';
        }

        if (!in_array($status, Task::STATUSES, true)) {
            $errors['status'] = 'Invalid status selected.';
        }

        if ($dueDate !== '') {
            $date = \DateTime::createFromFormat('Y-m-d', $dueDate);
            if (!$date || $date->format('Y-m-d') !== $dueDate) {
                $errors['due_date'] = 'Invalid date format. Use YYYY-MM-DD.';
            }
        }

        return $errors;
    }
}
