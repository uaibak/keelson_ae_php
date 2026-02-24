</main>
<?php $company = companyInfo(); ?>
<footer class="footer">
    <div class="container grid grid-3">
        <div>
            <h4><?= e((string) ($company['company_name'] ?? 'KEELSON Technical Services')) ?></h4>
            <p>Established <?= e((string) ($company['established_year'] ?? '2017')) ?>, <?= e((string) ($company['location'] ?? 'Dubai, UAE')) ?>, <?= e((string) ($company['team_strength'] ?? '120+ professionals')) ?>.</p>
        </div>
        <div>
            <h4>Quick Links</h4>
            <p><a href="<?= url('/about') ?>">About</a> | <a href="<?= url('/services') ?>">Services</a> | <a href="<?= url('/projects') ?>">Projects</a></p>
            <p><a href="<?= url('/events') ?>">Events</a> | <a href="<?= url('/contact') ?>">Contact</a> | <a href="<?= url('/team') ?>">Team</a></p>
        </div>
        <div>
            <h4>Contact</h4>
            <p>Email: <?= e((string) ($company['contact_email'] ?? 'info@keelson.ae')) ?></p>
            <p>Phone: <?= e((string) ($company['contact_phone'] ?? '+971 4 000 0000')) ?></p>
        </div>
    </div>
</footer>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
