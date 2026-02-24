<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<section class="card">
    <span class="eyebrow">Secure Area</span>
    <h1>Admin Login</h1>
    <form method="POST" action="<?= url('/admin/login') ?>">
        <?= Csrf::input() ?>
        <div class="form-row"><label>Email</label><input class="input" type="email" name="email" required></div>
        <div class="form-row"><label>Password</label><input class="input" type="password" name="password" required></div>
        <button class="btn btn-dark" type="submit">Login</button>
    </form>
    <p class="text-muted-small">Default email: admin@keelson.ae</p>
</section>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
