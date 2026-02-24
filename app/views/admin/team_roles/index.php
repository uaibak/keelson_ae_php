<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Team Roles</h1>
    <div class="stack-actions">
        <input class="input admin-search" type="search" placeholder="Search roles..." data-table-filter="teamroles-table">
        <a class="btn btn-primary" href="<?= url('/admin/team-roles/create') ?>">Add Role</a>
    </div>
</div>
<div class="card admin-list-card">
<table class="table" id="teamroles-table">
    <thead><tr><th>Name</th><th>Role</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($roles as $role): ?>
        <tr>
            <td><?= e($role['name']) ?></td>
            <td><?= e($role['role_title']) ?></td>
            <td><?= (int) $role['display_order'] ?></td>
            <td><span class="badge <?= $role['status'] === 'published' ? 'badge-success' : 'badge-warn' ?>"><?= e($role['status']) ?></span></td>
            <td class="stack-actions">
                <a class="btn btn-outline btn-icon" href="<?= url('/admin/team-roles/' . (int) $role['id'] . '/edit') ?>" aria-label="Edit role" title="Edit">
                    <span aria-hidden="true">&#9998;</span>
                    <span class="sr-only">Edit</span>
                </a>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <form method="POST" action="<?= url('/admin/team-roles/' . (int) $role['id'] . '/delete') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-dark btn-icon" type="submit" onclick="return confirm('Delete this role?')" aria-label="Delete role" title="Delete">
                            <span aria-hidden="true">&#128465;</span>
                            <span class="sr-only">Delete</span>
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$roles): ?>
        <tr><td colspan="5">No team roles found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
