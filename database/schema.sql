CREATE DATABASE IF NOT EXISTS keelsona_keelson_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE keelsona_keelson_db;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin','editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    project_status ENUM('planned','ongoing','completed') DEFAULT 'ongoing',
    industry VARCHAR(150),
    location VARCHAR(150),
    year YEAR,
    start_date DATE NULL,
    end_date DATE NULL,
    client VARCHAR(150),
    services_provided TEXT,
    meta_title VARCHAR(220) NULL,
    meta_description VARCHAR(255) NULL,
    featured_image VARCHAR(255),
    status ENUM('draft','published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE project_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_project_images_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE industries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT NULL,
    status ENUM('draft','published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    status ENUM('draft','published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE team_roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    role_title VARCHAR(200) NOT NULL,
    profile_summary TEXT NOT NULL,
    profile_image VARCHAR(255) NULL,
    display_order INT NOT NULL DEFAULT 1,
    status ENUM('draft','published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE company_profile (
    id TINYINT UNSIGNED PRIMARY KEY,
    company_name VARCHAR(200) NOT NULL,
    tagline VARCHAR(255) NOT NULL,
    short_description TEXT NOT NULL,
    established_year VARCHAR(20) NOT NULL,
    location VARCHAR(150) NOT NULL,
    team_strength VARCHAR(100) NOT NULL,
    ceo_name VARCHAR(150) NOT NULL,
    contact_email VARCHAR(150) NOT NULL,
    contact_phone VARCHAR(80) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) UNIQUE NOT NULL,
    description TEXT NOT NULL,
    event_date DATE,
    location VARCHAR(150),
    featured_image VARCHAR(255),
    status ENUM('draft','published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(50),
    company VARCHAR(150),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    website VARCHAR(255) NULL,
    logo_image VARCHAR(255) NULL,
    status ENUM('draft','published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO industries (name, slug, description, status) VALUES
('Oil & Gas', 'oil-gas', 'Brownfield and greenfield technical support.', 'published'),
('Marine & Offshore', 'marine-offshore', 'Shipyard and offshore engineering services.', 'published'),
('Infrastructure', 'infrastructure', 'MEP and infrastructure project support.', 'published'),
('Power & Utilities', 'power-utilities', 'Power and water technical operations.', 'published'),
('Manufacturing', 'manufacturing', 'Industrial manufacturing technical services.', 'published'),
('Commercial Facilities', 'commercial-facilities', 'Operations and maintenance for commercial facilities.', 'published');

INSERT INTO services (name, slug, description, status) VALUES
('Mechanical Services', 'mechanical-services', 'Installation, maintenance, and shutdown support.', 'published'),
('Electrical Works', 'electrical-works', 'Power distribution, testing, and commissioning.', 'published'),
('Instrumentation', 'instrumentation', 'Calibration, loop checks, and field integration.', 'published'),
('Facility Maintenance', 'facility-maintenance', 'Preventive and corrective operations support.', 'published'),
('Project Management', 'project-management', 'Planning, execution, quality, and documentation.', 'published'),
('Manpower Supply', 'manpower-supply', 'Qualified workforce for industrial projects.', 'published');

INSERT INTO team_roles (name, role_title, profile_summary, display_order, status) VALUES
('Muhammad Ajmal Noman', 'Chief Executive Officer (CEO)', 'Leads KEELSON strategic direction, growth, governance, and client relationships across UAE operations.', 1, 'published'),
('Sajid Khan', 'Chief Operating Officer (COO)', 'Oversees daily operations, execution planning, and delivery performance across all active service lines.', 2, 'published'),
('Rizwan Ahmed', 'Technical Director', 'Guides engineering standards, technical quality assurance, and multidisciplinary technical supervision.', 3, 'published'),
('Bilal Hussain', 'Projects Director', 'Manages project portfolio controls, scheduling, stakeholder alignment, and on-time project completion.', 4, 'published'),
('Nabeel Qureshi', 'HSE Manager', 'Drives health, safety, and environmental compliance to maintain zero-harm jobsite operations.', 5, 'published'),
('Amna Farooq', 'HR & Administration Manager', 'Leads workforce planning, talent support, and administrative governance for scalable operations.', 6, 'published');

INSERT INTO company_profile (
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
    'KEELSON Technical Services',
    'Engineering Reliable Technical Services Across UAE',
    'KEELSON Technical Services delivers mechanical, electrical, instrumentation, and project support solutions with corporate-grade quality and safety compliance.',
    '2017',
    'Dubai, UAE',
    '120+ professionals',
    'Muhammad Ajmal Noman',
    'info@keelson.ae',
    '+971 4 000 0000'
);

INSERT INTO clients (name, website, logo_image, status) VALUES
('Dubai Marine Logistics', 'https://example.com/dubai-marine-logistics', NULL, 'published'),
('Gulf Industrial Fabrication', 'https://example.com/gulf-industrial-fabrication', NULL, 'published'),
('Emirates Utilities Group', 'https://example.com/emirates-utilities-group', NULL, 'published'),
('Al Noor Infrastructure', 'https://example.com/al-noor-infrastructure', NULL, 'draft');

INSERT INTO projects (
    title,
    slug,
    description,
    project_status,
    industry,
    location,
    year,
    start_date,
    end_date,
    client,
    services_provided,
    meta_title,
    meta_description,
    featured_image,
    status
) VALUES
(
    'Offshore Pump Station Upgrade',
    'offshore-pump-station-upgrade',
    'End-to-end mechanical and electrical upgrade of an offshore pump station including commissioning and reliability testing.',
    'completed',
    'Marine & Offshore',
    'Jebel Ali, Dubai',
    2025,
    '2025-01-15',
    '2025-09-20',
    'Dubai Marine Logistics',
    'Mechanical retrofit, cable routing, control panel integration, FAT/SAT support.',
    'Offshore Pump Station Upgrade | KEELSON',
    'Mechanical and electrical upgrade project delivered for offshore operations in Dubai.',
    NULL,
    'published'
),
(
    'Industrial Substation Modernization',
    'industrial-substation-modernization',
    'Modernization of legacy switchgear and power distribution network for improved plant uptime and safety.',
    'ongoing',
    'Power & Utilities',
    'Abu Dhabi, UAE',
    2024,
    '2024-11-01',
    NULL,
    'Emirates Utilities Group',
    'Switchgear replacement, testing, commissioning, documentation.',
    'Industrial Substation Modernization | KEELSON',
    'Substation modernization for enhanced operational safety and reliability.',
    NULL,
    'published'
),
(
    'Warehouse Automation Integration',
    'warehouse-automation-integration',
    'Instrumentation and controls deployment for automated warehouse process flow and monitoring.',
    'planned',
    'Manufacturing',
    'Sharjah, UAE',
    2026,
    '2026-06-01',
    NULL,
    'Gulf Industrial Fabrication',
    'Instrumentation setup, PLC integration, functional validation.',
    'Warehouse Automation Integration | KEELSON',
    'Instrumentation and controls integration project for industrial warehousing.',
    NULL,
    'draft'
);

INSERT INTO events (
    title,
    slug,
    description,
    event_date,
    location,
    featured_image,
    status
) VALUES
(
    'Annual Safety Excellence Workshop',
    'annual-safety-excellence-workshop',
    'Company-wide workshop focused on safe operations, risk mitigation, and incident prevention best practices.',
    '2026-05-12',
    'Dubai, UAE',
    NULL,
    'published'
),
(
    'Technical Leadership Forum',
    'technical-leadership-forum',
    'Cross-functional engineering forum discussing innovation, execution quality, and digital transformation initiatives.',
    '2026-07-08',
    'Abu Dhabi, UAE',
    NULL,
    'published'
),
(
    'Community Hiring Open Day',
    'community-hiring-open-day',
    'Recruitment and onboarding event to connect skilled professionals with ongoing industrial projects.',
    '2026-03-20',
    'Sharjah, UAE',
    NULL,
    'draft'
);

INSERT INTO contacts (name, email, phone, company, message, is_read) VALUES
('Ahmed Raza', 'ahmed.raza@example.com', '+971 50 123 4567', 'Raza Engineering LLC', 'We need shutdown support for an ongoing offshore maintenance campaign. Please share availability.', 0),
('Fatima Noor', 'fatima.noor@example.com', '+971 52 444 9911', 'Noor Facilities', 'Looking for preventive maintenance contract options for our commercial facilities in Dubai.', 1),
('Daniel James', 'daniel.james@example.com', '+971 55 876 2201', 'EUG', 'Can your team support commissioning of a new utility substation next quarter?', 0);

-- Create the first admin manually after deployment.
-- Example:
-- INSERT INTO admins (name, email, password, role)
-- VALUES ('Super Admin', 'admin@yourdomain.com', '<bcrypt_hash_here>', 'super_admin');
