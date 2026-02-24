<?php

declare(strict_types=1);

final class RoleMiddleware
{
    public static function requireSuperAdmin(): void
    {
        if (!Auth::hasRole('super_admin')) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }
}