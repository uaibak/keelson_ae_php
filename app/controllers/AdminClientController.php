<?php

declare(strict_types=1);

final class AdminClientController extends Controller
{
    private Client $model;

    public function __construct()
    {
        $this->model = new Client();
    }

    public function index(): void
    {
        $this->view('admin/clients/index', [
            'title' => 'Clients',
            'clients' => $this->model->all(),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/clients/form', [
            'title' => 'Create Client',
            'client' => null,
            'action' => '/admin/clients/store',
        ]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function edit(array $params): void
    {
        $client = $this->model->findById((int) $params['id']);
        if (!$client) {
            flash('error', 'Client not found.');
            redirect('/admin/clients');
        }

        $this->view('admin/clients/form', [
            'title' => 'Edit Client',
            'client' => $client,
            'action' => '/admin/clients/' . (int) $client['id'] . '/update',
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
            redirect('/admin/clients');
        }

        $this->model->deleteById((int) $params['id']);
        flash('success', 'Client deleted.');
        redirect('/admin/clients');
    }

    private function save(?int $id): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/clients');
        }

        $errors = Validator::required($_POST, ['name']);
        if ($errors) {
            flash('error', implode(' ', array_values($errors)));
            redirect('/admin/clients');
        }

        $current = $id !== null ? $this->model->findById($id) : null;
        $logoImage = $current['logo_image'] ?? null;
        $removeImage = isset($_POST['remove_logo_image']) && $_POST['remove_logo_image'] === '1';

        if ($removeImage && $logoImage) {
            Upload::removeStoredFile($logoImage);
            $logoImage = null;
        }

        try {
            $uploaded = Upload::clientLogo($_FILES['logo_image'] ?? []);
            if ($uploaded !== null) {
                if ($logoImage) {
                    Upload::removeStoredFile($logoImage);
                }
                $logoImage = $uploaded;
            }
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            redirect('/admin/clients');
        }

        $payload = [
            'name' => trim((string) $_POST['name']),
            'website' => trim((string) ($_POST['website'] ?? '')),
            'logo_image' => $logoImage,
            'status' => in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft',
        ];

        if ($id === null) {
            $this->model->create($payload);
            flash('success', 'Client created.');
        } else {
            $this->model->updateById($id, $payload);
            flash('success', 'Client updated.');
        }

        redirect('/admin/clients');
    }
}
