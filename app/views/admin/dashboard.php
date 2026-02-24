<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<div class="admin-toolbar">
    <h1>Dashboard</h1>
</div>
<div class="quick-stat-grid mb-sm">
    <div class="card"><h3>Projects</h3><p><?= (int) $projectCount ?></p></div>
    <div class="card"><h3>Events</h3><p><?= (int) $eventCount ?></p></div>
    <div class="card"><h3>Services</h3><p><?= (int) $serviceCount ?></p></div>
    <div class="card"><h3>Team Roles</h3><p><?= (int) $teamRoleCount ?></p></div>
    <div class="card"><h3>Industries</h3><p><?= (int) $industryCount ?></p></div>
    <div class="card"><h3>Clients</h3><p><?= (int) $clientCount ?></p></div>
    <div class="card"><h3>Contacts</h3><p><?= (int) $contactCount ?></p></div>
</div>
<div class="grid grid-2">
    <div class="card"><h3>Recent Contacts</h3><?php foreach ($recentContacts as $item): ?><p><?= e($item['name']) ?> - <?= e($item['email']) ?></p><?php endforeach; ?><?php if (!$recentContacts): ?><p>No recent contacts.</p><?php endif; ?></div>
    <div class="card"><h3>Recent Projects</h3><?php foreach ($recentProjects as $item): ?><p><?= e($item['title']) ?></p><?php endforeach; ?><?php if (!$recentProjects): ?><p>No recent projects.</p><?php endif; ?></div>
</div>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
