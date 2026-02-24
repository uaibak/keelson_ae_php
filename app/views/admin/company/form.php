<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<h1>Company Information</h1>
<form class="card" method="POST" action="<?= e(url('/admin/company')) ?>">
    <?= Csrf::input() ?>
    <div class="form-row"><label>Company Name</label><input class="input" name="company_name" value="<?= e($company['company_name'] ?? '') ?>" required></div>
    <div class="form-row"><label>Tagline</label><input class="input" name="tagline" value="<?= e($company['tagline'] ?? '') ?>" required></div>
    <div class="form-row"><label>Short Description</label><textarea class="textarea" name="short_description" required><?= e($company['short_description'] ?? '') ?></textarea></div>
    <div class="form-row"><label>Established Year</label><input class="input" name="established_year" value="<?= e($company['established_year'] ?? '') ?>" required></div>
    <div class="form-row"><label>Location</label><input class="input" name="location" value="<?= e($company['location'] ?? '') ?>" required></div>
    <div class="form-row"><label>Team Strength</label><input class="input" name="team_strength" value="<?= e($company['team_strength'] ?? '') ?>" required></div>
    <div class="form-row"><label>CEO Name</label><input class="input" name="ceo_name" value="<?= e($company['ceo_name'] ?? '') ?>" required></div>
    <div class="form-row"><label>Contact Email</label><input class="input" type="email" name="contact_email" value="<?= e($company['contact_email'] ?? '') ?>" required></div>
    <div class="form-row"><label>Contact Phone</label><input class="input" name="contact_phone" value="<?= e($company['contact_phone'] ?? '') ?>" required></div>
    <button class="btn btn-primary" type="submit">Save Company Info</button>
</form>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
