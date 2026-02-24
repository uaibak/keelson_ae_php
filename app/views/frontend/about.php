<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<?php $company = companyInfo(); ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Company Profile</span>
        <h1 class="section-title mb-sm">About <?= e((string) ($company['company_name'] ?? 'KEELSON')) ?></h1>
        <p class="lead">
            <?= e((string) ($company['company_name'] ?? 'KEELSON Technical Services')) ?> is a
            <?= e((string) ($company['location'] ?? 'Dubai, UAE')) ?>-based technical partner established in
            <?= e((string) ($company['established_year'] ?? '2017')) ?>.
        </p>
        <div class="split-panels mt-md">
            <article class="card">
                <h3>What We Do</h3>
                <p><?= e((string) ($company['short_description'] ?? 'We execute engineering, maintenance, and industrial service scopes with strict quality and HSE standards.')) ?></p>
            </article>
            <article class="card">
                <h3>Leadership & Strength</h3>
                <ul class="meta-list">
                    <li><span>CEO</span><strong><?= e((string) ($company['ceo_name'] ?? 'Muhammad Ajmal Noman')) ?></strong></li>
                    <li><span>Team Strength</span><strong><?= e((string) ($company['team_strength'] ?? '120+ professionals')) ?></strong></li>
                    <li><span>Location</span><strong><?= e((string) ($company['location'] ?? 'Dubai, UAE')) ?></strong></li>
                </ul>
            </article>
        </div>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
