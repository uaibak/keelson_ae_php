<?php

declare(strict_types=1);

final class TeamRole extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM team_roles')->fetchColumn();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM team_roles ORDER BY display_order ASC, created_at ASC');
        return $stmt->fetchAll();
    }

    public function published(?int $limit = null): array
    {
        $sql = 'SELECT * FROM team_roles WHERE status = :status ORDER BY display_order ASC, created_at ASC';
        if ($limit !== null) {
            $sql .= ' LIMIT :lim';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':status', 'published');
        if ($limit !== null) {
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM team_roles WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO team_roles (name, role_title, profile_summary, profile_image, display_order, status)
             VALUES (:name, :role_title, :profile_summary, :profile_image, :display_order, :status)'
        );
        $stmt->execute($data);
    }

    public function updateById(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE team_roles SET
                name = :name,
                role_title = :role_title,
                profile_summary = :profile_summary,
                profile_image = :profile_image,
                display_order = :display_order,
                status = :status
             WHERE id = :id'
        );
        $stmt->execute($data);
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM team_roles WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
