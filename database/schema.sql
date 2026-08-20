-- ============================================================
-- IQAN ACADEMY
-- SCRIPT COMPLET MYSQL / MARIADB
-- ============================================================

CREATE DATABASE IF NOT EXISTS iqan_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE iqan_academy;

-- ============================================================
-- 1. ADMINISTRATEURS
-- ============================================================

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 2. ACTUALITES
-- ============================================================

CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(191) NOT NULL,
    excerpt TEXT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) NULL,
    category ENUM('actualite','evenement','annonce') NOT NULL DEFAULT 'actualite',
    published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_news_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 3. GALERIE
-- ============================================================

CREATE TABLE IF NOT EXISTS gallery (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    image VARCHAR(255) NOT NULL,
    category ENUM(
        'activites',
        'classes',
        'evenements',
        'installations'
    ) NOT NULL DEFAULT 'activites',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 4. MESSAGES DE CONTACT
-- ============================================================

CREATE TABLE IF NOT EXISTS messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    read_status TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 5. DEMANDES D'INSCRIPTION
-- ============================================================

CREATE TABLE IF NOT EXISTS admissions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    child_name VARCHAR(100) NOT NULL,
    child_birthdate DATE NOT NULL,
    child_gender ENUM('M','F') NOT NULL,
    parent_name VARCHAR(100) NOT NULL,
    parent_email VARCHAR(100) NOT NULL,
    parent_phone VARCHAR(20) NOT NULL,
    address TEXT NULL,
    program ENUM(
        'creche',
        'petite',
        'moyenne',
        'grande'
    ) NOT NULL,
    start_date DATE NULL,
    notes TEXT NULL,
    status ENUM(
        'pending',
        'reviewed',
        'accepted',
        'rejected'
    ) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 6. EQUIPE PEDAGOGIQUE
-- ============================================================

CREATE TABLE IF NOT EXISTS team (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    bio TEXT NULL,
    photo VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 7. TEMOIGNAGES
-- ============================================================

CREATE TABLE IF NOT EXISTS testimonials (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    parent_name VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    published TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DONNEES INITIALES
-- ============================================================

-- ============================================================
-- ADMINISTRATEUR
-- ============================================================

INSERT INTO admins (
    username,
    password,
    email
)
SELECT
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin@iqanacademy.sn'
WHERE NOT EXISTS (
    SELECT 1
    FROM admins
    WHERE username = 'admin'
);

-- ============================================================
-- ACTUALITES
-- ============================================================

INSERT INTO news (
    title,
    slug,
    excerpt,
    content,
    image,
    category,
    published
)
SELECT
    'Rentrée scolaire 2025-2026',
    'rentree-scolaire-2025-2026',
    'La rentrée scolaire de IQAN Academy aura lieu le 1er septembre 2025.',
    'Chers parents, nous sommes ravis de vous accueillir pour la nouvelle année scolaire 2025-2026. Les inscriptions sont ouvertes et nous avons hâte de recevoir vos enfants dans notre établissement.',
    'assets/images/histoire-ecole-africaine.jpg',
    'annonce',
    1
WHERE NOT EXISTS (
    SELECT 1
    FROM news
    WHERE slug = 'rentree-scolaire-2025-2026'
);

INSERT INTO news (
    title,
    slug,
    excerpt,
    content,
    image,
    category,
    published
)
SELECT
    'Fête de fin d''année',
    'fete-fin-annee',
    'Une célébration mémorable avec nos petits champions !',
    'Notre fête de fin d''année a été un moment magique rempli de joie, de danse et de sourires. Les enfants ont présenté de magnifiques spectacles devant leurs parents.',
    'assets/images/recreation-enfants-africains.jpg',
    'evenement',
    1
WHERE NOT EXISTS (
    SELECT 1
    FROM news
    WHERE slug = 'fete-fin-annee'
);

INSERT INTO news (
    title,
    slug,
    excerpt,
    content,
    image,
    category,
    published
)
SELECT
    'Atelier de peinture créative',
    'atelier-peinture-creative',
    'Nos petits artistes ont laissé libre cours à leur imagination.',
    'Chaque semaine, nos enfants participent à des ateliers créatifs. Cette semaine, c''était la peinture ! Découvrez leurs œuvres dans notre galerie.',
    'assets/images/activite-maternelle-africaine.jpg',
    'actualite',
    1
WHERE NOT EXISTS (
    SELECT 1
    FROM news
    WHERE slug = 'atelier-peinture-creative'
);

-- ============================================================
-- GALERIE
-- ============================================================

INSERT INTO gallery (
    title,
    description,
    image,
    category,
    sort_order
)
SELECT
    'Cours de musique',
    'Les enfants découvrent les instruments africains',
    'assets/images/musique-africaine.jpg',
    'activites',
    1
WHERE NOT EXISTS (
    SELECT 1 FROM gallery WHERE title = 'Cours de musique'
);

INSERT INTO gallery (
    title,
    description,
    image,
    category,
    sort_order
)
SELECT
    'Salle de classe',
    'Un espace lumineux et coloré pour apprendre',
    'assets/images/classe-maternelle.jpg',
    'classes',
    2
WHERE NOT EXISTS (
    SELECT 1 FROM gallery WHERE title = 'Salle de classe'
);

INSERT INTO gallery (
    title,
    description,
    image,
    category,
    sort_order
)
SELECT
    'Cour de récréation',
    'Un espace sécurisé pour jouer en plein air',
    'assets/images/recreation-enfants-africains.jpg',
    'installations',
    3
WHERE NOT EXISTS (
    SELECT 1 FROM gallery WHERE title = 'Cour de récréation'
);

INSERT INTO gallery (
    title,
    description,
    image,
    category,
    sort_order
)
SELECT
    'Atelier cuisine',
    'Apprendre en cuisinant des plats sénégalais',
    'assets/images/atelier-cuisine-senegalaise.jpg',
    'activites',
    4
WHERE NOT EXISTS (
    SELECT 1 FROM gallery WHERE title = 'Atelier cuisine'
);

INSERT INTO gallery (
    title,
    description,
    image,
    category,
    sort_order
)
SELECT
    'Journée portes ouvertes',
    'Parents et futurs élèves découvrent notre école',
    'assets/images/hero-enfants-africains.jpg',
    'evenements',
    5
WHERE NOT EXISTS (
    SELECT 1 FROM gallery WHERE title = 'Journée portes ouvertes'
);

INSERT INTO gallery (
    title,
    description,
    image,
    category,
    sort_order
)
SELECT
    'Bibliothèque',
    'Coin lecture avec livres en français et wolof',
    'assets/images/bibliotheque-enfants.jpg',
    'installations',
    6
WHERE NOT EXISTS (
    SELECT 1 FROM gallery WHERE title = 'Bibliothèque'
);

-- ============================================================
-- EQUIPE PEDAGOGIQUE
-- ============================================================

INSERT INTO team (
    name,
    role,
    bio,
    photo,
    sort_order
)
SELECT
    'Mme Aminata Diop',
    'Directrice',
    'Plus de 15 ans d''expérience en pédagogie maternelle, diplômée de l''ENS Dakar.',
    'assets/images/equipe-aminata-diop.jpg',
    1
WHERE NOT EXISTS (
    SELECT 1 FROM team WHERE name = 'Mme Aminata Diop'
);

INSERT INTO team (
    name,
    role,
    bio,
    photo,
    sort_order
)
SELECT
    'Mme Fatou Sall',
    'Enseignante Petite Section',
    'Spécialisée en éveil artistique et développement moteur.',
    'assets/images/equipe-fatou-sall.jpg',
    2
WHERE NOT EXISTS (
    SELECT 1 FROM team WHERE name = 'Mme Fatou Sall'
);

INSERT INTO team (
    name,
    role,
    bio,
    photo,
    sort_order
)
SELECT
    'M. Ibrahima Ndiaye',
    'Enseignant Moyenne Section',
    'Passionné de sciences naturelles et de jardinage avec les enfants.',
    'assets/images/equipe-ibrahima-ndiaye.jpg',
    3
WHERE NOT EXISTS (
    SELECT 1 FROM team WHERE name = 'M. Ibrahima Ndiaye'
);

INSERT INTO team (
    name,
    role,
    bio,
    photo,
    sort_order
)
SELECT
    'Mme Mariama Ba',
    'Enseignante Grande Section',
    'Préparation à l''entrée en primaire et lecture-écriture.',
    'assets/images/equipe-mariama-ba.jpg',
    4
WHERE NOT EXISTS (
    SELECT 1 FROM team WHERE name = 'Mme Mariama Ba'
);

-- ============================================================
-- TEMOIGNAGES
-- ============================================================

INSERT INTO testimonials (
    parent_name,
    content,
    rating,
    published
)
SELECT
    'Mme Diallo',
    'IQAN Academy a transformé notre fille. Elle adore aller à l''école chaque matin ! L''équipe est attentionnée et professionnelle.',
    5,
    1
WHERE NOT EXISTS (
    SELECT 1 FROM testimonials WHERE parent_name = 'Mme Diallo'
);

INSERT INTO testimonials (
    parent_name,
    content,
    rating,
    published
)
SELECT
    'M. Sow',
    'Un environnement sécurisé et stimulant. Notre fils a fait d''énormes progrès en français et en mathématiques.',
    5,
    1
WHERE NOT EXISTS (
    SELECT 1 FROM testimonials WHERE parent_name = 'M. Sow'
);

INSERT INTO testimonials (
    parent_name,
    content,
    rating,
    published
)
SELECT
    'Mme Fall',
    'La diversité culturelle et les valeurs sénégalaises enseignées ici sont remarquables. Je recommande vivement !',
    5,
    1
WHERE NOT EXISTS (
    SELECT 1 FROM testimonials WHERE parent_name = 'Mme Fall'
);
