<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Event Detail</span>
        <h1 class="section-title mb-sm"><?= e($event['title']) ?></h1>
        <p class="lead">Event overview and schedule details.</p>
    </div>
</section>
<section class="section">
    <div class="container split-panels">
        <article class="card">
            <p><?= nl2br(e($event['description'])) ?></p>
        </article>
        <aside class="card">
            <h3>Event Details</h3>
            <ul class="meta-list">
                <li><span>Date</span><strong><?= e($event['event_date']) ?></strong></li>
                <li><span>Location</span><strong><?= e($event['location']) ?></strong></li>
            </ul>
        </aside>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
