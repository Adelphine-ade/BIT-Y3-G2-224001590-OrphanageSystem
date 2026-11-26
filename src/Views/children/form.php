<?php

$editing = isset($id) && $id;

$pageTitle = $editing ? 'Edit child' : 'Register child';

require __DIR__ . '/../layout/header.php';

?>

<div class="page-heading">

    <p class="eyebrow">CHILD RECORDS</p>

    <h1>
        <?= $editing ? 'Edit child details' : 'Register a child' ?>
    </h1>

    <p class="muted">
        Enter accurate information in the fields below.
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
                value="<?= e($child['full_name'] ?? '') ?>"
            >
        </label>

        <label>
            Date of birth

            <input
                type="date"
                name="dob"
                required
                max="<?= date('Y-m-d') ?>"
                value="<?= e($child['dob'] ?? '') ?>"
            >
        </label>

        <label>
            Gender

            <select name="gender" required>

                <option value="">Select gender</option>

                <?php foreach (['Male', 'Female'] as $g): ?>

                    <option <?= ($child['gender'] ?? '') === $g ? 'selected' : '' ?>>
                        <?= e($g) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </label>

        <label>
            Admission date

            <input
                type="date"
                name="admission_date"
                required
                value="<?= e($child['admission_date'] ?? date('Y-m-d')) ?>"
            >
        </label>

        <label class="wide">
            Health notes

            <small>(Keep sensitive details private.)</small>

            <textarea
                name="health_notes"
                rows="4"
                maxlength="5000"
            ><?= e($child['health_notes'] ?? '') ?></textarea>

        </label>

        <div class="form-actions wide">

            <a
                class="btn secondary"
                href="<?= e(url('children')) ?>"
            >
                Cancel
            </a>

            <button class="btn primary" type="submit">
                <?= $editing ? 'Save changes' : 'Register child' ?>
            </button>

        </div>

    </form>

</div>

<?php

require __DIR__ . '/../layout/footer.php';

?>