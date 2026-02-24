<?php

declare(strict_types=1);

final class AdminProjectController extends Controller
{
    private Project $model;

    public function __construct()
    {
        $this->model = new Project();
    }

    public function index(): void
    {
        $this->view('admin/projects/index', [
            'title' => 'Projects',
            'projects' => $this->model->all(null, false),
        ]);
    }

    public function create(): void
    {
        $industries = (new Industry())->all();
        if ($industries === []) {
            flash('error', 'Please create at least one industry before adding a project.');
            redirect('/admin/industries');
        }

        $this->view('admin/projects/form', [
            'title' => 'Create Project',
            'project' => null,
            'action' => '/admin/projects/store',
            'industries' => $industries,
            'galleryImages' => [],
        ]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function edit(array $params): void
    {
        $project = $this->model->findBySlug((string) $params['slug']);
        if (!$project) {
            flash('error', 'Project not found.');
            redirect('/admin/projects');
        }

        $this->view('admin/projects/form', [
            'title' => 'Edit Project',
            'project' => $project,
            'action' => '/admin/projects/' . $project['slug'] . '/update',
            'industries' => (new Industry())->all(),
            'galleryImages' => $this->model->galleryByProjectId((int) $project['id']),
        ]);
    }

    public function update(array $params): void
    {
        $this->save((string) $params['slug']);
    }

    public function delete(array $params): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/projects');
        }

        $project = $this->model->findBySlug((string) $params['slug']);
        if ($project) {
            $gallery = $this->model->galleryByProjectId((int) $project['id']);
            if (!empty($project['featured_image'])) {
                Upload::removeStoredFile((string) $project['featured_image']);
            }
            foreach ($gallery as $item) {
                Upload::removeStoredFile((string) ($item['image_path'] ?? ''));
            }
        }

        $this->model->deleteBySlug((string) $params['slug']);
        flash('success', 'Project deleted.');
        redirect('/admin/projects');
    }

    private function save(?string $existingSlug): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/projects');
        }

        $errors = Validator::required($_POST, ['title', 'description', 'industry']);
        if ($errors) {
            flash('error', implode(' ', array_values($errors)));
            redirect('/admin/projects');
        }

        $selectedIndustry = trim((string) ($_POST['industry'] ?? ''));
        $industry = (new Industry())->findByName($selectedIndustry);
        if ($industry === null) {
            flash('error', 'Please select a valid industry from CMS.');
            redirect('/admin/projects');
        }

        $current = $existingSlug ? $this->model->findBySlug($existingSlug) : null;
        $featuredImage = $current['featured_image'] ?? null;
        $removeImage = isset($_POST['remove_featured_image']) && $_POST['remove_featured_image'] === '1';
        $projectId = (int) ($current['id'] ?? 0);

        if ($removeImage && $featuredImage) {
            Upload::removeStoredFile($featuredImage);
            $featuredImage = null;
        }

        try {
            $uploaded = Upload::projectImage($_FILES['featured_image'] ?? []);
            if ($uploaded !== null) {
                if ($featuredImage) {
                    Upload::removeStoredFile($featuredImage);
                }
                $featuredImage = $uploaded;
            }
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            redirect('/admin/projects');
        }

        $removeGalleryIds = isset($_POST['remove_gallery_images']) && is_array($_POST['remove_gallery_images'])
            ? array_values(array_filter(array_map('intval', $_POST['remove_gallery_images']), static fn (int $id): bool => $id > 0))
            : [];

        $newGalleryImages = [];
        try {
            $newGalleryImages = $this->uploadGalleryImages($_FILES['gallery_images'] ?? null);
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            redirect('/admin/projects');
        }

        $title = trim((string) $_POST['title']);
        $slug = $this->generateUniqueSlug($title, $existingSlug);

        $payload = [
            'title' => $title,
            'slug' => $slug,
            'description' => trim((string) $_POST['description']),
            'project_status' => in_array($_POST['project_status'] ?? 'ongoing', ['planned', 'ongoing', 'completed'], true) ? $_POST['project_status'] : 'ongoing',
            'industry' => (string) $industry['name'],
            'location' => trim((string) ($_POST['location'] ?? '')),
            'year' => trim((string) ($_POST['year'] ?? '')) ?: null,
            'start_date' => trim((string) ($_POST['start_date'] ?? '')) ?: null,
            'end_date' => trim((string) ($_POST['end_date'] ?? '')) ?: null,
            'client' => trim((string) ($_POST['client'] ?? '')),
            'services_provided' => trim((string) ($_POST['services_provided'] ?? '')),
            'meta_title' => trim((string) ($_POST['meta_title'] ?? '')),
            'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
            'featured_image' => $featuredImage,
            'status' => in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft',
        ];

        if (!empty($payload['start_date']) && !empty($payload['end_date']) && strtotime((string) $payload['end_date']) < strtotime((string) $payload['start_date'])) {
            flash('error', 'Project end date cannot be before start date.');
            redirect('/admin/projects');
        }

        if ($existingSlug === null) {
            $projectId = $this->model->create($payload);
            $this->model->addGalleryImages($projectId, $newGalleryImages);
            flash('success', 'Project created successfully.');
        } else {
            $this->model->updateBySlug($existingSlug, $payload);
            if ($removeGalleryIds !== []) {
                $removedPaths = $this->model->deleteGalleryImagesByIds($projectId, $removeGalleryIds);
                foreach ($removedPaths as $path) {
                    Upload::removeStoredFile($path);
                }
            }
            $this->model->addGalleryImages($projectId, $newGalleryImages);
            flash('success', 'Project updated successfully.');
        }

        redirect('/admin/projects');
    }

    private function generateUniqueSlug(string $title, ?string $existingSlug = null): string
    {
        $base = slugify($title);
        $candidate = $base;
        $counter = 2;

        while (true) {
            if ($existingSlug !== null && $candidate === $existingSlug) {
                return $candidate;
            }

            $existing = $this->model->findBySlug($candidate);
            if ($existing === null) {
                return $candidate;
            }

            $candidate = $base . '-' . $counter;
            $counter++;
        }
    }

    private function uploadGalleryImages(mixed $galleryFiles): array
    {
        if (!is_array($galleryFiles) || !isset($galleryFiles['name']) || !is_array($galleryFiles['name'])) {
            return [];
        }

        $uploaded = [];
        $count = count($galleryFiles['name']);
        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name' => $galleryFiles['name'][$i] ?? '',
                'type' => $galleryFiles['type'][$i] ?? '',
                'tmp_name' => $galleryFiles['tmp_name'][$i] ?? '',
                'error' => $galleryFiles['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $galleryFiles['size'][$i] ?? 0,
            ];

            $image = Upload::projectImage($file);
            if ($image !== null) {
                $uploaded[] = $image;
            }
        }

        return $uploaded;
    }
}
