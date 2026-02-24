<?php

declare(strict_types=1);

final class AdminTeamRoleController extends Controller
{
    private TeamRole $model;

    public function __construct()
    {
        $this->model = new TeamRole();
    }

    public function index(): void
    {
        $this->view('admin/team_roles/index', [
            'title' => 'Team Roles',
            'roles' => $this->model->all(),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/team_roles/form', [
            'title' => 'Create Team Role',
            'role' => null,
            'action' => '/admin/team-roles/store',
        ]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function edit(array $params): void
    {
        $role = $this->model->findById((int) $params['id']);
        if (!$role) {
            flash('error', 'Team role not found.');
            redirect('/admin/team-roles');
        }

        $this->view('admin/team_roles/form', [
            'title' => 'Edit Team Role',
            'role' => $role,
            'action' => '/admin/team-roles/' . (int) $role['id'] . '/update',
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
            redirect('/admin/team-roles');
        }

        $this->model->deleteById((int) $params['id']);
        flash('success', 'Team role deleted.');
        redirect('/admin/team-roles');
    }

    private function save(?int $id): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/team-roles');
        }

        $errors = Validator::required($_POST, ['name', 'role_title', 'profile_summary']);
        if ($errors) {
            flash('error', implode(' ', array_values($errors)));
            redirect('/admin/team-roles');
        }

        $current = $id !== null ? $this->model->findById($id) : null;
        $profileImage = $current['profile_image'] ?? null;
        $removeImage = isset($_POST['remove_profile_image']) && $_POST['remove_profile_image'] === '1';

        if ($removeImage && $profileImage) {
            Upload::removeStoredFile($profileImage);
            $profileImage = null;
        }

        try {
            $uploaded = Upload::profileImage($_FILES['profile_image'] ?? []);
            if ($uploaded !== null) {
                if ($profileImage) {
                    Upload::removeStoredFile($profileImage);
                }
                $profileImage = $uploaded;
            }
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            redirect('/admin/team-roles');
        }

        $displayOrder = max(1, (int) ($_POST['display_order'] ?? 1));
        $payload = [
            'name' => trim((string) $_POST['name']),
            'role_title' => trim((string) $_POST['role_title']),
            'profile_summary' => trim((string) $_POST['profile_summary']),
            'profile_image' => $profileImage,
            'display_order' => $displayOrder,
            'status' => in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft',
        ];

        if ($id === null) {
            $this->model->create($payload);
            flash('success', 'Team role created.');
        } else {
            $this->model->updateById($id, $payload);
            flash('success', 'Team role updated.');
        }

        redirect('/admin/team-roles');
    }
}
