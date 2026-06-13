<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Manager</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-card">
        <h1 class="auth-card__title">📋 Task Manager</h1>
        <p class="auth-card__subtitle">Welcome back! Please log in to continue.</p>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert--error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>

        <form action="/login" method="POST" class="form" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
                <?php if (!empty($errors['email'])): ?>
                    <span class="form-error"><?= htmlspecialchars($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <?php if (!empty($errors['password'])): ?>
                    <span class="form-error"><?= htmlspecialchars($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn--primary btn--block">Log In</button>
        </form>

        <p class="auth-card__footer">
            Don't have an account? <a href="/register">Register here</a>
        </p>
    </div>

    <script src="/assets/js/app.js"></script>
</body>
</html>
