<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Calendar</span>
        <h1 class="section-title mb-sm">Upcoming Events</h1>
        <p class="lead">Track company programs, technical forums, and stakeholder activities in one place.</p>
    </div>
</section>
<section class="section pt-sm">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Event Schedule</h2>
            <p>Stay informed about upcoming KEELSON events and technical forums.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach ($events as $event): ?>
                <article class="card">
                    <h3><?= e($event['title']) ?></h3>
                    <p><strong>Date:</strong> <?= e($event['event_date']) ?></p>
                    <p><strong>Location:</strong> <?= e($event['location']) ?></p>
                    <a class="btn btn-outline" href="<?= url('/events/' . $event['slug']) ?>">Read More</a>
                </article>
            <?php endforeach; ?>
            <?php if (!$events): ?>
                <article class="card empty-state">
                    <h3>No upcoming events available</h3>
                    <p>Publish events in CMS and they will appear automatically.</p>
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
