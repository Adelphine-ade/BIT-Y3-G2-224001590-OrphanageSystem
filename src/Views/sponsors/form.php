<?php

$editing = isset($id) && $id;

$pageTitle = $editing ? 'Edit sponsor' : 'Add sponsor';

require __DIR__ . '/../layout/header.php';

?>

<div class="page-heading">

    <p class="eyebrow">COMMUNITY SUPPORT</p>

    <h1><?= $editing ? 'Edit sponsor' : 'Add a sponsor' ?></h1>

    <p class="muted">
        Enter the sponsor's contact information.
    </p>

</div>

<div class="form-card">

    <?php if ($errors): ?>

        <div class="alert error">

            <ul>

                <?php foreach ($errors as $err): ?>

                    <li><?= e($err) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>

    <form method="post" class="form-grid" data-validate>

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label class="wide">
            Full name

            <input
                name="full_name"
                required
                maxlength="150"
                value="<?= e($sponsor['full_name'] ?? '') ?>"
            >
        </label>

        <label>
            Email address

            <input
                type="email"
                name="email"
                required
                maxlength="150"
                value="<?= e($sponsor['email'] ?? '') ?>"
            >
        </label>

        <label>
            Phone number

            <input
                name="phone"
                required
                maxlength="30"
                value="<?= e($sponsor['phone'] ?? '') ?>"
            >
        </label>

        <label class="wide">
            Country

            <input
                name="country"
                required
                maxlength="100"
                value="<?= e($sponsor['country'] ?? '') ?>"
            >
        </label>

        <div class="form-actions wide">

            <a
                class="btn secondary"
                href="<?= e(url('sponsors')) ?>"
            >
                Cancel
            </a>

            <button class="btn primary" type="submit">
                <?= $editing ? 'Save changes' : 'Add sponsor' ?>
            </button>

        </div>

    </form>

</div>

<?php

require __DIR__ . '/../layout/footer.php';

?>