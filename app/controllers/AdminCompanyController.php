<?php

declare(strict_types=1);

final class AdminCompanyController extends Controller
{
    private CompanyProfile $model;

    public function __construct()
    {
        $this->model = new CompanyProfile();
    }

    public function index(): void
    {
        $this->view('admin/company/form', [
            'title' => 'Company Information',
            'company' => companyInfo(),
        ]);
    }

    public function save(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid CSRF token.');
            redirect('/admin/company');
        }

        $errors = Validator::required($_POST, [
            'company_name',
            'tagline',
            'short_description',
            'established_year',
            'location',
            'team_strength',
            'ceo_name',
            'contact_email',
            'contact_phone',
        ]);

        $email = trim((string) ($_POST['contact_email'] ?? ''));
        if ($email !== '' && !Validator::email($email)) {
            $errors['contact_email'] = 'Contact email is invalid.';
        }

        if ($errors) {
            flash('error', implode(' ', array_values($errors)));
            redirect('/admin/company');
        }

        $this->model->save([
            'company_name' => trim((string) $_POST['company_name']),
            'tagline' => trim((string) $_POST['tagline']),
            'short_description' => trim((string) $_POST['short_description']),
            'established_year' => trim((string) $_POST['established_year']),
            'location' => trim((string) $_POST['location']),
            'team_strength' => trim((string) $_POST['team_strength']),
            'ceo_name' => trim((string) $_POST['ceo_name']),
            'contact_email' => $email,
            'contact_phone' => trim((string) $_POST['contact_phone']),
        ]);

        flash('success', 'Company information updated.');
        redirect('/admin/company');
    }
}
