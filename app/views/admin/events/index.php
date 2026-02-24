<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Events</h1>
    <div class="stack-actions">
        <input class="input admin-search" type="search" placeholder="Search events..." data-table-filter="events-table">
        <a class="btn btn-primary" href="<?= url('/admin/events/create') ?>">Add Event</a>
    </div>
</div>
<div class="card admin-list-card">
<table class="table" id="events-table">
    <thead><tr><th>Title</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($events as $event): ?>
        <tr>
            <td><?= e($event['title']) ?></td>
            <td><?= e($event['event_date']) ?></td>
            <td><span class="badge <?= $event['status'] === 'published' ? 'badge-success' : 'badge-warn' ?>"><?= e($event['status']) ?></span></td>
            <td class="stack-actions">
                <a class="btn btn-outline btn-icon" href="<?= url('/admin/events/' . $event['slug'] . '/edit') ?>" aria-label="Edit event" title="Edit">
                    <span aria-hidden="true">&#9998;</span>
                    <span class="sr-only">Edit</span>
                </a>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <form method="POST" action="<?= url('/admin/events/' . $event['slug'] . '/delete') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-dark btn-icon" type="submit" onclick="return confirm('Delete this event?')" aria-label="Delete event" title="Delete">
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
