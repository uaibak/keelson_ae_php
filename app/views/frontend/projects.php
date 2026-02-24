<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Portfolio</span>
        <h1 class="section-title mb-sm">Projects</h1>
        <p class="lead">A structured view of planned, ongoing, and completed projects across KEELSON delivery sectors.</p>
    </div>
</section>
<section class="section">
    <div class="container projects-shell">
        <?php
            $statusLabels = ['planned' => 'Planned', 'ongoing' => 'Ongoing', 'completed' => 'Completed'];
            $featuredProject = $projects[0] ?? null;
            $otherProjects = count($projects) > 1 ? array_slice($projects, 1) : [];
        ?>
        <form method="GET" class="card projects-filter">
            <div class="projects-filter-grid">
                <div>
                    <label for="industry">Industry</label>
                    <select class="select" id="industry" name="industry">
                        <option value="">All industries</option>
                        <?php foreach ($industries as $item): ?>
                            <?php $industry = (string) ($item['name'] ?? ''); ?>
                            <option value="<?= e($industry) ?>" <?= $selectedIndustry === $industry ? 'selected' : '' ?>><?= e($industry) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="project_status">Status</label>
                    <select class="select" id="project_status" name="project_status">
                        <option value="">All statuses</option>
                        <option value="planned" <?= ($selectedProjectStatus ?? null) === 'planned' ? 'selected' : '' ?>>Planned</option>
                        <option value="ongoing" <?= ($selectedProjectStatus ?? null) === 'ongoing' ? 'selected' : '' ?>>Ongoing</option>
                        <option value="completed" <?= ($selectedProjectStatus ?? null) === 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>
                <div class="projects-filter-actions">
                    <button class="btn btn-dark" type="submit">Apply Filters</button>
                    <a class="btn btn-outline" href="<?= url('/projects') ?>">Reset</a>
                </div>
            </div>
            <p class="projects-result-note"><?= e((string) count($projects)) ?> projects matched your filters.</p>
        </form>

        <div class="projects-status-strip">
            <?php foreach ($statusLabels as $statusKey => $statusLabel): ?>
                <article class="card projects-status-card">
                    <span class="projects-status-label"><?= e($statusLabel) ?></span>
                    <strong><?= e((string) count($categorizedProjects[$statusKey] ?? [])) ?></strong>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($featuredProject): ?>
            <article class="card project-spotlight">
                <div class="media-frame media-frame-project home-feature-media">
                    <img class="media media-project" src="<?= e(uploadsUrl($featuredProject['featured_image'])) ?>" alt="<?= e($featuredProject['title']) ?>" loading="lazy" decoding="async" data-media>
                </div>
                <div>
                    <p class="home-chip"><?= e($featuredProject['industry'] ?? 'Engineering') ?></p>
                    <h2><?= e($featuredProject['title']) ?></h2>
                    <p><?= e(substr((string) $featuredProject['description'], 0, 260)) ?>...</p>
                    <p><span class="badge"><?= e(ucfirst((string) ($featuredProject['project_status'] ?? 'ongoing'))) ?></span></p>
                    <a class="btn btn-primary" href="<?= url('/projects/' . $featuredProject['slug']) ?>">View Case Study</a>
                </div>
            </article>
        <?php endif; ?>

        <?php if ($otherProjects): ?>
            <div class="grid grid-3">
                <?php foreach ($otherProjects as $project): ?>
                    <article class="card project-card-clean">
                        <div class="media-frame media-frame-project">
                            <img class="media media-project" src="<?= e(uploadsUrl($project['featured_image'])) ?>" alt="<?= e($project['title']) ?>" loading="lazy" decoding="async" data-media>
                        </div>
                        <p class="project-meta-row">
                            <span><?= e($project['industry']) ?></span>
                            <span class="badge"><?= e(ucfirst((string) ($project['project_status'] ?? 'ongoing'))) ?></span>
                        </p>
                        <h3><?= e($project['title']) ?></h3>
                        <a class="btn btn-outline" href="<?= url('/projects/' . $project['slug']) ?>">Read Details</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php elseif (!$featuredProject): ?>
            <article class="card empty-state">
                <h3>No published projects found</h3>
                <p>Projects will appear here once published from CMS.</p>
            </article>
        <?php endif; ?>

        <section class="section">
            <div class="section-head">
                <h2 class="section-title">Status Overview</h2>
                <p>Quickly scan projects grouped by lifecycle stage.</p>
            </div>
            <div class="projects-lanes">
                <?php foreach ($statusLabels as $statusKey => $statusLabel): ?>
                    <article class="card projects-lane">
                        <h3><?= e($statusLabel) ?></h3>
                        <?php $laneItems = $categorizedProjects[$statusKey] ?? []; ?>
                        <?php if ($laneItems): ?>
                            <ul class="projects-mini-list">
                                <?php foreach (array_slice($laneItems, 0, 4) as $item): ?>
                                    <li>
                                        <a href="<?= url('/projects/' . $item['slug']) ?>"><?= e($item['title']) ?></a>
                                        <small><?= e($item['industry']) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="projects-muted">No <?= strtolower($statusLabel) ?> projects yet.</p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section pt-sm">
            <div class="section-head">
                <h2 class="section-title">Timeline</h2>
                <p>Most recent milestones from project start/end dates.</p>
            </div>
            <div class="project-timeline-simple">
                <?php foreach ($timelineProjects as $item): ?>
                    <?php
                        $startTs = !empty($item['start_date']) ? strtotime((string) $item['start_date']) : false;
                        $endTs = !empty($item['end_date']) ? strtotime((string) $item['end_date']) : false;
                    ?>
                    <article class="card project-timeline-node">
                        <div class="home-timeline-date">
                            <?= e($startTs ? date('M Y', $startTs) : ((string) ($item['year'] ?? 'N/A'))) ?>
                        </div>
                        <div>
                            <h3><?= e($item['title']) ?></h3>
                            <p class="projects-muted">
                                <?= e($startTs ? date('d M Y', $startTs) : 'N/A') ?> to <?= e($endTs ? date('d M Y', $endTs) : 'Present') ?>
                            </p>
                            <p><span class="badge"><?= e(ucfirst((string) ($item['project_status'] ?? 'ongoing'))) ?></span></p>
                        </div>
                        <a class="btn btn-outline" href="<?= url('/projects/' . $item['slug']) ?>">Open</a>
                    </article>
                <?php endforeach; ?>
                <?php if (!$timelineProjects): ?>
                    <article class="card empty-state">
                        <h3>No timeline entries available</h3>
                        <p>Add project start/end dates from CMS to build this timeline.</p>
                    </article>
                <?php endif; ?>
            </div>
        </section>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
