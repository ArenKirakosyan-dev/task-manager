<h1 class="page-title">My Profile</h1>

<?php if (!empty($success)): ?>
    <div class="alert alert--success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert--error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/profile/update" method="POST" class="form form--card" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

    <div class="form-group">
        <label for="email">Email address</label>
        <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
        <small class="form-hint">Email address cannot be changed.</small>
    </div>

    <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required minlength="2">
    </div>

    <div class="form-group">
        <label for="bio">Bio</label>
        <textarea id="bio" name="bio" rows="4" maxlength="1000"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
    </div>

    <hr class="divider">

    <h2 class="section-title">Change Password</h2>
    <p class="form-hint">Leave blank to keep your current password.</p>

    <div class="form-row">
        <div class="form-group">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" minlength="6">
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="6">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn--primary">Save Changes</button>
    </div>
</form>

<div class="profile-meta">
    <p>Member since: <?= htmlspecialchars(date('F j, Y', strtotime($user['created_at']))) ?></p>
</div>
