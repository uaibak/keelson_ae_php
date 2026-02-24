<?php

declare(strict_types=1);

final class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['admin']['id']);
    }

    public static function user(): ?array
    {
        return currentAdmin();
    }

    public static function login(array $admin): void
    {
        Session::regenerate();
        $_SESSION['admin'] = [
            'id' => $admin['id'],
            'name' => $admin['name'],
            'email' => $admin['email'],
            'role' => $admin['role'],
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['admin']);
        Session::regenerate();
    }

    public static function hasRole(string $role): bool
    {
        return (self::user()['role'] ?? '') === $role;
    }
}