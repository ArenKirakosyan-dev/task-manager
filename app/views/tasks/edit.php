<h1 class="page-title">Edit Task</h1>

<form action="/tasks/update" method="POST" class="form form--card" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <input type="hidden" name="id" value="<?= $task['id'] ?>">

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($old['title'] ?? $task['title']) ?>" required minlength="3" maxlength="150">
        <?php if (!empty($errors['title'])): ?>
            <span class="form-error"><?= htmlspecialchars($errors['title']) ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($old['description'] ?? $task['description'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= $s ?>" <?= (($old['status'] ?? $task['status']) === $s) ? 'selected' : '' ?>>
                        <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $s))) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['status'])): ?>
                <span class="form-error"><?= htmlspecialchars($errors['status']) ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="due_date">Due Date</label>
            <input type="date" id="due_date" name="due_date" value="<?= htmlspecialchars($old['due_date'] ?? $task['due_date'] ?? '') ?>">
            <?php if (!empty($errors['due_date'])): ?>
                <span class="form-error"><?= htmlspecialchars($errors['due_date']) ?></span>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn--primary">Save Changes</button>
        <a href="/tasks" class="btn btn--secondary">Cancel</a>
    </div>
</form>
