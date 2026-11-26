<?php
$pageTitle = $pageTitle ?? 'Orphanage Management System';

$flashMessage = take_flash();
$currentRole = $_SESSION['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | CareBridge</title>

    <link rel="stylesheet" href="assets/css/style.css?v=carebridge-login-bg-1">
</head>

<body>

<header class="topbar">

    <a class="brand" href="<?= e(url('dashboard')) ?>">
        <span class="brand-mark">♥</span>
        CareBridge
    </a>

    <?php if (!empty($_SESSION['user_id'])): ?>

        <div class="top-user">

            <!-- Username and role -->
            <span>
                <?= e($_SESSION['username'] ?? 'User') ?>

                <small class="pill">
                    <?= e(ucwords(str_replace('_', ' ', $currentRole))) ?>
                </small>
            </span>

            <!-- Main Admin Profile -->
            <?php if (is_main_admin()): ?>

                <a href="<?= e(url('profile')) ?>"
                   class="link-button"
                   style="text-decoration: none;">

                    My Profile

                </a>

            <?php endif; ?>

            <!-- Logout -->
            <form method="post"
                  action="<?= e(url('logout')) ?>"
                  class="inline-form">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <button class="link-button" type="submit">
                    Logout
                </button>

            </form>

        </div>

    <?php endif; ?>

</header>

<?php if (!empty($_SESSION['user_id'])): ?>

<div class="app-shell">

    <aside class="sidebar">

        <div class="side-label">WORKSPACE</div>

        <a href="<?= e(url('dashboard')) ?>"
           class="<?= ($route ?? '') === 'dashboard' ? 'active' : '' ?>">
            ▦ <span>Dashboard</span>
        </a>

        <a href="<?= e(url('children')) ?>"
           class="<?= str_starts_with($route ?? '', 'children') ? 'active' : '' ?>">
            ♡ <span>Children</span>
        </a>

        <a href="<?= e(url('sponsors')) ?>"
           class="<?= str_starts_with($route ?? '', 'sponsors') ? 'active' : '' ?>">
            ♧ <span>Sponsors</span>
        </a>

        <a href="<?= e(url('donations')) ?>"
           class="<?= str_starts_with($route ?? '', 'donations') ? 'active' : '' ?>">
            ◎ <span>Donations</span>
        </a>

        <?php if (is_admin() || is_main_admin()): ?>

            <div class="side-label">ADMINISTRATION</div>

            <a href="<?= e(url('users')) ?>"
               class="<?= str_starts_with($route ?? '', 'users') ? 'active' : '' ?>">
                ⚙ <span>User Management</span>
            </a>

        <?php endif; ?>

        <div class="sidebar-note">
            <strong>Care with purpose</strong>

            <p>
                Every record helps coordinate support and care.
            </p>
        </div>

    </aside>

    <main class="main-content">

        <?php if ($flashMessage): ?>

            <div class="alert <?= e($flashMessage['type']) ?>">
                <?= e($flashMessage['message']) ?>
            </div>

        <?php endif; ?>

<?php endif; ?>
