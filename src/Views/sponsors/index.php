<?php
$pageTitle = 'Sponsors';
$q = $q ?? ($_GET['q'] ?? '');
require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading split">
    <div>
        <p class="eyebrow">COMMUNITY SUPPORT</p>
        <h1>Sponsors</h1>
        <p class="muted">Keep contact details for people supporting the orphanage.</p>
    </div>
    <a class="btn primary" href="<?= e(url('sponsors/create')) ?>">
        + Add sponsor
    </a>
</div>

<div class="toolbar">
    <label class="search-box">
        ⌕
        <input
            id="sponsorSearch"
            type="search"
            placeholder="Search sponsors by name, email, phone or country..."
            value="<?= e($q) ?>"
            autocomplete="off"
        >
    </label>

    <span class="muted" id="sponsorSearchStatus">
        <?= count($sponsors) ?> records
    </span>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sponsor name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Country</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="sponsorsRows">
                <?php foreach ($sponsors as $s): ?>
                    <tr>
                        <td><?= (int)$s['sponsor_id'] ?></td>
                        <td><strong><?= e($s['full_name']) ?></strong></td>
                        <td><?= e($s['email']) ?></td>
                        <td><?= e($s['phone']) ?></td>
                        <td><?= e($s['country']) ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn action-edit" href="<?= e(url('sponsors/edit', ['id' => $s['sponsor_id']])) ?>">Edit</a>

                                <form method="POST"
                                      action="<?= e(url('sponsors/delete')) ?>"
                                      onsubmit="return confirm('Delete this sponsor?')">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$s['sponsor_id'] ?>">

                                    <button type="submit" class="btn action-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="emptySponsors"
         class="empty-state"
         <?= count($sponsors) ? 'hidden' : '' ?>>
        No sponsors found.
    </div>
</div>

<script>
window.CAREBRIDGE_CSRF = <?= json_encode(csrf_token()) ?>;
window.SPONSOR_SEARCH_URL = <?= json_encode(url('api/sponsors-search')) ?>;
window.SPONSOR_EDIT_URL = <?= json_encode(url('sponsors/edit')) ?>;
window.SPONSOR_DELETE_URL = <?= json_encode(url('sponsors/delete')) ?>;
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
