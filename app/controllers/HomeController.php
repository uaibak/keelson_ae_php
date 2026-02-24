<?php

declare(strict_types=1);

final class HomeController extends Controller
{
    public function index(): void
    {
        $projectModel = new Project();
        $eventModel = new Event();
        $clientModel = new Client();
        $industryModel = new Industry();
        $teamRoleModel = new TeamRole();

        $this->view('frontend/home', [
            'projects' => $projectModel->recent(3),
            'events' => $eventModel->upcoming(3),
            'clients' => $clientModel->published(6),
            'industries' => $industryModel->published(),
            'teamRoles' => $teamRoleModel->published(3),
            'title' => 'KEELSON Technical Services',
        ]);
    }

    public function about(): void
    {
        $this->view('frontend/about', ['title' => 'About']);
    }

    public function services(): void
    {
        $this->view('frontend/services', [
            'title' => 'Services',
            'services' => (new Service())->published(),
        ]);
    }

    public function industries(): void
    {
        $this->view('frontend/industries', [
            'title' => 'Industries',
            'industries' => (new Industry())->published(),
        ]);
    }

    public function notFound(): void
    {
        $this->view('frontend/404', ['title' => 'Page Not Found']);
    }

    public function team(): void
    {
        $this->view('frontend/team', [
            'title' => 'Leadership Team',
            'roles' => (new TeamRole())->published(),
        ]);
    }
}
