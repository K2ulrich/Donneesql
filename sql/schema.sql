-- ============================================================
-- Script SQL : schema.sql
-- Activité n°4 — Volet B : Gestion des formations
-- Auteur : Konan Ulrich
-- Date   : Juin 2026
-- ============================================================

DROP DATABASE IF EXISTS gestion_formations;
CREATE DATABASE gestion_formations
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_formations;

-- ============================================================
-- TABLE apprenants
-- ============================================================
CREATE TABLE apprenants (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    nom                VARCHAR(80)  NOT NULL,
    prenom             VARCHAR(80)  NOT NULL,
    email              VARCHAR(150) NOT NULL UNIQUE,
    telephone          VARCHAR(30)  NULL,
    date_naissance     DATE         NULL,
    date_inscription   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_apprenants_nom (nom),
    INDEX idx_apprenants_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE formations
-- ============================================================
CREATE TABLE formations (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titre       VARCHAR(150) NOT NULL,
    description TEXT         NULL,
    niveau      ENUM('debutant','intermediaire','avance') NOT NULL,
    duree_heures INT         NOT NULL,
    
    CONSTRAINT chk_duree_positive CHECK (duree_heures > 0),
    INDEX idx_formations_niveau (niveau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE sessions
-- ============================================================
CREATE TABLE sessions (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    formation_id    INT NOT NULL,
    date_debut      DATE NOT NULL,
    date_fin        DATE NOT NULL,
    lieu            VARCHAR(150) NOT NULL DEFAULT 'En ligne',
    nombre_places   INT NOT NULL,
    
    CONSTRAINT fk_sessions_formation
        FOREIGN KEY (formation_id) REFERENCES formations(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT chk_dates_valides CHECK (date_fin >= date_debut),
    CONSTRAINT chk_places_positive CHECK (nombre_places > 0),
    
    INDEX idx_sessions_formation (formation_id),
    INDEX idx_sessions_dates (date_debut, date_fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE inscriptions (table associative N,N)
-- ============================================================
CREATE TABLE inscriptions (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id      INT NOT NULL,
    session_id        INT NOT NULL,
    date_inscription  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut            ENUM('en_attente','confirmee','annulee') NOT NULL DEFAULT 'en_attente',
    note_finale       DECIMAL(4,2) NULL,
    
    CONSTRAINT fk_inscriptions_apprenant
        FOREIGN KEY (apprenant_id) REFERENCES apprenants(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_inscriptions_session
        FOREIGN KEY (session_id) REFERENCES sessions(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT uq_inscription UNIQUE (apprenant_id, session_id),
    CONSTRAINT chk_note_valid CHECK (note_finale IS NULL OR (note_finale >= 0 AND note_finale <= 20)),
    
    INDEX idx_inscriptions_apprenant (apprenant_id),
    INDEX idx_inscriptions_session (session_id),
    INDEX idx_inscriptions_statut (statut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DONNÉES DE TEST
-- ============================================================

INSERT INTO apprenants (nom, prenom, email, telephone, date_naissance) VALUES
    ('Konan',      'Ulrich',      'ulrich.konan@example.com',    '0701020304', '1998-03-15'),
    ('Dupont',     'Alice',       'alice.dupont@example.com',    '0601112233', '1995-07-22'),
    ('Martin',     'Bob',         'bob.martin@example.com',      '0611223344', '1992-11-08'),
    ('Lefebvre',   'Carole',      'carole.lefebvre@example.com', '0622334455', '2000-01-30'),
    ('Nguyen',     'David',       'david.nguyen@example.com',    '0633445566', '1997-05-12'),
    ('Ben Ali',    'Amine',       'amine.benali@example.com',    '0644556677', '1999-09-18'),
    ('Moreau',     'Émilie',      'emilie.moreau@example.com',   '0655667788', '1996-12-03');

INSERT INTO formations (titre, description, niveau, duree_heures) VALUES
    ('Développement Web Full-Stack',
     'Formation complète couvrant HTML, CSS, JavaScript, PHP, MySQL et les bonnes pratiques de sécurité.',
     'debutant', 120),
    ('Bases de Données Avancées',
     'Conception de bases relationnelles, SQL avancé, optimisation, transactions et procédures stockées.',
     'intermediaire', 80),
    ('Sécurité Web & Pentest',
     'Audit de sécurité, injection SQL, XSS, CSRF, sécurisation d\'applications PHP/MySQL.',
     'avance', 60),
    ('Framework PHP Laravel',
     'Architecture MVC, Eloquent ORM, authentification, API REST avec Laravel 10+.',
     'intermediaire', 100);

INSERT INTO sessions (formation_id, date_debut, date_fin, lieu, nombre_places) VALUES
    (1, '2026-09-01', '2026-11-30', 'Tunis — Centre de formation Alpha', 25),
    (1, '2026-10-15', '2027-01-15', 'En ligne (Zoom)', 30),
    (2, '2026-09-15', '2026-11-15', 'Sfax — Campus Technologique', 20),
    (3, '2026-11-01', '2026-12-31', 'En ligne (Teams)', 15),
    (4, '2026-10-01', '2026-12-15', 'Sousse — Espace Coworking Beta', 18);

INSERT INTO inscriptions (apprenant_id, session_id, statut, note_finale) VALUES
    (1, 1, 'confirmee', 17.50),
    (2, 1, 'confirmee', 15.00),
    (3, 1, 'confirmee', NULL),
    (4, 1, 'en_attente', NULL),
    (1, 2, 'confirmee', NULL),
    (5, 2, 'confirmee', NULL),
    (6, 2, 'en_attente', NULL),
    (2, 3, 'confirmee', 18.25),
    (3, 3, 'confirmee', 14.50),
    (5, 3, 'annulee', NULL),
    (7, 4, 'confirmee', NULL),
    (4, 4, 'confirmee', NULL),
    (6, 5, 'confirmee', NULL),
    (7, 5, 'en_attente', NULL);

-- ============================================================
-- VUES
-- ============================================================
CREATE OR REPLACE VIEW vue_inscriptions_complete AS
SELECT 
    a.id AS apprenant_id,
    CONCAT(a.prenom, ' ', a.nom) AS apprenant,
    a.email,
    f.titre AS formation,
    f.niveau,
    s.date_debut,
    s.date_fin,
    s.lieu,
    i.statut,
    i.note_finale,
    i.date_inscription
FROM inscriptions i
JOIN apprenants a ON i.apprenant_id = a.id
JOIN sessions s ON i.session_id = s.id
JOIN formations f ON s.formation_id = f.id;

CREATE OR REPLACE VIEW vue_taux_remplissage AS
SELECT 
    s.id AS session_id,
    f.titre AS formation,
    s.lieu,
    s.nombre_places,
    COUNT(CASE WHEN i.statut = 'confirmee' THEN 1 END) AS inscrits_confirmes,
    s.nombre_places - COUNT(CASE WHEN i.statut = 'confirmee' THEN 1 END) AS places_restantes,
    ROUND(COUNT(CASE WHEN i.statut = 'confirmee' THEN 1 END) * 100.0 / s.nombre_places, 2) AS taux_remplissage
FROM sessions s
JOIN formations f ON s.formation_id = f.id
LEFT JOIN inscriptions i ON s.id = i.session_id
GROUP BY s.id, f.titre, s.lieu, s.nombre_places;