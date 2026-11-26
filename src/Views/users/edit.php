<?php
$pageTitle = 'Edit User';
require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Edit user account</h1>
    <p class="muted">Update account details while keeping access permissions protected.</p>
</div>

<div class="form-card">
    <?php if (!empty($errors)): ?>
        <div class="alert error"><ul>
            <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('users/edit', ['id' => (int)$user['user_id']])) ?>" class="form-grid" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <label>Username
            <input type="text" name="username" value="<?= e($d['username']) ?>" minlength="3" maxlength="60" required>
        </label>

        <label>Email address
            <input type="email" name="email" value="<?= e($d['email']) ?>" maxlength="150" required>
        </label>

        <label>New password <small>Leave blank to keep the current password.</small>
            <input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Enter a new password">
        </label>

        <label>Confirm new password
            <input type="password" name="confirm_password" minlength="8" autocomplete="new-password" placeholder="Repeat the new password">
        </label>

        <label>Account role
            <input type="text" value="<?= e(ucwords(str_replace('_', ' ', $user['role']))) ?>" disabled>
            <small>Roles are protected and cannot be changed here.</small>
        </label>

        <label>Account status
            <input type="text" value="<?= (int)$user['is_active'] === 1 ? 'Active' : 'Inactive' ?>" disabled>
            <small>Change account status from User Management.</small>
        </label>

        <div class="form-actions wide">
            <a href="<?= e(url('users')) ?>" class="btn secondary">Cancel</a>
            <button type="submit" class="btn primary">Save changes</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
