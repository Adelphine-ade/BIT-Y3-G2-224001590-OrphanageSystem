<?php

$pageTitle = 'Sign in';
$route = 'login';

require __DIR__ . '/../layout/header.php';

?>

<section class="auth-wrap">

    <div class="auth-card">

        <div class="auth-icon">♥</div>

        <p class="eyebrow">WELCOME BACK</p>

        <h1>Sign in to CareBridge</h1>

        <p class="muted">
            Manage care records and community support in one place.
        </p>

        <?php if ($error): ?>

            <div class="alert error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form
            method="post"
            action="<?= e(url('login')) ?>"
            class="form-stack"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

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
                    autocomplete="current-password"
                >
            </label>

            <button class="btn primary full" type="submit">
                Sign in
            </button>

        </form>

        <p class="auth-switch">
            New here?
            <a href="<?= e(url('register')) ?>">Create an account</a>
        </p>

    </div>

</section>

<?php

require __DIR__ . '/../layout/footer.php';

?>