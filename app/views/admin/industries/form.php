<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<h1><?= e($industry ? 'Edit Industry' : 'Create Industry') ?></h1>
<form class="card" method="POST" action="<?= e(url($action)) ?>">
    <?= Csrf::input() ?>
    <div class="form-row"><label>Name</label><input class="input" name="name" value="<?= e($industry['name'] ?? '') ?>" required></div>
    <div class="form-row"><label>Description</label><textarea class="textarea" name="description"><?= e($industry['description'] ?? '') ?></textarea></div>
    <div class="form-row">
        <label>Status</label>
        <select class="select" name="status">
            <option value="draft" <?= (($industry['status'] ?? 'published') === 'draft') ? 'selected' : '' ?>>Draft</option>
            <option value="published" <?= (($industry['status'] ?? 'published') === 'published') ? 'selected' : '' ?>>Published</option>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Save Industry</button>
</form>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
