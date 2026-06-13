<h1 class="page-title">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?> 👋</h1>
<p class="page-subtitle">Here's an overview of your tasks.</p>

<section class="stats-grid">
    <div class="stat-card stat-card--pending">
        <span class="stat-card__value"><?= $counts['pending'] ?></span>
        <span class="stat-card__label">Pending</span>
    </div>
    <div class="stat-card stat-card--progress">
        <span class="stat-card__value"><?= $counts['in_progress'] ?></span>
        <span class="stat-card__label">In Progress</span>
    </div>
    <div class="stat-card stat-card--completed">
        <span class="stat-card__value"><?= $counts['completed'] ?></span>
        <span class="stat-card__label">Completed</span>
    </div>
</section>

<section class="section-header">
    <h2>Recent Tasks</h2>
    <a href="/tasks/create" class="btn btn--primary">+ New Task</a>
</section>

<?php if (empty($recentTasks)): ?>
    <p class="empty-state">You have no tasks yet. Click "New Task" to create your first one.</p>
<?php else: ?>
    <div class="task-list">
        <?php foreach ($recentTasks as $task): ?>
            <div class="task-card">
                <div class="task-card__main">
                    <h3 class="task-card__title"><?= htmlspecialchars($task['title']) ?></h3>
                    <p class="task-card__desc"><?= htmlspecialchars(mb_strimwidth($task['description'] ?? '', 0, 100, '...')) ?></p>
                </div>
                <div class="task-card__meta">
                    <span class="badge badge--<?= htmlspecialchars($task['status']) ?>">
                        <?= htmlspecialchars(str_replace('_', ' ', $task['status'])) ?>
                    </span>
                    <?php if ($task['due_date']): ?>
                        <span class="task-card__date">Due: <?= htmlspecialchars($task['due_date']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center">
        <a href="/tasks" class="btn btn--secondary">View All Tasks</a>
    </div>
<?php endif; ?>
