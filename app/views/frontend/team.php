<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Leadership</span>
        <h1 class="section-title mb-sm">Leadership Team</h1>
        <p class="lead">Experienced leadership across operations, engineering excellence, and delivery governance.</p>
    </div>
</section>
<section class="section pt-sm">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Key Roles</h2>
            <p>Leadership roles shaping KEELSON strategy, execution standards, and client outcomes.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach ($roles as $role): ?>
                <article class="card">
                    <?php if (!empty($role['profile_image'])): ?>
                        <div class="media-frame media-frame-team-large">
                            <img class="media media-team-large" src="<?= e(uploadsUrl($role['profile_image'])) ?>" alt="<?= e($role['name']) ?>" loading="lazy" decoding="async" data-media>
                        </div>
                    <?php endif; ?>
                    <h3><?= e($role['name']) ?></h3>
                    <p><strong><?= e($role['role_title']) ?></strong></p>
                    <p><?= e($role['profile_summary']) ?></p>
                </article>
            <?php endforeach; ?>
            <?php if (!$roles): ?>
                <article class="card empty-state">
                    <h3>No team roles available</h3>
                    <p>Add team roles in CMS to populate this section.</p>
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
