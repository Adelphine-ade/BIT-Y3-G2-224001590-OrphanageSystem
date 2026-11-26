<?php
$isEdit = isset($donation) && $donation !== null;
$pageTitle = $isEdit ? 'Edit donation' : 'Record donation';

require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading">
    <p class="eyebrow">CONTRIBUTIONS</p>

    <h1><?= $isEdit ? 'Edit donation' : 'Record a donation' ?></h1>

    <p class="muted">
        <?= $isEdit
            ? 'Update the donation information.'
            : 'Connect the contribution to a sponsor and, if applicable, a child.' ?>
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

    <?php if (!$sponsors): ?>
        <div class="alert error">
            Add a sponsor before recording a donation.
            <a href="<?= e(url('sponsors/create')) ?>">Add sponsor</a>
        </div>
    <?php endif; ?>

    <form method="post" class="form-grid" data-validate>

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label class="wide">
            Sponsor

            <select name="sponsor_id" required>
                <option value="">Select sponsor</option>

                <?php foreach ($sponsors as $s): ?>
                    <option value="<?= (int)$s['sponsor_id'] ?>"
                        <?= (string)($d['sponsor_id'] ?? '') === (string)$s['sponsor_id'] ? 'selected' : '' ?>>
                        <?= e($s['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="wide">
            Child (optional)

            <select name="child_id">
                <option value="0">General support / not assigned</option>

                <?php foreach ($children as $c): ?>
                    <option value="<?= (int)$c['child_id'] ?>"
                        <?= (string)($d['child_id'] ?? '0') === (string)$c['child_id'] ? 'selected' : '' ?>>
                        <?= e($c['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Amount

            <input type="number"
                   name="amount"
                   min="0.01"
                   max="9999999999.99"
                   step="0.01"
                   required
                   value="<?= e((string)($d['amount'] ?? '')) ?>">
        </label>

        <label>
            Donation date

            <input type="date"
                   name="donated_at"
                   required
                   value="<?= e(substr((string)($d['donated_at'] ?? date('Y-m-d')), 0, 10)) ?>">
        </label>

        <label class="wide">
            Purpose

            <input name="purpose"
                   maxlength="255"
                   required
                   value="<?= e($d['purpose'] ?? '') ?>">
        </label>

        <div class="form-actions wide">
            <a class="btn secondary" href="<?= e(url('donations')) ?>">
                Cancel
            </a>

            <button class="btn primary" type="submit"
                    <?= !$sponsors ? 'disabled' : '' ?>>
                <?= $isEdit ? 'Update donation' : 'Save donation' ?>
            </button>
        </div>

    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
