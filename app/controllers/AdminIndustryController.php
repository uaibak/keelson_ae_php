<?php

declare(strict_types=1);

final class AdminIndustryController extends Controller
{
    private Industry $model;

    public function __construct()
    {
        $this->model = new Industry();
    }

    public function index(): void
    {
        $this->view('admin/industries/index', [
            'title' => 'Industries',
            'industries' => $this->model->all(),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/industries/form', [
            'title' => 'Create Industry',
            'industry' => null,
            'action' => '/admin/industries/store',
        ]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function edit(array $params): void
    {
        $industry = $this->model->findById((int) $params['id']);
        if (!$industry) {
            flash('error', 'Industry not found.');
            redirect('/admin/industries');
        }

        $this->view('admin/industries/form', [
            'title' => 'Edit Industry',
            'industry' => $industry,
            'action' => '/admin/industries/' . (int) $industry['id'] . '/update',
        ]);
    }

    public function update(array $params): void
    {
        $this->save((int) $params['id']);
    }

    public function delete(array $params): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/industries');
        }

        $this->model->deleteById((int) $params['id']);
        flash('success', 'Industry deleted.');
        redirect('/admin/industries');
    }

    private function save(?int $id): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/industries');
        }

        $errors = Validator::required($_POST, ['name']);
        if ($errors) {
            flash('error', implode(' ', array_values($errors)));
            redirect('/admin/industries');
        }

        $name = trim((string) $_POST['name']);
        $slug = $this->generateUniqueSlug($name, $id);

        $payload = [
            'name' => $name,
            'slug' => $slug,
            'description' => trim((string) ($_POST['description'] ?? '')),
            'status' => in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft',
        ];

        if ($id === null) {
            $this->model->create($payload);
            flash('success', 'Industry created.');
        } else {
            $this->model->updateById($id, $payload);
            flash('success', 'Industry updated.');
        }

        redirect('/admin/industries');
    }

    private function generateUniqueSlug(string $name, ?int $existingId = null): string
    {
        $base = slugify($name);
        $candidate = $base;
        $counter = 2;

        while (true) {
            $existing = $this->model->findBySlug($candidate);
            if ($existing === null || ($existingId !== null && (int) $existing['id'] === $existingId)) {
                return $candidate;
            }

            $candidate = $base . '-' . $counter;
            $counter++;
        }
    }
}
