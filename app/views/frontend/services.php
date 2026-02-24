<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Capabilities</span>
        <h1 class="section-title mb-sm">Services</h1>
        <p class="lead">Comprehensive engineering, execution, and operational support services tailored to industrial environments.</p>
    </div>
</section>
<section class="section pt-sm">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Service Portfolio</h2>
            <p>Execution-focused offerings delivered by specialized engineering and field teams.</p>
        </div>
        <div class="grid grid-3">
            <?php foreach ($services as $service): ?>
                <article class="card">
                    <h3><?= e($service['name']) ?></h3>
                    <p><?= e($service['description']) ?></p>
                </article>
            <?php endforeach; ?>
            <?php if (!$services): ?>
                <article class="card empty-state">
                    <h3>No services available</h3>
                    <p>Add services from CMS to display them here.</p>
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
