<?php

declare(strict_types=1);

final class Service extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM services')->fetchColumn();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM services ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function published(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE status = :status ORDER BY created_at DESC');
        $stmt->execute(['status' => 'published']);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO services (name, slug, description, status)
             VALUES (:name, :slug, :description, :status)'
        );
        $stmt->execute($data);
    }

    public function updateById(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE services SET
                name = :name,
                slug = :slug,
                description = :description,
                status = :status
             WHERE id = :id'
        );
        $stmt->execute($data);
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM services WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
