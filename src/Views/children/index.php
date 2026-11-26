<?php
$pageTitle = 'Children';
$q = $q ?? ($_GET['q'] ?? '');

require __DIR__ . '/../layout/header.php';
?>

<div class="page-heading split">
    <div>
        <p class="eyebrow">CARE RECORDS</p>
        <h1>Children</h1>
        <p class="muted">Manage the children registered in the orphanage.</p>
    </div>

    <a class="btn primary" href="<?= e(url('children/create')) ?>">
        ＋ Add child
    </a>
</div>

<div class="toolbar">
    <form method="GET" action="<?= e(url('children')) ?>" class="search-box">
        <label for="childSearch">⌕</label>
        <input
            id="childSearch"
            name="q"
            type="search"
            placeholder="Search children by name..."
            value="<?= e($q) ?>"
            autocomplete="off"
        >
    </form>

    <span class="muted" id="searchStatus">
        <?= count($children) ?> records
    </span>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Child ID</th>
                    <th>Child Name</th>
                    <th>Date of birth</th>
                    <th>Gender</th>
                    <th>Admission date</th>
                    <th>Health notes</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="childrenRows">
                <?php foreach ($children as $child): ?>
                    <tr>
                        <td><?= (int)$child['child_id'] ?></td>

                        <td>
                            <strong><?= e($child['full_name']) ?></strong>
                        </td>

                        <td><?= e($child['dob']) ?></td>

                        <td>
                            <span class="pill">
                                <?= e($child['gender']) ?>
                            </span>
                        </td>

                        <td><?= e($child['admission_date']) ?></td>

                        <td class="notes-cell">
                            <?= e($child['health_notes'] ?: '—') ?>
                        </td>

                        <td>
                            <div class="actions">
                                <a class="btn action-edit" href="<?= e(url('children/edit', ['id' => $child['child_id']])) ?>">Edit</a>

                                <form method="post"
                                      action="<?= e(url('children/delete')) ?>"
                                      onsubmit="return confirm('Delete this child record?')">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$child['child_id'] ?>">

                                    <button class="btn action-delete" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="emptyChildren"
         class="empty-state"
         <?= count($children) ? 'hidden' : '' ?>>
        No child records found.
    </div>
</div>

<script>
window.CAREBRIDGE_CSRF = <?= json_encode(csrf_token()) ?>;
window.CHILD_SEARCH_URL = <?= json_encode(url('api/children-search')) ?>;
window.CHILD_EDIT_URL = <?= json_encode(url('children/edit')) ?>;
window.CHILD_DELETE_URL = <?= json_encode(url('children/delete')) ?>;
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
