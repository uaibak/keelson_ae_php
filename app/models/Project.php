<?php

declare(strict_types=1);

final class Project extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    }

    public function recent(int $limit = 3): array
    {
        $stmt = $this->db->prepare('SELECT * FROM projects WHERE status = :status ORDER BY created_at DESC LIMIT :lim');
        $stmt->bindValue(':status', 'published');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function all(?string $industry = null, bool $onlyPublished = false, ?string $projectStatus = null): array
    {
        $sql = 'SELECT * FROM projects WHERE 1=1';
        $params = [];

        if ($onlyPublished) {
            $sql .= ' AND status = :status';
            $params['status'] = 'published';
        }

        if ($industry) {
            $sql .= ' AND industry = :industry';
            $params['industry'] = $industry;
        }

        if ($projectStatus !== null && in_array($projectStatus, ['planned', 'ongoing', 'completed'], true)) {
            $sql .= ' AND project_status = :project_status';
            $params['project_status'] = $projectStatus;
        }

        $sql .= ' ORDER BY created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function industries(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT industry FROM projects WHERE industry IS NOT NULL AND industry <> "" ORDER BY industry ASC');
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug, bool $onlyPublished = false): ?array
    {
        $sql = 'SELECT * FROM projects WHERE slug = :slug';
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
        $item = $stmt->fetch();

        return $item ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO projects (title, slug, description, project_status, industry, location, year, start_date, end_date, client, services_provided, meta_title, meta_description, featured_image, status)
            VALUES (:title, :slug, :description, :project_status, :industry, :location, :year, :start_date, :end_date, :client, :services_provided, :meta_title, :meta_description, :featured_image, :status)'
        );

        $stmt->execute($data);
        return (int) $this->db->lastInsertId();
    }

    public function updateBySlug(string $slug, array $data): void
    {
        $data['slug_ref'] = $slug;
        $stmt = $this->db->prepare(
            'UPDATE projects SET
                title = :title,
                slug = :slug,
                description = :description,
                project_status = :project_status,
                industry = :industry,
                location = :location,
                year = :year,
                start_date = :start_date,
                end_date = :end_date,
                client = :client,
                services_provided = :services_provided,
                meta_title = :meta_title,
                meta_description = :meta_description,
                featured_image = :featured_image,
                status = :status
             WHERE slug = :slug_ref'
        );
        $stmt->execute($data);
    }

    public function deleteBySlug(string $slug): void
    {
        $stmt = $this->db->prepare('DELETE FROM projects WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
    }

    public function timeline(?string $industry = null): array
    {
        $sql = 'SELECT * FROM projects WHERE status = :status';
        $params = ['status' => 'published'];

        if ($industry) {
            $sql .= ' AND industry = :industry';
            $params['industry'] = $industry;
        }

        $sql .= ' ORDER BY COALESCE(end_date, start_date, DATE(created_at)) DESC, created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function galleryByProjectId(int $projectId): array
    {
        $stmt = $this->db->prepare('SELECT id, image_path, sort_order FROM project_images WHERE project_id = :project_id ORDER BY sort_order ASC, id ASC');
        $stmt->execute(['project_id' => $projectId]);
        return $stmt->fetchAll();
    }

    public function addGalleryImages(int $projectId, array $imagePaths): void
    {
        if ($imagePaths === []) {
            return;
        }

        $orderStmt = $this->db->prepare('SELECT COALESCE(MAX(sort_order), 0) FROM project_images WHERE project_id = :project_id');
        $orderStmt->execute(['project_id' => $projectId]);
        $sortOrder = (int) $orderStmt->fetchColumn();

        $stmt = $this->db->prepare('INSERT INTO project_images (project_id, image_path, sort_order) VALUES (:project_id, :image_path, :sort_order)');
        foreach ($imagePaths as $path) {
            $sortOrder++;
            $stmt->execute([
                'project_id' => $projectId,
                'image_path' => $path,
                'sort_order' => $sortOrder,
            ]);
        }
    }

    public function deleteGalleryImagesByIds(int $projectId, array $imageIds): array
    {
        if ($imageIds === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($imageIds), '?'));
        $params = array_merge([$projectId], $imageIds);

        $select = $this->db->prepare('SELECT image_path FROM project_images WHERE project_id = ? AND id IN (' . $placeholders . ')');
        $select->execute($params);
        $paths = array_map(static fn (array $row): string => (string) $row['image_path'], $select->fetchAll());

        $delete = $this->db->prepare('DELETE FROM project_images WHERE project_id = ? AND id IN (' . $placeholders . ')');
        $delete->execute($params);

        return $paths;
    }
}
