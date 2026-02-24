<?php

declare(strict_types=1);

final class AdminServiceController extends Controller
{
    private Service $model;

    public function __construct()
    {
        $this->model = new Service();
    }

    public function index(): void
    {
        $this->view('admin/services/index', [
            'title' => 'Services',
            'services' => $this->model->all(),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/services/form', [
            'title' => 'Create Service',
            'service' => null,
            'action' => '/admin/services/store',
        ]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function edit(array $params): void
    {
        $service = $this->model->findById((int) $params['id']);
        if (!$service) {
            flash('error', 'Service not found.');
            redirect('/admin/services');
        }

        $this->view('admin/services/form', [
            'title' => 'Edit Service',
            'service' => $service,
            'action' => '/admin/services/' . (int) $service['id'] . '/update',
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
            redirect('/admin/services');
        }

        $this->model->deleteById((int) $params['id']);
        flash('success', 'Service deleted.');
        redirect('/admin/services');
    }

    private function save(?int $id): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/services');
        }

        $errors = Validator::required($_POST, ['name', 'description']);
        if ($errors) {
            flash('error', implode(' ', array_values($errors)));
            redirect('/admin/services');
        }

        $name = trim((string) $_POST['name']);
        $slug = $this->generateUniqueSlug($name, $id);

        $payload = [
            'name' => $name,
            'slug' => $slug,
            'description' => trim((string) $_POST['description']),
            'status' => in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft',
        ];

        if ($id === null) {
            $this->model->create($payload);
            flash('success', 'Service created.');
        } else {
            $this->model->updateById($id, $payload);
            flash('success', 'Service updated.');
        }

        redirect('/admin/services');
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
