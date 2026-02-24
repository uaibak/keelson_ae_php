<?php

declare(strict_types=1);

final class AdminEventController extends Controller
{
    private Event $model;

    public function __construct()
    {
        $this->model = new Event();
    }

    public function index(): void
    {
        $this->view('admin/events/index', [
            'title' => 'Events',
            'events' => $this->model->all(),
        ]);
    }

    public function create(): void
    {
        $this->view('admin/events/form', [
            'title' => 'Create Event',
            'event' => null,
            'action' => '/admin/events/store',
        ]);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function edit(array $params): void
    {
        $event = $this->model->findBySlug((string) $params['slug']);
        if (!$event) {
            flash('error', 'Event not found.');
            redirect('/admin/events');
        }

        $this->view('admin/events/form', [
            'title' => 'Edit Event',
            'event' => $event,
            'action' => '/admin/events/' . $event['slug'] . '/update',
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
            redirect('/admin/events');
        }

        $this->model->deleteBySlug((string) $params['slug']);
        flash('success', 'Event deleted.');
        redirect('/admin/events');
    }

    private function save(?string $existingSlug): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/events');
        }

        $errors = Validator::required($_POST, ['title', 'description', 'event_date']);
        if ($errors) {
            flash('error', implode(' ', array_values($errors)));
            redirect('/admin/events');
        }

        $current = $existingSlug ? $this->model->findBySlug($existingSlug) : null;
        $featuredImage = $current['featured_image'] ?? null;
        $removeImage = isset($_POST['remove_featured_image']) && $_POST['remove_featured_image'] === '1';

        if ($removeImage && $featuredImage) {
            Upload::removeStoredFile($featuredImage);
            $featuredImage = null;
        }

        try {
            $uploaded = Upload::eventImage($_FILES['featured_image'] ?? []);
            if ($uploaded !== null) {
                if ($featuredImage) {
                    Upload::removeStoredFile($featuredImage);
                }
                $featuredImage = $uploaded;
            }
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            redirect('/admin/events');
        }

        $payload = [
            'title' => trim((string) $_POST['title']),
            'slug' => slugify((string) ($_POST['slug'] ?? $_POST['title'])),
            'description' => trim((string) $_POST['description']),
            'event_date' => trim((string) $_POST['event_date']),
            'location' => trim((string) ($_POST['location'] ?? '')),
            'featured_image' => $featuredImage,
            'status' => in_array($_POST['status'] ?? 'draft', ['draft', 'published'], true) ? $_POST['status'] : 'draft',
        ];

        if ($existingSlug === null) {
            $this->model->create($payload);
            flash('success', 'Event created.');
        } else {
            $this->model->updateBySlug($existingSlug, $payload);
            flash('success', 'Event updated.');
        }

        redirect('/admin/events');
    }
}
