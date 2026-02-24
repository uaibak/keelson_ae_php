<?php

declare(strict_types=1);

final class AdminDashboardController extends Controller
{
    public function index(): void
    {
        $projectModel = new Project();
        $eventModel = new Event();
        $serviceModel = new Service();
        $teamRoleModel = new TeamRole();
        $industryModel = new Industry();
        $clientModel = new Client();
        $contactModel = new Contact();

        $this->view('admin/dashboard', [
            'title' => 'Dashboard',
            'projectCount' => $projectModel->countAll(),
            'eventCount' => $eventModel->countAll(),
            'serviceCount' => $serviceModel->countAll(),
            'teamRoleCount' => $teamRoleModel->countAll(),
            'industryCount' => $industryModel->countAll(),
            'clientCount' => $clientModel->countAll(),
            'contactCount' => $contactModel->countAll(),
            'recentContacts' => $contactModel->recent(5),
            'recentProjects' => $projectModel->recent(5),
            'recentEvents' => $eventModel->upcoming(5),
        ]);
    }
}
