<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Projects</h1>
    <div class="stack-actions">
        <input class="input admin-search" type="search" placeholder="Search projects..." data-table-filter="projects-table">
        <a class="btn btn-primary" href="<?= url('/admin/projects/create') ?>">Add Project</a>
    </div>
</div>
<div class="card admin-list-card">
<table class="table" id="projects-table">
    <thead><tr><th>Title</th><th>Industry</th><th>Project Status</th><th>Start Date</th><th>End Date</th><th>Visibility</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($projects as $project): ?>
        <tr>
            <td><?= e($project['title']) ?></td>
            <td><?= e($project['industry']) ?></td>
            <td><span class="badge"><?= e(ucfirst((string) ($project['project_status'] ?? 'ongoing'))) ?></span></td>
            <td><?= e(!empty($project['start_date']) ? (string) $project['start_date'] : '-') ?></td>
            <td><?= e(!empty($project['end_date']) ? (string) $project['end_date'] : 'Present') ?></td>
            <td><span class="badge <?= $project['status'] === 'published' ? 'badge-success' : 'badge-warn' ?>"><?= e($project['status']) ?></span></td>
            <td class="stack-actions">
                <a class="btn btn-outline btn-icon" href="<?= url('/admin/projects/' . $project['slug'] . '/edit') ?>" aria-label="Edit project" title="Edit">
                    <span aria-hidden="true">&#9998;</span>
                    <span class="sr-only">Edit</span>
                </a>
                <?php if (Auth::hasRole('super_admin')): ?>
                    <form method="POST" action="<?= url('/admin/projects/' . $project['slug'] . '/delete') ?>">
                        <?= Csrf::input() ?>
                        <button class="btn btn-dark btn-icon" type="submit" onclick="return confirm('Delete this project?')" aria-label="Delete project" title="Delete">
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
