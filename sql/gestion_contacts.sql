-- ============================================================
-- Script SQL : gestion_contacts.sql
-- Base de données simple pour exercice A4 (CRUD)
-- Tables : contacts + messages (relation 1,N avec CASCADE)
-- ============================================================

CREATE DATABASE IF NOT EXISTS gestion_contacts
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_contacts;

CREATE TABLE IF NOT EXISTS contacts (
    id          INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Identifiant unique du contact',
    nom         VARCHAR(100) NOT NULL COMMENT 'Nom complet du contact',
    email       VARCHAR(150) NOT NULL UNIQUE COMMENT 'Adresse email (unique)',
    telephone   VARCHAR(30)  NULL COMMENT 'Numéro de téléphone (optionnel)',
    ville       VARCHAR(80)  NULL COMMENT 'Ville de résidence (optionnel)',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date de création automatique'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Table principale des contacts';

CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Identifiant unique du message',
    contact_id  INT NOT NULL COMMENT 'Référence vers le contact (clé étrangère)',
    contenu     TEXT NOT NULL COMMENT 'Contenu textuel du message',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Date d\'envoi automatique',
    
    CONSTRAINT fk_messages_contact
        FOREIGN KEY (contact_id) REFERENCES contacts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Messages associés aux contacts';

CREATE INDEX idx_contacts_email ON contacts(email);
CREATE INDEX idx_messages_contact_id ON messages(contact_id);

INSERT INTO contacts (nom, email, telephone, ville) VALUES
    ('Alice Dupont',   'alice@example.com',   '22112233', 'Tunis'),
    ('Bob Martin',     'bob@example.com',     '55119988', 'Sfax'),
    ('Carole Lefebvre','carole@example.com',  '33114455', 'Sousse'),
    ('David Nguyen',   'david@example.com',   '44223366', 'Bizerte');

INSERT INTO messages (contact_id, contenu) VALUES
    (1, 'Bonjour, je souhaite plus d\'informations sur vos services.'),
    (1, 'Merci pour votre réponse rapide, je suis intéressée.'),
    (2, 'Pouvez-vous me contacter au plus vite ?'),
    (2, 'J\'ai bien reçu votre appel, merci.'),
    (3, 'Demande de devis pour un projet web.'),
    (4, 'Question technique concernant l\'hébergement.');