<?php require VIEW_PATH . '/admin/layouts/header.php'; ?>
<h1><?= e($project ? 'Edit Project' : 'Create Project') ?></h1>
<form class="card" method="POST" action="<?= e(url($action)) ?>" enctype="multipart/form-data">
    <?= Csrf::input() ?>
    <div class="form-row"><label>Title</label><input class="input" name="title" value="<?= e($project['title'] ?? '') ?>" required></div>
    <div class="form-row">
        <label>Slug</label>
        <input class="input" value="<?= e($project['slug'] ?? 'Auto-generated from title') ?>" disabled>
    </div>
    <div class="form-row"><label>Description</label><textarea class="textarea" name="description" required><?= e($project['description'] ?? '') ?></textarea></div>
    <div class="form-row">
        <label>Project Status</label>
        <select class="select" name="project_status">
            <option value="planned" <?= (($project['project_status'] ?? 'ongoing') === 'planned') ? 'selected' : '' ?>>Planned</option>
            <option value="ongoing" <?= (($project['project_status'] ?? 'ongoing') === 'ongoing') ? 'selected' : '' ?>>Ongoing</option>
            <option value="completed" <?= (($project['project_status'] ?? '') === 'completed') ? 'selected' : '' ?>>Completed</option>
        </select>
    </div>
    <div class="form-row">
        <label>Industry</label>
        <select class="select" name="industry" required>
            <option value="">Select industry</option>
            <?php foreach (($industries ?? []) as $industry): ?>
                <?php $name = (string) ($industry['name'] ?? ''); ?>
                <option value="<?= e($name) ?>" <?= (($project['industry'] ?? '') === $name) ? 'selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-row"><label>Location</label><input class="input" name="location" value="<?= e($project['location'] ?? '') ?>"></div>
    <div class="form-row"><label>Year</label><input class="input" name="year" value="<?= e((string) ($project['year'] ?? '')) ?>"></div>
    <div class="form-row"><label>Start Date</label><input class="input" type="date" name="start_date" value="<?= e((string) ($project['start_date'] ?? '')) ?>"></div>
    <div class="form-row"><label>End Date</label><input class="input" type="date" name="end_date" value="<?= e((string) ($project['end_date'] ?? '')) ?>"></div>
    <div class="form-row"><label>Client</label><input class="input" name="client" value="<?= e($project['client'] ?? '') ?>"></div>
    <div class="form-row"><label>Services Provided</label><textarea class="textarea" name="services_provided"><?= e($project['services_provided'] ?? '') ?></textarea></div>
    <div class="form-row"><label>SEO Meta Title</label><input class="input" name="meta_title" value="<?= e($project['meta_title'] ?? '') ?>"></div>
    <div class="form-row"><label>SEO Meta Description</label><textarea class="textarea" name="meta_description"><?= e($project['meta_description'] ?? '') ?></textarea></div>
    <div class="form-row"><label>Status</label><select class="select" name="status"><option value="draft" <?= (($project['status'] ?? 'draft') === 'draft') ? 'selected' : '' ?>>Draft</option><option value="published" <?= (($project['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option></select></div>
    <?php if (!empty($project['featured_image'])): ?>
        <div class="form-row">
            <label>Current Thumbnail</label>
            <img src="<?= e(uploadsUrl($project['featured_image'])) ?>" alt="<?= e($project['title'] ?? 'Project image') ?>" class="img-preview">
            <label class="inline-checkbox"><input type="checkbox" name="remove_featured_image" value="1"> Remove current thumbnail</label>
        </div>
    <?php endif; ?>
    <div class="form-row"><label>Thumbnail Image (jpg/png/webp)</label><input class="input" type="file" name="featured_image" accept=".jpg,.jpeg,.png,.webp"></div>

    <?php if (!empty($galleryImages)): ?>
        <div class="form-row">
            <label>Current Gallery Images</label>
            <div class="grid grid-3">
                <?php foreach ($galleryImages as $gallery): ?>
                    <div class="card card-compact">
                        <img src="<?= e(uploadsUrl($gallery['image_path'])) ?>" alt="Project gallery image" class="img-preview-grid">
                        <label class="inline-checkbox-sm">
                            <input type="checkbox" name="remove_gallery_images[]" value="<?= (int) $gallery['id'] ?>"> Remove
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <div class="form-row"><label>Gallery Images (multiple)</label><input class="input" type="file" name="gallery_images[]" accept=".jpg,.jpeg,.png,.webp" multiple></div>
    <button class="btn btn-primary" type="submit">Save Project</button>
</form>
<?php require VIEW_PATH . '/admin/layouts/footer.php'; ?>
