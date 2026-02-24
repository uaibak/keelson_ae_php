<?php require VIEW_PATH . '/frontend/layouts/header.php'; ?>
<?php $company = companyInfo(); ?>
<section class="page-hero">
    <div class="container card">
        <span class="eyebrow">Connect</span>
        <h1 class="section-title mb-sm">Contact Us</h1>
        <p class="lead">Tell us about your requirement and our team will get back with a practical execution plan.</p>
    </div>
</section>
<section class="section pt-sm">
    <div class="container split-panels contact-shell">
        <article class="card contact-form-card">
            <h3>Send Message</h3>
            <form class="contact-form" method="POST" action="<?= url('/contact') ?>">
                <?= Csrf::input() ?>
                <div class="form-row"><input class="input" type="text" name="name" placeholder="Full Name" value="<?= old('name') ?>" required></div>
                <div class="form-row"><input class="input" type="email" name="email" placeholder="Email" value="<?= old('email') ?>" required></div>
                <div class="form-row"><input class="input" type="text" name="phone" placeholder="Phone" value="<?= old('phone') ?>"></div>
                <div class="form-row"><input class="input" type="text" name="company" placeholder="Company" value="<?= old('company') ?>"></div>
                <div class="form-row"><textarea class="textarea" name="message" placeholder="Your message" required><?= old('message') ?></textarea></div>
                <button class="btn btn-primary" type="submit">Send Message</button>
            </form>
        </article>
        <aside class="card contact-info-card">
            <h3>Office Information</h3>
            <ul class="meta-list">
                <li><span>Company</span><strong><?= e((string) ($company['company_name'] ?? 'KEELSON Technical Services')) ?></strong></li>
                <li><span>Email</span><strong><?= e((string) ($company['contact_email'] ?? 'info@keelson.ae')) ?></strong></li>
                <li><span>Phone</span><strong><?= e((string) ($company['contact_phone'] ?? '+971 4 000 0000')) ?></strong></li>
                <li><span>Location</span><strong><?= e((string) ($company['location'] ?? 'Dubai, UAE')) ?></strong></li>
            </ul>
        </aside>
    </div>
</section>
<?php require VIEW_PATH . '/frontend/layouts/footer.php'; ?>
