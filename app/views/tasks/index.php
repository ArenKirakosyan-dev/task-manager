<h1 class="page-title">My Tasks</h1>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert--success"><?= htmlspecialchars($_SESSION['success']) ?></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="toolbar">
    <form action="/tasks" method="GET" class="search-form">
        <input
            type="text"
            name="q"
            placeholder="Search tasks by title or description..."
            value="<?= htmlspecialchars($search) ?>"
            class="search-form__input"
        >
        <?php if ($status): ?>
            <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
        <?php endif; ?>
        <button type="submit" class="btn btn--secondary">Search</button>
    </form>

    <a href="/tasks/create" class="btn btn--primary">+ New Task</a>
</div>

<div class="filter-tabs">
    <a href="/tasks<?= $search ? '?q=' . urlencode($search) : '' ?>" class="filter-tab <?= $status === null ? 'filter-tab--active' : '' ?>">All</a>
    <?php foreach ($statuses as $s): ?>
        <?php
            $params = ['status' => $s];
            if ($search) {
                $params['q'] = $search;
            }
        ?>
        <a href="/tasks?<?= http_build_query($params) ?>" class="filter-tab <?= $status === $s ? 'filter-tab--active' : '' ?>">
            <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $s))) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($tasks)): ?>
    <p class="empty-state">No tasks found<?= $search ? ' matching "' . htmlspecialchars($search) . '"' : '' ?>.</p>
<?php else: ?>
    <div class="task-list">
        <?php foreach ($tasks as $task): ?>
            <div class="task-card">
                <div class="task-card__main">
                    <h3 class="task-card__title"><?= htmlspecialchars($task['title']) ?></h3>
                    <?php if (!empty($task['description'])): ?>
                        <p class="task-card__desc"><?= htmlspecialchars($task['description']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="task-card__meta">
                    <span class="badge badge--<?= htmlspecialchars($task['status']) ?>">
                        <?= htmlspecialchars(str_replace('_', ' ', $task['status'])) ?>
                    </span>
                    <?php if ($task['due_date']): ?>
                        <span class="task-card__date">Due: <?= htmlspecialchars($task['due_date']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="task-card__actions">
                    <a href="/tasks/edit?id=<?= $task['id'] ?>" class="btn btn--small btn--secondary">Edit</a>
                    <form action="/tasks/delete" method="POST" class="inline-form" data-confirm="Are you sure you want to delete this task?">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                        <input type="hidden" name="id" value="<?= $task['id'] ?>">
                        <button type="submit" class="btn btn--small btn--danger">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
