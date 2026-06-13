<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Task;

/**
 * DashboardController
 *
 * Displays the authenticated user's task overview and statistics.
 */
class DashboardController extends Controller
{
    private Task $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    public function index(): void
    {
        $this->requireAuth();

        $userId = $this->currentUserId();

        $counts = $this->taskModel->getStatusCounts($userId);
        $recentTasks = array_slice($this->taskModel->getAllByUser($userId), 0, 5);

        $this->view('dashboard/index', [
            'counts'      => $counts,
            'recentTasks' => $recentTasks,
            'pageTitle'   => 'Dashboard',
        ]);
    }
}
