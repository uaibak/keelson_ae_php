<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Sectors</span>
        <h1 class="section-title mb-sm">Industries</h1>
        <p class="lead">Domain-focused delivery experience across critical sectors in UAE with strict quality and HSE standards.</p>
    </div>
</section>
<section class="section pt-sm">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Sector Coverage</h2>
            <p>We tailor methods, staffing, and controls to each sector's technical constraints.</p>
        </div>
        <div class="grid grid-2">
            <?php foreach ($industries as $industry): ?>
                <article class="card">
                    <h3><?= e($industry['name']) ?></h3>
                    <?php if (!empty($industry['description'])): ?>
                        <p><?= e($industry['description']) ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
            <?php if (!$industries): ?>
                <article class="card empty-state">
                    <h3>No industries available</h3>
                    <p>Add industries from CMS to show them here.</p>
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
