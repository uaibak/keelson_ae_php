<?php

declare(strict_types=1);

final class ProjectController extends Controller
{
    public function index(): void
    {
        $projectModel = new Project();
        $industryModel = new Industry();
        $industry = isset($_GET['industry']) ? trim((string) $_GET['industry']) : null;
        $status = isset($_GET['project_status']) ? trim((string) $_GET['project_status']) : null;
        if ($industry === '') {
            $industry = null;
        }
        if ($status === '') {
            $status = null;
        }

        if ($industry !== null && $industryModel->findByName($industry) === null) {
            $industry = null;
        }
        if ($status !== null && !in_array($status, ['planned', 'ongoing', 'completed'], true)) {
            $status = null;
        }

        $this->view('frontend/projects', [
            'title' => 'Projects',
            'projects' => $projectModel->all($industry, true, $status),
            'categorizedProjects' => [
                'planned' => $projectModel->all($industry, true, 'planned'),
                'ongoing' => $projectModel->all($industry, true, 'ongoing'),
                'completed' => $projectModel->all($industry, true, 'completed'),
            ],
            'timelineProjects' => $projectModel->timeline($industry),
            'industries' => $industryModel->published(),
            'selectedIndustry' => $industry,
            'selectedProjectStatus' => $status,
        ]);
    }

    public function show(array $params): void
    {
        $model = new Project();
        $project = $model->findBySlug((string) $params['slug'], true);

        if (!$project) {
            http_response_code(404);
            (new HomeController())->notFound();
            return;
        }

        $this->view('frontend/project-single', [
            'title' => $project['meta_title'] ?: $project['title'],
            'project' => $project,
            'galleryImages' => $this->buildProjectGallery($model, $project),
        ]);
    }

    private function buildProjectGallery(Project $model, array $project): array
    {
        $images = [];

        if (!empty($project['featured_image'])) {
            $images[] = (string) $project['featured_image'];
        }

        $galleryRows = $model->galleryByProjectId((int) $project['id']);
        foreach ($galleryRows as $row) {
            $path = (string) ($row['image_path'] ?? '');
            if ($path !== '') {
                $images[] = $path;
            }
        }

        return array_values(array_unique($images));
    }
}
