<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Services</h1>
    <div class="stack-actions">
        <input class="input admin-search" type="search" placeholder="Search services..." data-table-filter="services-table">
        <a class="btn btn-primary" href="<?= url('/admin/services/create') ?>">Add Service</a>
    </div>
</div>
<div class="card admin-list-card">
<table class="table" id="services-table">
    <thead><tr><th>Name</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($services as $service): ?>
        <tr>
            <td><?= e($service['name']) ?></td>
            <td><span class="badge <?= $service['status'] === 'published' ? 'badge-success' : 'badge-warn' ?>"><?= e($service['status']) ?></span></td>
            <td class="stack-actions">
                <a class="btn btn-outline btn-icon" href="<?= url('/admin/services/' . (int) $service['id'] . '/edit') ?>" aria-label="Edit service" title="Edit">
                    <span aria-hidden="true">&#9998;</span>
                    <span class="sr-only">Edit</span>
                </a>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <form method="POST" action="<?= url('/admin/services/' . (int) $service['id'] . '/delete') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-dark btn-icon" type="submit" onclick="return confirm('Delete this service?')" aria-label="Delete service" title="Delete">
                            <span aria-hidden="true">&#128465;</span>
                            <span class="sr-only">Delete</span>
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$services): ?>
        <tr><td colspan="3">No services found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
