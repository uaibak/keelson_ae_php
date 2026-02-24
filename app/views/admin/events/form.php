<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<h1><?= e($event ? 'Edit Event' : 'Create Event') ?></h1>
<form class="card" method="POST" action="<?= e($action) ?>" enctype="multipart/form-data">
    <?= Csrf::input() ?>
    <div class="form-row"><label>Title</label><input class="input" name="title" value="<?= e($event['title'] ?? '') ?>" required></div>
    <div class="form-row"><label>Slug</label><input class="input" name="slug" value="<?= e($event['slug'] ?? '') ?>"></div>
    <div class="form-row"><label>Description</label><textarea class="textarea" name="description" required><?= e($event['description'] ?? '') ?></textarea></div>
    <div class="form-row"><label>Event Date</label><input class="input" type="date" name="event_date" value="<?= e($event['event_date'] ?? '') ?>" required></div>
    <div class="form-row"><label>Location</label><input class="input" name="location" value="<?= e($event['location'] ?? '') ?>"></div>
    <div class="form-row"><label>Status</label><select class="select" name="status"><option value="draft" <?= (($event['status'] ?? 'draft') === 'draft') ? 'selected' : '' ?>>Draft</option><option value="published" <?= (($event['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option></select></div>
    <?php if (!empty($event['featured_image'])): ?>
        <div class="form-row">
            <label>Current Image</label>
            <img src="<?= e(uploadsUrl($event['featured_image'])) ?>" alt="<?= e($event['title'] ?? 'Event image') ?>" class="img-preview">
            <label class="inline-checkbox"><input type="checkbox" name="remove_featured_image" value="1"> Remove current image</label>
        </div>
    <?php endif; ?>
    <div class="form-row"><label>Featured Image (jpg/png/webp, max 2MB)</label><input class="input" type="file" name="featured_image" accept=".jpg,.jpeg,.png,.webp"></div>
    <button class="btn btn-primary" type="submit">Save Event</button>
</form>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
