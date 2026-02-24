<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<h1><?= e($client ? 'Edit Client' : 'Create Client') ?></h1>
<form class="card" method="POST" action="<?= e(url($action)) ?>" enctype="multipart/form-data">
    <?= Csrf::input() ?>
    <div class="form-row"><label>Name</label><input class="input" name="name" value="<?= e($client['name'] ?? '') ?>" required></div>
    <div class="form-row"><label>Website URL</label><input class="input" name="website" value="<?= e($client['website'] ?? '') ?>" placeholder="https://example.com"></div>
    <div class="form-row">
        <label>Status</label>
        <select class="select" name="status">
            <option value="draft" <?= (($client['status'] ?? 'draft') === 'draft') ? 'selected' : '' ?>>Draft</option>
            <option value="published" <?= (($client['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option>
        </select>
    </div>
    <?php if (!empty($client['logo_image'])): ?>
        <div class="form-row">
            <label>Current Logo</label>
            <img src="<?= e(uploadsUrl($client['logo_image'])) ?>" alt="<?= e($client['name']) ?>" class="img-preview">
            <label class="inline-checkbox"><input type="checkbox" name="remove_logo_image" value="1"> Remove current logo</label>
        </div>
    <?php endif; ?>
    <div class="form-row"><label>Logo Image (jpg/png/webp, max 2MB)</label><input class="input" type="file" name="logo_image" accept=".jpg,.jpeg,.png,.webp"></div>
    <button class="btn btn-primary" type="submit">Save Client</button>
</form>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
