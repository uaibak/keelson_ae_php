<?php

declare(strict_types=1);

final class AdminAuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/admin');
        }

        $this->view('admin/auth/login', ['title' => 'Admin Login']);
    }

    public function login(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid request token.');
            redirect('/admin/login');
        }

        $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'time' => time()];
        $window = (int) config('login_limit_window', 900);

        if ((time() - (int) $attempts['time']) > $window) {
            $attempts = ['count' => 0, 'time' => time()];
        }

        if ((int) $attempts['count'] >= (int) config('login_limit_attempts', 5)) {
            flash('error', 'Too many attempts. Try again later.');
            redirect('/admin/login');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $admin = (new Admin())->findByEmail($email);
        if (!$admin || !password_verify($password, (string) $admin['password'])) {
            $attempts['count'] = (int) $attempts['count'] + 1;
            $_SESSION['login_attempts'] = $attempts;
            flash('error', 'Invalid credentials.');
            redirect('/admin/login');
        }

        $_SESSION['login_attempts'] = ['count' => 0, 'time' => time()];
        Auth::login($admin);
        flash('success', 'Welcome back, ' . $admin['name'] . '.');
        redirect('/admin');
    }

    public function logout(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            flash('error', 'Invalid request token.');
            redirect('/admin');
        }

        Auth::logout();
        flash('success', 'Logged out successfully.');
        redirect('/admin/login');
    }
}