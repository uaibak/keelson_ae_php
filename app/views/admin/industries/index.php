<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Industries</h1>
    <div class="stack-actions">
        <input class="input admin-search" type="search" placeholder="Search industries..." data-table-filter="industries-table">
        <a class="btn btn-primary" href="<?= url('/admin/industries/create') ?>">Add Industry</a>
    </div>
</div>
<div class="card admin-list-card">
<table class="table" id="industries-table">
    <thead><tr><th>Name</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($industries as $industry): ?>
        <tr>
            <td><?= e($industry['name']) ?></td>
            <td><span class="badge <?= $industry['status'] === 'published' ? 'badge-success' : 'badge-warn' ?>"><?= e($industry['status']) ?></span></td>
            <td class="stack-actions">
                <a class="btn btn-outline btn-icon" href="<?= url('/admin/industries/' . (int) $industry['id'] . '/edit') ?>" aria-label="Edit industry" title="Edit">
                    <span aria-hidden="true">&#9998;</span>
                    <span class="sr-only">Edit</span>
                </a>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <form method="POST" action="<?= url('/admin/industries/' . (int) $industry['id'] . '/delete') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-dark btn-icon" type="submit" onclick="return confirm('Delete this industry?')" aria-label="Delete industry" title="Delete">
                            <span aria-hidden="true">&#128465;</span>
                            <span class="sr-only">Delete</span>
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$industries): ?>
        <tr><td colspan="3">No industries found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
