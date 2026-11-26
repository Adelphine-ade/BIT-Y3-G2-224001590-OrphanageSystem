<?php
$pageTitle = 'Donations';
$q = $q ?? ($_GET['q'] ?? '');
require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading split">
    <div>
        <p class="eyebrow">CONTRIBUTIONS</p>
        <h1>Donations</h1>
        <p class="muted">Manage contributions recorded for the orphanage.</p>
    </div>

    <a class="btn primary" href="<?= e(url('donations/create')) ?>">
        + Record donation
    </a>
</div>

<div class="toolbar">
    <form method="GET" action="<?= e(url('donations')) ?>" class="search-box">
        <label for="donationSearch">⌕</label>
        <input
            id="donationSearch"
            name="q"
            type="search"
            placeholder="Search by sponsor, child, purpose or amount..."
            value="<?= e($q) ?>"
            autocomplete="off"
        >
    </form>

    <span class="muted" id="donationSearchStatus">
        <?= count($donations) ?> records
    </span>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Donation ID</th>
                    <th>Date</th>
                    <th>Sponsor</th>
                    <th>For child</th>
                    <th>Amount</th>
                    <th>Purpose</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="donationsRows">
                <?php foreach ($donations as $d): ?>
                    <tr>
                        <td><?= (int)$d['donation_id'] ?></td>

                        <td><?= e($d['donated_at']) ?></td>

                        <td>
                            <strong><?= e($d['sponsor_name']) ?></strong>
                        </td>

                        <td>
                            <?= e($d['child_name'] ?? 'General support') ?>
                        </td>

                        <td class="amount">
                            <?= e(number_format((float)$d['amount'], 2)) ?>
                        </td>

                        <td><?= e($d['purpose']) ?></td>

                        <td>
                            <div class="actions">
                                <a class="btn action-edit" href="<?= e(url('donations/edit', ['id' => $d['donation_id']])) ?>">Edit</a>

                                <form method="post"
                                      action="<?= e(url('donations/delete')) ?>"
                                      onsubmit="return confirm('Delete this donation?')">

                                    <input type="hidden" name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden" name="id"
                                           value="<?= (int)$d['donation_id'] ?>">

                                    <button class="btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="emptyDonations" class="empty-state"
         <?= count($donations) ? 'hidden' : '' ?>>
        No donations found.
    </div>
</div>
<script>
window.CAREBRIDGE_CSRF = <?= json_encode(csrf_token()) ?>;
window.DONATION_SEARCH_URL = <?= json_encode(url('api/donations-search')) ?>;
window.DONATION_EDIT_URL = <?= json_encode(url('donations/edit')) ?>;
window.DONATION_DELETE_URL = <?= json_encode(url('donations/delete')) ?>;
</script>


<?php require __DIR__ . '/../layout/footer.php'; ?>

