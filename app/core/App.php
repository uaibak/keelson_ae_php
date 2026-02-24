<?php

declare(strict_types=1);

final class App
{
    private array $settings;

    public function __construct(array $settings)
    {
        $this->settings = $settings;
    }

    public function run(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
        $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/.');
        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
            $uri = $uri === '' ? '/' : $uri;
        }
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
            $uri = $uri === '' ? '/' : $uri;
        }

        $routes = $this->routes();

        foreach ($routes as $route) {
            [$routeMethod, $pattern, $handler, $middleware] = $route;

            if ($routeMethod !== $method) {
                continue;
            }

            $regex = '#^' . preg_replace('/\{([a-z_]+)\}/', '(?P<$1>[A-Za-z0-9\-]+)', $pattern) . '$#';
            if (!preg_match($regex, $uri, $matches)) {
                continue;
            }

            foreach ($middleware as $mw) {
                if (is_array($mw)) {
                    [$class, $action] = $mw;
                    $class::$action();
                } else {
                    $mw::handle();
                }
            }

            [$controller, $action] = $handler;
            $instance = new $controller();

            $params = array_filter(
                $matches,
                static fn ($key): bool => is_string($key),
                ARRAY_FILTER_USE_KEY
            );

            if ($params === []) {
                $instance->$action();
            } else {
                $instance->$action($params);
            }
            return;
        }

        http_response_code(404);
        (new HomeController())->notFound();
    }

    private function routes(): array
    {
        return [
            ['GET', '/', [HomeController::class, 'index'], []],
            ['GET', '/about', [HomeController::class, 'about'], []],
            ['GET', '/services', [HomeController::class, 'services'], []],
            ['GET', '/industries', [HomeController::class, 'industries'], []],
            ['GET', '/team', [HomeController::class, 'team'], []],
            ['GET', '/contact', [ContactController::class, 'index'], []],
            ['POST', '/contact', [ContactController::class, 'submit'], []],

            ['GET', '/projects', [ProjectController::class, 'index'], []],
            ['GET', '/projects/{slug}', [ProjectController::class, 'show'], []],

            ['GET', '/events', [EventController::class, 'index'], []],
            ['GET', '/events/{slug}', [EventController::class, 'show'], []],

            ['GET', '/admin/login', [AdminAuthController::class, 'showLogin'], []],
            ['POST', '/admin/login', [AdminAuthController::class, 'login'], []],
            ['POST', '/admin/logout', [AdminAuthController::class, 'logout'], [AuthMiddleware::class]],

            ['GET', '/admin', [AdminDashboardController::class, 'index'], [AuthMiddleware::class]],
            ['GET', '/admin/company', [AdminCompanyController::class, 'index'], [AuthMiddleware::class]],
            ['POST', '/admin/company', [AdminCompanyController::class, 'save'], [AuthMiddleware::class]],

            ['GET', '/admin/projects', [AdminProjectController::class, 'index'], [AuthMiddleware::class]],
            ['GET', '/admin/projects/create', [AdminProjectController::class, 'create'], [AuthMiddleware::class]],
            ['POST', '/admin/projects/store', [AdminProjectController::class, 'store'], [AuthMiddleware::class]],
            ['GET', '/admin/projects/{slug}/edit', [AdminProjectController::class, 'edit'], [AuthMiddleware::class]],
            ['POST', '/admin/projects/{slug}/update', [AdminProjectController::class, 'update'], [AuthMiddleware::class]],
            ['POST', '/admin/projects/{slug}/delete', [AdminProjectController::class, 'delete'], [AuthMiddleware::class, [RoleMiddleware::class, 'requireSuperAdmin']]],

            ['GET', '/admin/events', [AdminEventController::class, 'index'], [AuthMiddleware::class]],
            ['GET', '/admin/events/create', [AdminEventController::class, 'create'], [AuthMiddleware::class]],
            ['POST', '/admin/events/store', [AdminEventController::class, 'store'], [AuthMiddleware::class]],
            ['GET', '/admin/events/{slug}/edit', [AdminEventController::class, 'edit'], [AuthMiddleware::class]],
            ['POST', '/admin/events/{slug}/update', [AdminEventController::class, 'update'], [AuthMiddleware::class]],
            ['POST', '/admin/events/{slug}/delete', [AdminEventController::class, 'delete'], [AuthMiddleware::class, [RoleMiddleware::class, 'requireSuperAdmin']]],

            ['GET', '/admin/services', [AdminServiceController::class, 'index'], [AuthMiddleware::class]],
            ['GET', '/admin/services/create', [AdminServiceController::class, 'create'], [AuthMiddleware::class]],
            ['POST', '/admin/services/store', [AdminServiceController::class, 'store'], [AuthMiddleware::class]],
            ['GET', '/admin/services/{id}/edit', [AdminServiceController::class, 'edit'], [AuthMiddleware::class]],
            ['POST', '/admin/services/{id}/update', [AdminServiceController::class, 'update'], [AuthMiddleware::class]],
            ['POST', '/admin/services/{id}/delete', [AdminServiceController::class, 'delete'], [AuthMiddleware::class, [RoleMiddleware::class, 'requireSuperAdmin']]],

            ['GET', '/admin/team-roles', [AdminTeamRoleController::class, 'index'], [AuthMiddleware::class]],
            ['GET', '/admin/team-roles/create', [AdminTeamRoleController::class, 'create'], [AuthMiddleware::class]],
            ['POST', '/admin/team-roles/store', [AdminTeamRoleController::class, 'store'], [AuthMiddleware::class]],
            ['GET', '/admin/team-roles/{id}/edit', [AdminTeamRoleController::class, 'edit'], [AuthMiddleware::class]],
            ['POST', '/admin/team-roles/{id}/update', [AdminTeamRoleController::class, 'update'], [AuthMiddleware::class]],
            ['POST', '/admin/team-roles/{id}/delete', [AdminTeamRoleController::class, 'delete'], [AuthMiddleware::class, [RoleMiddleware::class, 'requireSuperAdmin']]],

            ['GET', '/admin/industries', [AdminIndustryController::class, 'index'], [AuthMiddleware::class]],
            ['GET', '/admin/industries/create', [AdminIndustryController::class, 'create'], [AuthMiddleware::class]],
            ['POST', '/admin/industries/store', [AdminIndustryController::class, 'store'], [AuthMiddleware::class]],
            ['GET', '/admin/industries/{id}/edit', [AdminIndustryController::class, 'edit'], [AuthMiddleware::class]],
            ['POST', '/admin/industries/{id}/update', [AdminIndustryController::class, 'update'], [AuthMiddleware::class]],
            ['POST', '/admin/industries/{id}/delete', [AdminIndustryController::class, 'delete'], [AuthMiddleware::class, [RoleMiddleware::class, 'requireSuperAdmin']]],

            ['GET', '/admin/contacts', [AdminContactController::class, 'index'], [AuthMiddleware::class]],
            ['POST', '/admin/contacts/{id}/read', [AdminContactController::class, 'markRead'], [AuthMiddleware::class]],
            ['POST', '/admin/contacts/{id}/delete', [AdminContactController::class, 'delete'], [AuthMiddleware::class, [RoleMiddleware::class, 'requireSuperAdmin']]],

            ['GET', '/admin/clients', [AdminClientController::class, 'index'], [AuthMiddleware::class]],
            ['GET', '/admin/clients/create', [AdminClientController::class, 'create'], [AuthMiddleware::class]],
            ['POST', '/admin/clients/store', [AdminClientController::class, 'store'], [AuthMiddleware::class]],
            ['GET', '/admin/clients/{id}/edit', [AdminClientController::class, 'edit'], [AuthMiddleware::class]],
            ['POST', '/admin/clients/{id}/update', [AdminClientController::class, 'update'], [AuthMiddleware::class]],
            ['POST', '/admin/clients/{id}/delete', [AdminClientController::class, 'delete'], [AuthMiddleware::class, [RoleMiddleware::class, 'requireSuperAdmin']]],
        ];
    }
}
