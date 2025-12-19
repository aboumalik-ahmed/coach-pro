DROP DATABASE IF EXISTS coachpro;
CREATE DATABASE coachpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE coachpro;

-- Table users
CREATE TABLE users (
    user_id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('sportif', 'coach') NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    adresse VARCHAR(255),
    age TINYINT UNSIGNED NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion DATETIME,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- Table sportifs
CREATE TABLE sportifs (
    sportif_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    niveau ENUM('débutant', 'intermédiaire', 'avancé', 'compétiteur') DEFAULT 'débutant',
    photo_profil VARCHAR(255) DEFAULT 'default-sportif.jpg',
    objectifs TEXT,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_niveau (niveau)
) ENGINE=InnoDB;

-- Table coachs
CREATE TABLE coachs (
    coach_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    niveau ENUM('débutant', 'intermédiaire', 'avancé', 'expert', 'professionnel') DEFAULT 'débutant',
    annees_experience TINYINT UNSIGNED DEFAULT 0,
    photo VARCHAR(255) DEFAULT 'default-coach.jpg',
    bio TEXT,
    tarif_horaire DECIMAL(10,2),
    note_moyenne DECIMAL(3,2) DEFAULT 0.00,
    nombre_avis INT UNSIGNED DEFAULT 0,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_niveau (niveau)
) ENGINE=InnoDB;

-- Table disciplines
CREATE TABLE disciplines (
    discipline_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

-- Table disciplines_sportives
CREATE TABLE disciplines_sportives (
    discipline_id INT UNSIGNED NOT NULL,
    coach_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (discipline_id, coach_id),
    FOREIGN KEY (discipline_id) REFERENCES disciplines(discipline_id) ON DELETE CASCADE,
    FOREIGN KEY (coach_id) REFERENCES coachs(coach_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table certifications
CREATE TABLE certifications (
    certification_id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    organisme VARCHAR(255),
    date_obtenu DATE NOT NULL,
    coach_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (coach_id) REFERENCES coachs(coach_id) ON DELETE CASCADE,
    INDEX idx_coach (coach_id)
) ENGINE=InnoDB;

-- Table disponibilites
CREATE TABLE disponibilites (
    disponibilite_id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    jour_semaine ENUM('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche') NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    est_disponible BOOLEAN DEFAULT TRUE,
    coach_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (coach_id) REFERENCES coachs(coach_id) ON DELETE CASCADE,
    INDEX idx_coach_jour (coach_id, jour_semaine)
) ENGINE=InnoDB;

-- Table reservations
CREATE TABLE reservations (
    reservation_id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    date_seance DATETIME NOT NULL,
    duree_minutes SMALLINT UNSIGNED DEFAULT 60,
    statut ENUM('en_attente', 'acceptée', 'refusée', 'annulée', 'terminée') DEFAULT 'en_attente',
    prix DECIMAL(10,2),
    lieu VARCHAR(255),
    notes_sportif TEXT,
    notes_coach TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    sportif_id INT UNSIGNED NOT NULL,
    coach_id INT UNSIGNED NOT NULL,
    discipline_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (sportif_id) REFERENCES sportifs(sportif_id) ON DELETE CASCADE,
    FOREIGN KEY (coach_id) REFERENCES coachs(coach_id) ON DELETE CASCADE,
    FOREIGN KEY (discipline_id) REFERENCES disciplines(discipline_id) ON DELETE RESTRICT,
    INDEX idx_sportif (sportif_id),
    INDEX idx_coach (coach_id),
    INDEX idx_date (date_seance),
    INDEX idx_statut (statut)
) ENGINE=InnoDB;

-- Insertion disciplines
INSERT INTO disciplines (nom, description) VALUES 
('Football', 'Sport collectif'),
('Tennis', 'Sport de raquette'),
('Natation', 'Sport aquatique'),
('Athlétisme', 'Course et saut'),
('Boxe', 'Sport de combat'),
('Préparation physique', 'Renforcement musculaire'),
('Yoga', 'Souplesse et bien-être'),
('Basketball', 'Sport collectif'),
('Musculation', 'Force et masse musculaire');

-- Données de test
-- Mot de passe: password123
INSERT INTO users (nom, prenom, email, role, password_hash, adresse, age, phone) VALUES
('Alami', 'Youssef', 'youssef@gmail.com', 'sportif', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Casablanca', 25, '0612345671'),
('Bennani', 'Karim', 'karim@coach.ma', 'coach', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Rabat', 35, '0622345671');

INSERT INTO sportifs (user_id, niveau) VALUES (1, 'débutant');
INSERT INTO coachs (user_id, niveau, annees_experience, tarif_horaire, bio) VALUES 
(2, 'expert', 10, 250.00, 'Coach professionnel avec 10 ans d\'expérience');

INSERT INTO disciplines_sportives (coach_id, discipline_id) VALUES (1, 1), (1, 6);

INSERT INTO disponibilites (coach_id, jour_semaine, heure_debut, heure_fin) VALUES
(1, 'lundi', '09:00:00', '12:00:00'),
(1, 'mercredi', '14:00:00', '18:00:00');