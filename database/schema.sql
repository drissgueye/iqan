-- IQAN Academy - Base de données
CREATE DATABASE IF NOT EXISTS iqan_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE iqan_academy;

-- Administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Actualités
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    excerpt TEXT,
    content TEXT NOT NULL,
    image VARCHAR(255),
    category ENUM('actualite', 'evenement', 'annonce') DEFAULT 'actualite',
    published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Galerie photos
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    category ENUM('activites', 'classes', 'evenements', 'installations') DEFAULT 'activites',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages de contact
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    read_status TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demandes d'inscription
CREATE TABLE IF NOT EXISTS admissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_name VARCHAR(100) NOT NULL,
    child_birthdate DATE NOT NULL,
    child_gender ENUM('M', 'F') NOT NULL,
    parent_name VARCHAR(100) NOT NULL,
    parent_email VARCHAR(100) NOT NULL,
    parent_phone VARCHAR(20) NOT NULL,
    address TEXT,
    program ENUM('creche', 'petite', 'moyenne', 'grande') NOT NULL,
    start_date DATE,
    notes TEXT,
    status ENUM('pending', 'reviewed', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Équipe pédagogique
CREATE TABLE IF NOT EXISTS team (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    bio TEXT,
    photo VARCHAR(255),
    sort_order INT DEFAULT 0
);

-- Témoignages
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_name VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    rating INT DEFAULT 5,
    published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Données initiales
INSERT INTO admins (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@iqanacademy.sn');

INSERT INTO news (title, slug, excerpt, content, image, category) VALUES
('Rentrée scolaire 2025-2026', 'rentree-scolaire-2025-2026',
 'La rentrée scolaire de IQAN Academy aura lieu le 1er septembre 2025.',
 'Chers parents, nous sommes ravis de vous accueillir pour la nouvelle année scolaire 2025-2026. Les inscriptions sont ouvertes et nous avons hâte de recevoir vos enfants dans notre établissement.',
 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800', 'annonce'),

('Fête de fin d''année', 'fete-fin-annee',
 'Une célébration mémorable avec nos petits champions !',
 'Notre fête de fin d''année a été un moment magique rempli de joie, de danse et de sourires. Les enfants ont présenté de magnifiques spectacles devant leurs parents.',
 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=800', 'evenement'),

('Atelier de peinture créative', 'atelier-peinture-creative',
 'Nos petits artistes ont laissé libre cours à leur imagination.',
 'Chaque semaine, nos enfants participent à des ateliers créatifs. Cette semaine, c''était la peinture ! Découvrez leurs œuvres dans notre galerie.',
 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=800', 'actualite');

INSERT INTO gallery (title, description, image, category, sort_order) VALUES
('Cours de musique', 'Les enfants découvrent les instruments africains', 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=600', 'activites', 1),
('Salle de classe', 'Un espace lumineux et coloré pour apprendre', 'https://images.unsplash.com/photo-1580582932707-658ea7262640?w=600', 'classes', 2),
('Cour de récréation', 'Un espace sécurisé pour jouer en plein air', 'https://images.unsplash.com/photo-1564429238069-3a5223a1e5f9?w=600', 'installations', 3),
('Atelier cuisine', 'Apprendre en cuisinant des plats sénégalais', 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=600', 'activites', 4),
('Journée portes ouvertes', 'Parents et futurs élèves découvrent notre école', 'https://images.unsplash.com/photo-1529390079861-591de354faf5?w=600', 'evenements', 5),
('Bibliothèque', 'Coin lecture avec livres en français et wolof', 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=600', 'installations', 6);

INSERT INTO team (name, role, bio, photo, sort_order) VALUES
('Mme Aminata Diop', 'Directrice', 'Plus de 15 ans d''expérience en pédagogie maternelle, diplômée de l''ENS Dakar.', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300', 1),
('Mme Fatou Sall', 'Enseignante Petite Section', 'Spécialisée en éveil artistique et développement moteur.', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=300', 2),
('M. Ibrahima Ndiaye', 'Enseignant Moyenne Section', 'Passionné de sciences naturelles et de jardinage avec les enfants.', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=300', 3),
('Mme Mariama Ba', 'Enseignante Grande Section', 'Préparation à l''entrée en primaire et lecture-écriture.', 'https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?w=300', 4);

INSERT INTO testimonials (parent_name, content, rating) VALUES
('Mme Diallo', 'IQAN Academy a transformé notre fille. Elle adore aller à l''école chaque matin ! L''équipe est attentionnée et professionnelle.', 5),
('M. Sow', 'Un environnement sécurisé et stimulant. Notre fils a fait d''énormes progrès en français et en mathématiques.', 5),
('Mme Fall', 'La diversité culturelle et les valeurs sénégalaises enseignées ici sont remarquables. Je recommande vivement !', 5);
