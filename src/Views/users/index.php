
<?php
$pageTitle = 'User Management';

require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading split">
    <div>
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>User Management</h1>
        <p class="muted">
            <?= is_main_admin()
                ? 'Manage administrator and staff accounts.'
                : 'Manage staff accounts.' ?>
        </p>
    </div>

    <a class="btn primary" href="<?= e(url('users/create')) ?>">
        + Add <?= is_main_admin() ? 'Account' : 'Staff' ?>
    </a>
</div>

<div class="toolbar users-toolbar">
    <label class="search-box" for="userSearch">
        <span aria-hidden="true">⌕</span>

        <input
            type="search"
            id="userSearch"
            placeholder="Search ID, username, email, role or status..."
            autocomplete="off"
            aria-label="Search user accounts"
        >
    </label>

    <span
        class="muted search-count"
        id="userSearchStatus"
        aria-live="polite"
    >
        <?= count($users) ?> accounts
    </span>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="userRows">
                <?php foreach ($users as $user): ?>
                    <?php
                    $role = $user['role'];

                    $canManage =
                        $role === 'staff' ||
                        ($role === 'admin' && is_main_admin());

                    $status = (int)$user['is_active'] === 1
                        ? 'active'
                        : 'inactive';
                    ?>

                    <tr
                        data-search="<?= e(strtolower(
                            $user['user_id'] . ' ' .
                            $user['username'] . ' ' .
                            $user['email'] . ' ' .
                            $role . ' ' .
                            $status
                        )) ?>"
                    >
                        <td>
                            <strong><?= (int)$user['user_id'] ?></strong>
                        </td>

                        <td>
                            <strong><?= e($user['username']) ?></strong>
                        </td>

                        <td>
                            <?= e($user['email']) ?>
                        </td>

                        <td>
                            <span class="pill">
                                <?= e(ucwords(str_replace('_', ' ', $role))) ?>
                            </span>
                        </td>

                        <td>
                            <?php if ((int)$user['is_active'] === 1): ?>
                                <span class="pill status-active">
                                    Active
                                </span>
                            <?php else: ?>
                                <span class="pill status-inactive">
                                    Inactive
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= e($user['created_at']) ?>
                        </td>

                        <td>
                            <?php if ($canManage): ?>
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">

                                    <a
                                        class="btn action-edit"
                                        href="<?= e(url('users/edit', [
                                            'id' => (int)$user['user_id']
                                        ])) ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="post"
                                        action="<?= e(url('users/toggle')) ?>"
                                        onsubmit="return confirm('Are you sure you want to change this account status?')"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrf_token()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$user['user_id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="active"
                                            value="<?= (int)$user['is_active'] === 1 ? '0' : '1' ?>"
                                        >

                                        <button
                                            class="btn <?= (int)$user['is_active'] === 1
                                                ? 'action-deactivate'
                                                : 'action-activate' ?>"
                                            type="submit"
                                        >
                                            <?= (int)$user['is_active'] === 1
                                                ? 'Deactivate'
                                                : 'Activate' ?>
                                        </button>
                                    </form>

                                </div>
                            <?php else: ?>
                                <span class="muted">Protected</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div
        class="empty-state"
        id="userSearchEmpty"
        <?= $users ? 'hidden' : '' ?>
    >
        No matching user accounts found.
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
