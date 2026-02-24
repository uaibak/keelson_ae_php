<?php

declare(strict_types=1);

final class Contact extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
    }

    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts ORDER BY created_at DESC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM contacts ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contacts (name, email, phone, company, message) VALUES (:name, :email, :phone, :company, :message)'
        );

        $stmt->execute($data);
    }

    public function markRead(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE contacts SET is_read = 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}