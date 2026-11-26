<?php

$pageTitle = 'Create account';
$route = 'register';

require __DIR__ . '/../layout/header.php';

?>

<section class="auth-wrap">

    <div class="auth-card">

        <div class="auth-icon">♥</div>

        <p class="eyebrow">GET STARTED</p>

        <h1>Create your account</h1>

        <p class="muted">
            The first registered account becomes the administrator.
        </p>

        <?php if ($error): ?>

            <div class="alert error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="post" action="<?= e(url('register')) ?>" class="form-stack">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <label>
                Username
                <input
                    type="text"
                    name="username"
                    required
                    minlength="3"
                    maxlength="60"
                    autocomplete="username"
                >
            </label>

            <label>
                Email address
                <input
                    type="email"
                    name="email"
                    required
                    maxlength="150"
                    autocomplete="email"
                >
            </label>

            <label>
                Password
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                >
                <small>At least 8 characters.</small>
            </label>

            <button class="btn primary full" type="submit">
                Create account
            </button>

        </form>

        <p class="auth-switch">
            Already registered?
            <a href="<?= e(url('login')) ?>">Sign in</a>
        </p>

    </div>

</section>

<?php

require __DIR__ . '/../layout/footer.php';

?>