<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Clients</h1>
    <div class="stack-actions">
        <input class="input admin-search" type="search" placeholder="Search clients..." data-table-filter="clients-table">
        <a class="btn btn-primary" href="<?= url('/admin/clients/create') ?>">Add Client</a>
    </div>
</div>
<div class="card admin-list-card">
<table class="table" id="clients-table">
    <thead><tr><th>Name</th><th>Website</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($clients as $client): ?>
        <tr>
            <td><?= e($client['name']) ?></td>
            <td>
                <?php if (!empty($client['website'])): ?>
                    <a href="<?= e($client['website']) ?>" target="_blank" rel="noopener noreferrer"><?= e($client['website']) ?></a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><span class="badge <?= $client['status'] === 'published' ? 'badge-success' : 'badge-warn' ?>"><?= e($client['status']) ?></span></td>
            <td class="stack-actions">
                <a class="btn btn-outline btn-icon" href="<?= url('/admin/clients/' . (int) $client['id'] . '/edit') ?>" aria-label="Edit client" title="Edit">
                    <span aria-hidden="true">&#9998;</span>
                    <span class="sr-only">Edit</span>
                </a>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <form method="POST" action="<?= url('/admin/clients/' . (int) $client['id'] . '/delete') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-dark btn-icon" type="submit" onclick="return confirm('Delete this client?')" aria-label="Delete client" title="Delete">
                            <span aria-hidden="true">&#128465;</span>
                            <span class="sr-only">Delete</span>
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$clients): ?>
        <tr><td colspan="4">No clients found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
