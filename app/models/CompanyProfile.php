<?php

declare(strict_types=1);

final class CompanyProfile extends Model
{
    public function get(): array
    {
        $stmt = $this->db->query('SELECT * FROM company_profile WHERE id = 1 LIMIT 1');
        $item = $stmt->fetch();

        return is_array($item) ? $item : [];
    }

    public function save(array $data): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO company_profile (
                id,
                company_name,
                tagline,
                short_description,
                established_year,
                location,
                team_strength,
                ceo_name,
                contact_email,
                contact_phone
            ) VALUES (
                1,
                :company_name,
                :tagline,
                :short_description,
                :established_year,
                :location,
                :team_strength,
                :ceo_name,
                :contact_email,
                :contact_phone
            )
            ON DUPLICATE KEY UPDATE
                company_name = VALUES(company_name),
                tagline = VALUES(tagline),
                short_description = VALUES(short_description),
                established_year = VALUES(established_year),
                location = VALUES(location),
                team_strength = VALUES(team_strength),
                ceo_name = VALUES(ceo_name),
                contact_email = VALUES(contact_email),
                contact_phone = VALUES(contact_phone)'
        );
        $stmt->execute($data);
    }
}
