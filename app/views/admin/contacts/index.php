<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Contact Messages</h1>
    <input class="input admin-search" type="search" placeholder="Search contacts..." data-table-filter="contacts-table">
</div>
<div class="card admin-list-card">
<table class="table" id="contacts-table">
    <thead><tr><th>From</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($contacts as $contact): ?>
        <tr>
            <td>
                <strong><?= e($contact['name']) ?></strong><br>
                <?= e($contact['email']) ?><br>
                <?= e($contact['phone']) ?>
            </td>
            <td><?= nl2br(e($contact['message'])) ?></td>
            <td><?= (int) $contact['is_read'] === 1 ? 'Read' : 'Unread' ?></td>
            <td class="stack-actions">
                <?php if ((int) $contact['is_read'] === 0): ?>
                    <form method="POST" action="<?= url('/admin/contacts/' . (int) $contact['id'] . '/read') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-outline btn-icon" type="submit" aria-label="Mark as read" title="Mark as read">
                            <span aria-hidden="true">&#10003;</span>
                            <span class="sr-only">Mark Read</span>
                        </button>
                    </form>
                <?php endif; ?>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <form method="POST" action="<?= url('/admin/contacts/' . (int) $contact['id'] . '/delete') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-dark btn-icon" type="submit" onclick="return confirm('Delete this message?')" aria-label="Delete message" title="Delete">
                            <span aria-hidden="true">&#128465;</span>
                            <span class="sr-only">Delete</span>
                        </button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
