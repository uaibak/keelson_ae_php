<?php

declare(strict_types=1);

final class Event extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM events')->fetchColumn();
    }

    public function upcoming(int $limit = 6): array
    {
        $stmt = $this->db->prepare('SELECT * FROM events WHERE status = :status AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT :lim');
        $stmt->bindValue(':status', 'published');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM events ORDER BY event_date DESC, created_at DESC');
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug, bool $onlyPublished = false): ?array
    {
        $sql = 'SELECT * FROM events WHERE slug = :slug';
        if ($onlyPublished) {
            $sql .= ' AND status = :status';
        }
        $sql .= ' LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':slug', $slug);
        if ($onlyPublished) {
            $stmt->bindValue(':status', 'published');
        }
        $stmt->execute();
        $event = $stmt->fetch();

        return $event ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO events (title, slug, description, event_date, location, featured_image, status)
             VALUES (:title, :slug, :description, :event_date, :location, :featured_image, :status)'
        );
        $stmt->execute($data);
    }

    public function updateBySlug(string $slug, array $data): void
    {
        $data['slug_ref'] = $slug;
        $stmt = $this->db->prepare(
            'UPDATE events SET
                title = :title,
                slug = :slug,
                description = :description,
                event_date = :event_date,
                location = :location,
                featured_image = :featured_image,
                status = :status
             WHERE slug = :slug_ref'
        );
        $stmt->execute($data);
    }

    public function deleteBySlug(string $slug): void
    {
        $stmt = $this->db->prepare('DELETE FROM events WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
    }
}