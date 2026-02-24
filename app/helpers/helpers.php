<?php

declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require CONFIG_PATH . '/config.php';
    }

    return $config[$key] ?? $default;
}

function dbConfig(string $key, mixed $default = null): mixed
{
    static $dbConfig = null;

    if ($dbConfig === null) {
        $dbConfig = require CONFIG_PATH . '/database.php';
    }

    return $dbConfig[$key] ?? $default;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    if (str_starts_with($path, '/')) {
        $path = url($path);
    }
    header('Location: ' . $path);
    exit;
}

function old(string $key, string $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}

function flash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }

    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}

function appBaseUrl(): string
{
    $baseUrl = rtrim((string) config('app_url', ''), '/');
    if ($baseUrl !== '') {
        return $baseUrl;
    }

    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    return rtrim(str_replace('\\', '/', dirname($scriptName)), '/.');
}

function asset(string $path): string
{
    $baseUrl = appBaseUrl();
    $cleanPath = ltrim($path, '/');
    $url = ($baseUrl ? $baseUrl : '') . '/assets/' . $cleanPath;

    $localPath = PUBLIC_PATH . '/assets/' . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $cleanPath);
    if (is_file($localPath)) {
        $url .= '?v=' . (string) filemtime($localPath);
    }

    return $url;
}

function url(string $path = '/'): string
{
    $baseUrl = appBaseUrl();
    $cleanPath = '/' . ltrim($path, '/');
    if ($cleanPath === '//') {
        $cleanPath = '/';
    }

    return ($baseUrl ? $baseUrl : '') . $cleanPath;
}

function uploadsUrl(?string $filename): string
{
    if (!$filename) {
        return asset('images/placeholder.svg');
    }

    $uploadsUrl = rtrim((string) config('uploads_url', '/assets/uploads'), '/');
    if (str_starts_with($uploadsUrl, '/')) {
        $baseUrl = appBaseUrl();
        $uploadsUrl = ($baseUrl ? $baseUrl : '') . $uploadsUrl;
    }

    return $uploadsUrl . '/' . ltrim($filename, '/');
}

function slugify(string $text): string
{
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text) ?? ''));
    return trim($slug, '-') ?: 'item-' . time();
}

function currentAdmin(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function companyInfo(): array
{
    static $company = null;
    if ($company !== null) {
        return $company;
    }

    $defaults = [
        'company_name' => (string) config('app_name', 'KEELSON Technical Services'),
        'tagline' => 'Engineering Reliable Technical Services Across UAE',
        'short_description' => 'KEELSON Technical Services delivers mechanical, electrical, instrumentation, and project support solutions with corporate-grade quality and safety compliance.',
        'established_year' => '2017',
        'location' => 'Dubai, UAE',
        'team_strength' => '120+ professionals',
        'ceo_name' => 'Muhammad Ajmal Noman',
        'contact_email' => 'info@keelson.ae',
        'contact_phone' => '+971 4 000 0000',
    ];

    try {
        $row = (new CompanyProfile())->get();
        if ($row !== []) {
            $company = array_merge($defaults, $row);
            return $company;
        }
    } catch (Throwable) {
        // Use defaults when table is missing or DB is unavailable.
    }

    $company = $defaults;
    return $company;
}
