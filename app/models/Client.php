<?php

declare(strict_types=1);

final class Client extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM clients')->fetchColumn();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM clients ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function published(int $limit = 6): array
    {
        $stmt = $this->db->prepare('SELECT * FROM clients WHERE status = :status ORDER BY created_at DESC LIMIT :lim');
        $stmt->bindValue(':status', 'published');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM clients WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO clients (name, website, logo_image, status)
             VALUES (:name, :website, :logo_image, :status)'
        );
        $stmt->execute($data);
    }

    public function updateById(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE clients SET
                name = :name,
                website = :website,
                logo_image = :logo_image,
                status = :status
             WHERE id = :id'
        );
        $stmt->execute($data);
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM clients WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
