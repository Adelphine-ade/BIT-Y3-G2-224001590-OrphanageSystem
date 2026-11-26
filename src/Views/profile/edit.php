<?php
$pageTitle = 'My Profile';

require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">ACCOUNT SETTINGS</p>
        <h1>My Profile</h1>
        <p class="muted">
            Manage your personal account information and security.
        </p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="form-card">

    <h2>Personal Information</h2>

    <p class="muted">
        Update your username and email address.
    </p>

    <form method="post" action="<?= e(url('profile')) ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden"
               name="action"
               value="update_profile">

        <div class="form-group">
            <label for="username">Username</label>

            <input
                type="text"
                id="username"
                name="username"
                value="<?= e($d['username']) ?>"
                minlength="3"
                maxlength="60"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($d['email']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Account Role</label>

            <input type="text"
                   value="Main Administrator"
                   disabled>
        </div>

        <button type="submit" class="btn primary">
            Save Profile
        </button>

    </form>

</div>

<div class="form-card" style="margin-top: 25px;">

    <h2>Change Password</h2>

    <p class="muted">
        Enter your current password before choosing a new one.
    </p>

    <form method="post" action="<?= e(url('profile')) ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden"
               name="action"
               value="change_password">

        <div class="form-group">
            <label for="current_password">Current Password</label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="new_password">New Password</label>

            <input
                type="password"
                id="new_password"
                name="new_password"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm New Password</label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn primary">
            Change Password
        </button>

    </form>

</div>

<div style="margin-top: 20px;">
    <a href="<?= e(url('dashboard')) ?>" class="btn secondary">
        Back to Dashboard
    </a>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
