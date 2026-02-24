<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Project Detail</span>
        <h1 class="section-title mb-sm"><?= e($project['title']) ?></h1>
        <p class="lead">Detailed scope, lifecycle status, and delivery metadata.</p>
        <div class="project-detail-top-meta">
            <span class="badge"><?= e(ucfirst((string) ($project['project_status'] ?? 'ongoing'))) ?></span>
            <span><?= e((string) ($project['industry'] ?? '')) ?></span>
            <span><?= e((string) ($project['location'] ?? '')) ?></span>
        </div>
    </div>
</section>
<section class="section">
    <div class="container card project-detail-shell">
        <?php if (!empty($galleryImages)): ?>
            <div class="carousel project-gallery-carousel" data-carousel>
                <div class="carousel-track">
                    <?php foreach ($galleryImages as $idx => $img): ?>
                        <div class="carousel-slide<?= $idx === 0 ? ' is-active' : '' ?>" data-carousel-slide>
                            <img class="carousel-image" src="<?= e(uploadsUrl($img)) ?>" alt="<?= e($project['title']) ?> image <?= (int) ($idx + 1) ?>" loading="lazy" decoding="async">
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (count($galleryImages) > 1): ?>
                    <button type="button" class="carousel-btn carousel-btn-prev" data-carousel-prev aria-label="Previous image">&lsaquo;</button>
                    <button type="button" class="carousel-btn carousel-btn-next" data-carousel-next aria-label="Next image">&rsaquo;</button>
                    <div class="carousel-dots">
                        <?php foreach ($galleryImages as $idx => $_): ?>
                            <button type="button" class="carousel-dot<?= $idx === 0 ? ' is-active' : '' ?>" data-carousel-dot="<?= (int) $idx ?>" aria-label="Go to image <?= (int) ($idx + 1) ?>"></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="split-panels project-detail-grid">
            <article class="project-detail-main">
                <h2>Project Overview</h2>
                <p><?= nl2br(e($project['description'])) ?></p>
                <?php if (!empty($project['services_provided'])): ?>
                    <h3>Scope of Work</h3>
                    <p><?= nl2br(e((string) $project['services_provided'])) ?></p>
                <?php endif; ?>
            </article>
            <aside class="project-detail-aside">
                <h3>Project Information</h3>
                <ul class="meta-list">
                    <li><span>Status</span><strong><?= e(ucfirst((string) ($project['project_status'] ?? 'ongoing'))) ?></strong></li>
                    <li><span>Industry</span><strong><?= e($project['industry']) ?></strong></li>
                    <li><span>Location</span><strong><?= e($project['location']) ?></strong></li>
                    <li><span>Year</span><strong><?= e((string) $project['year']) ?></strong></li>
                    <li>
                        <span>Timeline</span>
                        <strong>
                            <?= e(!empty($project['start_date']) ? (string) $project['start_date'] : 'N/A') ?>
                            -
                            <?= e(!empty($project['end_date']) ? (string) $project['end_date'] : 'Present') ?>
                        </strong>
                    </li>
                    <li><span>Client</span><strong><?= e($project['client']) ?></strong></li>
                </ul>
                <div class="project-detail-actions">
                    <a class="btn btn-primary" href="<?= url('/contact') ?>">Request Similar Project</a>
                    <a class="btn btn-outline" href="<?= url('/projects') ?>">Back to Projects</a>
                </div>
            </aside>
        </div>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
