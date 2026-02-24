<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<h1><?= e($role ? 'Edit Team Role' : 'Create Team Role') ?></h1>
<form class="card" method="POST" action="<?= e(url($action)) ?>" enctype="multipart/form-data">
    <?= Csrf::input() ?>
    <div class="form-row"><label>Name</label><input class="input" name="name" value="<?= e($role['name'] ?? '') ?>" required></div>
    <div class="form-row"><label>Role Title</label><input class="input" name="role_title" value="<?= e($role['role_title'] ?? '') ?>" required></div>
    <div class="form-row"><label>Profile Summary</label><textarea class="textarea" name="profile_summary" required><?= e($role['profile_summary'] ?? '') ?></textarea></div>
    <div class="form-row"><label>Display Order (Top 3 shown on home)</label><input class="input" type="number" min="1" name="display_order" value="<?= e((string) ($role['display_order'] ?? '1')) ?>"></div>
    <?php if (!empty($role['profile_image'])): ?>
        <div class="form-row">
            <label>Current Image</label>
            <img src="<?= e(uploadsUrl($role['profile_image'])) ?>" alt="<?= e($role['name'] ?? 'Team role') ?>" class="img-preview">
            <label class="inline-checkbox"><input type="checkbox" name="remove_profile_image" value="1"> Remove current image</label>
        </div>
    <?php endif; ?>
    <div class="form-row"><label>Profile Image (jpg/png/webp, auto-crop + resize + compress)</label><input class="input" type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp"></div>
    <div class="form-row">
        <label>Status</label>
        <select class="select" name="status">
            <option value="draft" <?= (($role['status'] ?? 'published') === 'draft') ? 'selected' : '' ?>>Draft</option>
            <option value="published" <?= (($role['status'] ?? 'published') === 'published') ? 'selected' : '' ?>>Published</option>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Save Role</button>
</form>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
