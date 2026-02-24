<?php

declare(strict_types=1);

final class Industry extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM industries')->fetchColumn();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM industries ORDER BY name ASC');
        return $stmt->fetchAll();
    }

    public function published(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM industries WHERE status = :status ORDER BY name ASC');
        $stmt->execute(['status' => 'published']);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM industries WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function findByName(string $name): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM industries WHERE name = :name LIMIT 1');
        $stmt->execute(['name' => $name]);
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM industries WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO industries (name, slug, description, status)
             VALUES (:name, :slug, :description, :status)'
        );
        $stmt->execute($data);
    }

    public function updateById(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE industries SET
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
        $stmt = $this->db->prepare('DELETE FROM industries WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
