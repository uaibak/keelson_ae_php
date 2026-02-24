<?php

declare(strict_types=1);

final class AdminContactController extends Controller
{
    public function index(): void
    {
        $this->view('admin/contacts/index', [
            'title' => 'Contacts',
            'contacts' => (new Contact())->all(),
        ]);
    }

    public function markRead(array $params): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/contacts');
        }

        (new Contact())->markRead((int) $params['id']);
        flash('success', 'Message marked as read.');
        redirect('/admin/contacts');
    }

    public function delete(array $params): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/contacts');
        }

        (new Contact())->deleteById((int) $params['id']);
        flash('success', 'Message deleted.');
        redirect('/admin/contacts');
    }
}