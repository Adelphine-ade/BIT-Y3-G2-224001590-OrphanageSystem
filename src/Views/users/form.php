<?php
$pageTitle = 'Create User Account';

require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading">

    <p class="eyebrow">ADMINISTRATION</p>

    <h1>Create User Account</h1>

    <p class="muted">
        Register a new administrator or staff member.
    </p>

</div>

<div class="form-card">

    <?php if (!empty($errors)): ?>

        <div class="alert error">

            <ul>

                <?php foreach ($errors as $err): ?>

                    <li><?= e($err) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>

    <form method="post"
          action="<?= e(url('users/create')) ?>"
          class="form-grid"
          data-validate>

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label class="wide">

            Username

            <input type="text"
                   name="username"
                   minlength="3"
                   maxlength="60"
                   required
                   value="<?= e($d['username']) ?>">

        </label>

        <label class="wide">

            Email address

            <input type="email"
                   name="email"
                   maxlength="150"
                   required
                   value="<?= e($d['email']) ?>">

        </label>

        <label>

            Password

            <input type="password"
                   name="password"
                   minlength="8"
                   required
                   autocomplete="new-password">

        </label>

        <label>

            Confirm password

            <input type="password"
                   name="confirm_password"
                   minlength="8"
                   required
                   autocomplete="new-password">

        </label>

        <label class="wide">

            Account Role

            <select name="role" required>

                <?php if (is_main_admin()): ?>

                    <option value="staff"
                        <?= $d['role'] === 'staff' ? 'selected' : '' ?>>
                        Staff
                    </option>

                    <option value="admin"
                        <?= $d['role'] === 'admin' ? 'selected' : '' ?>>
                        Administrator
                    </option>

                <?php else: ?>

                    <option value="staff" selected>
                        Staff
                    </option>

                <?php endif; ?>

            </select>

        </label>

        <div class="form-actions wide">

            <a class="btn secondary" href="<?= e(url('users')) ?>">
                Cancel
            </a>

            <button class="btn primary" type="submit">
                Create Account
            </button>

        </div>

    </form>

</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
