<?php

declare(strict_types=1);

final class EventController extends Controller
{
    public function index(): void
    {
        $model = new Event();
        $this->view('frontend/events', [
            'title' => 'Events',
            'events' => $model->upcoming(50),
        ]);
    }

    public function show(array $params): void
    {
        $model = new Event();
        $event = $model->findBySlug((string) $params['slug'], true);

        if (!$event || strtotime((string) $event['event_date']) < strtotime(date('Y-m-d'))) {
            http_response_code(404);
            (new HomeController())->notFound();
            return;
        }

        $this->view('frontend/event-single', [
            'title' => $event['title'],
            'event' => $event,
        ]);
    }
}