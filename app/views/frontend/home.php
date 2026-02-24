<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<?php $company = companyInfo(); ?>
<?php
$projectCount = count($projects ?? []);
$eventCount = count($events ?? []);
$clientCount = count($clients ?? []);
$industryCount = count($industries ?? []);
$teamCount = count($teamRoles ?? []);
?>
<section class="hero">
    <div class="container">
        <div class="home-hero-grid">
            <div>
                <h1 class="hero-title-xl"><?= e((string) ($company['tagline'] ?? 'Engineering Reliable Technical Services Across UAE')) ?></h1>
                <p class="hero-copy-max"><?= e((string) ($company['short_description'] ?? 'KEELSON Technical Services delivers mechanical, electrical, instrumentation, and project support solutions with corporate-grade quality and safety compliance.')) ?></p>
                <div class="home-hero-cta">
                    <a class="btn btn-primary" href="<?= url('/contact') ?>">Request a Consultation</a>
                    <a class="btn btn-outline" href="<?= url('/projects') ?>">Explore Projects</a>
                </div>
                <div class="kpi-row">
                    <?php if ($projectCount > 0): ?>
                        <article class="card">
                            <strong><?= $projectCount ?></strong>
                            <span>Active project highlights</span>
                        </article>
                    <?php endif; ?>
                    <?php if ($eventCount > 0): ?>
                        <article class="card">
                            <strong><?= $eventCount ?></strong>
                            <span>Upcoming programs</span>
                        </article>
                    <?php endif; ?>
                    <?php if ($clientCount > 0): ?>
                        <article class="card">
                            <strong><?= $clientCount ?></strong>
                            <span>Client organizations</span>
                        </article>
                    <?php endif; ?>
                </div>
            </div>
            <div class="home-hero-panel card">
                <h3 class="mt-0">Operational Snapshot</h3>
                <div class="home-hero-kpis">
                    <div><small>Established</small><strong><?= e((string) ($company['established_year'] ?? '2017')) ?></strong></div>
                    <div><small>Location</small><strong><?= e((string) ($company['location'] ?? 'Dubai, UAE')) ?></strong></div>
                    <div><small>Team Strength</small><strong><?= e((string) ($company['team_strength'] ?? '120+ professionals')) ?></strong></div>
                    <div><small>Leadership</small><strong><?= e((string) ($company['ceo_name'] ?? 'Muhammad Ajmal Noman')) ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($projectCount > 0 || $eventCount > 0 || $clientCount > 0 || $industryCount > 0): ?>
    <section class="section pt-md">
        <div class="container">
            <div class="home-proof-strip">
                <?php if ($projectCount > 0): ?>
                    <div class="card"><strong><?= $projectCount ?>+</strong><span>Recent Projects</span></div>
                <?php endif; ?>
                <?php if ($eventCount > 0): ?>
                    <div class="card"><strong><?= $eventCount ?>+</strong><span>Upcoming Events</span></div>
                <?php endif; ?>
                <?php if ($clientCount > 0): ?>
                    <div class="card"><strong><?= $clientCount ?>+</strong><span>Clients Supported</span></div>
                <?php endif; ?>
                <?php if ($industryCount > 0): ?>
                    <div class="card"><strong><?= $industryCount ?>+</strong><span>Industries Served</span></div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($industries)): ?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Industries We Support</h2>
            <p>We deploy specialized technical teams according to each industry's operational risk and compliance profile.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach ($industries as $industry): ?>
                <article class="card">
                    <h3><?= e($industry['name']) ?></h3>
                    <?php if (!empty($industry['description'])): ?>
                        <p><?= e($industry['description']) ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($projects)): ?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Project Spotlight</h2>
            <p>Recent delivery across planned, ongoing, and completed scopes.</p>
        </div>
        <?php $featuredProject = $projects[0] ?? null; ?>
        <?php if ($featuredProject): ?>
            <article class="card home-feature-project">
                <div class="media-frame media-frame-project home-feature-media">
                    <img class="media media-project" src="<?= e(uploadsUrl($featuredProject['featured_image'])) ?>" alt="<?= e($featuredProject['title']) ?>" loading="lazy" decoding="async" data-media>
                </div>
                <div>
                    <p class="home-chip"><?= e($featuredProject['industry'] ?? 'Engineering') ?></p>
                    <p><span class="badge"><?= e(ucfirst((string) ($featuredProject['project_status'] ?? 'ongoing'))) ?></span></p>
                    <h3><?= e($featuredProject['title']) ?></h3>
                    <p><?= e(substr((string) $featuredProject['description'], 0, 220)) ?>...</p>
                    <a class="btn btn-primary" href="<?= url('/projects/' . $featuredProject['slug']) ?>">View Full Case Study</a>
                </div>
            </article>
        <?php endif; ?>

        <?php if (count($projects) > 1): ?>
            <div class="grid grid-3 grid-mt">
                <?php foreach (array_slice($projects, 1) as $project): ?>
                    <article class="card">
                        <div class="media-frame media-frame-project">
                            <img class="media media-project" src="<?= e(uploadsUrl($project['featured_image'])) ?>" alt="<?= e($project['title']) ?>" loading="lazy" decoding="async" data-media>
                        </div>
                        <h3><?= e($project['title']) ?></h3>
                        <p><span class="badge"><?= e(ucfirst((string) ($project['project_status'] ?? 'ongoing'))) ?></span></p>
                        <p><?= e(substr((string) $project['description'], 0, 120)) ?>...</p>
                        <a class="btn btn-outline" href="<?= url('/projects/' . $project['slug']) ?>">View</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($events)): ?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Upcoming Events</h2>
            <p>Follow our technical sessions, forums, and stakeholder activities.</p>
        </div>
        <div class="home-timeline">
            <?php foreach ($events as $event): ?>
                <article class="card home-timeline-item">
                    <div class="home-timeline-date"><?= e(date('d M', strtotime((string) $event['event_date']))) ?></div>
                    <div>
                        <h3><?= e($event['title']) ?></h3>
                        <p><strong>Date:</strong> <?= e($event['event_date']) ?></p>
                        <p><strong>Location:</strong> <?= e($event['location']) ?></p>
                        <a class="btn btn-outline" href="<?= url('/events/' . $event['slug']) ?>">Details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($clients)): ?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Clients</h2>
            <p>Trusted by organizations across marine, utilities, and industrial sectors.</p>
        </div>
        <?php $clientSlides = array_chunk($clients, 4); ?>
        <div class="carousel home-client-carousel" data-carousel data-carousel-mode="slide">
            <div class="carousel-track">
                <?php foreach ($clientSlides as $slideIndex => $slideClients): ?>
                    <div class="carousel-slide<?= $slideIndex === 0 ? ' is-active' : '' ?>" data-carousel-slide>
                        <div class="home-client-grid">
                            <?php foreach ($slideClients as $client): ?>
                                <?php
                                    $name = (string) ($client['name'] ?? '');
                                    $initial = strtoupper(substr($name, 0, 1));
                                ?>
                                <article class="card home-client-card">
                                    <?php if (!empty($client['logo_image'])): ?>
                                        <div class="media-frame media-frame-logo">
                                            <img class="media media-logo" src="<?= e(uploadsUrl($client['logo_image'])) ?>" alt="<?= e($name) ?>" loading="lazy" decoding="async" data-media>
                                        </div>
                                    <?php else: ?>
                                        <div class="client-avatar" aria-hidden="true"><?= e($initial !== '' ? $initial : 'C') ?></div>
                                    <?php endif; ?>
                                    <h3><?= e($name) ?></h3>
                                    <?php if (!empty($client['website'])): ?>
                                        <a class="btn btn-outline" href="<?= e($client['website']) ?>" target="_blank" rel="noopener noreferrer">Visit Website</a>
                                    <?php else: ?>
                                        <span class="client-meta">Profile managed in CMS</span>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (count($clientSlides) > 1): ?>
                <button type="button" class="carousel-btn carousel-btn-prev" data-carousel-prev aria-label="Previous client">&lsaquo;</button>
                <button type="button" class="carousel-btn carousel-btn-next" data-carousel-next aria-label="Next client">&rsaquo;</button>
                <div class="carousel-dots">
                    <?php foreach ($clientSlides as $slideIndex => $_): ?>
                        <button type="button" class="carousel-dot<?= $slideIndex === 0 ? ' is-active' : '' ?>" data-carousel-dot="<?= (int) $slideIndex ?>" aria-label="Go to client slide <?= (int) ($slideIndex + 1) ?>"></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($teamRoles)): ?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Leadership Team</h2>
            <p>Core roles leading execution quality, safety, and delivery performance.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach ($teamRoles as $role): ?>
                <article class="card">
                    <?php if (!empty($role['profile_image'])): ?>
                        <div class="media-frame media-frame-team">
                            <img class="media media-team" src="<?= e(uploadsUrl($role['profile_image'])) ?>" alt="<?= e($role['name']) ?>" loading="lazy" decoding="async" data-media>
                        </div>
                    <?php endif; ?>
                    <h3><?= e($role['name']) ?></h3>
                    <p><strong><?= e($role['role_title']) ?></strong></p>
                    <p><?= e($role['profile_summary']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="mt-sm"><a class="btn btn-outline" href="<?= url('/team') ?>">View Full Team</a></p>
    </div>
</section>
<?php endif; ?>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
