-- ============================================================
-- BASE DE DONNÉES : supercar_db
-- BTS SIO 2024-26 | MCCI Business School
-- Prestataire : MultiSys SSII
-- ============================================================
-- Tables :
--   1. marques         → les marques de voitures
--   2. voitures        → le catalogue (lié aux marques)
--   3. clients         → comptes clients du site
--   4. demandes_essai  → réservations d'essai des clients
--   5. contacts        → messages du formulaire contact
--   6. services        → services proposés par SuperCar
--   7. admins          → comptes administrateurs (séparés des clients)
-- ============================================================

CREATE DATABASE IF NOT EXISTS supercar_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE supercar_db;

-- ============================================================
-- TABLE 1 : marques
-- Stocke les marques de voitures disponibles chez SuperCar
-- ============================================================
CREATE TABLE IF NOT EXISTS marques (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100)  NOT NULL,
    pays_origine VARCHAR(100) NOT NULL,
    description TEXT,
    actif       TINYINT(1)    DEFAULT 1,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 2 : voitures
-- Catalogue complet des véhicules, liés à une marque
-- ============================================================
CREATE TABLE IF NOT EXISTS voitures (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    marque_id   INT            NOT NULL,
    modele      VARCHAR(150)   NOT NULL,
    annee       YEAR           NOT NULL,
    categorie   ENUM('Berline','SUV','Sport','Électrique') NOT NULL,
    prix        DECIMAL(12,2)  NOT NULL,
    chevaux     INT,
    carburant   VARCHAR(50),
    couleur     VARCHAR(80),
    description TEXT,
    image_url   VARCHAR(255)   DEFAULT 'assets/images/cars/default.jpg',
    badge       VARCHAR(50),
    actif       TINYINT(1)     DEFAULT 1,
    created_at  DATETIME       DEFAULT CURRENT_TIMESTAMP,
    -- Clé étrangère : supprime les voitures si la marque est supprimée
    FOREIGN KEY (marque_id) REFERENCES marques(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE 3 : clients
-- Comptes des visiteurs inscrits sur le site
-- MOT DE PASSE : toujours hashé SHA-256, jamais en clair
-- ============================================================
CREATE TABLE IF NOT EXISTS clients (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    prenom       VARCHAR(100)  NOT NULL,
    nom          VARCHAR(100)  NOT NULL,
    email        VARCHAR(150)  UNIQUE NOT NULL,  -- UNIQUE : un email = un compte
    telephone    VARCHAR(30),
    mot_de_passe VARCHAR(255)  NOT NULL,          -- SHA-256 hash
    adresse      TEXT,
    actif        TINYINT(1)    DEFAULT 1,
    created_at   DATETIME      DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 4 : demandes_essai
-- Réservations d'essai soumises par les clients connectés
-- ============================================================
CREATE TABLE IF NOT EXISTS demandes_essai (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    client_id   INT  NOT NULL,
    voiture_id  INT  NOT NULL,
    date_essai  DATE NOT NULL,
    heure_essai TIME NOT NULL,
    statut      ENUM('En attente','Confirmé','Annulé','Terminé') DEFAULT 'En attente',
    message     TEXT,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    -- Clé étrangère vers clients
    FOREIGN KEY (client_id)  REFERENCES clients(id)  ON DELETE CASCADE,
    -- Clé étrangère vers voitures
    FOREIGN KEY (voiture_id) REFERENCES voitures(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE 5 : contacts
-- Messages reçus via le formulaire de contact du site
-- ============================================================
CREATE TABLE IF NOT EXISTS contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    prenom     VARCHAR(100) NOT NULL,
    nom        VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    telephone  VARCHAR(30),
    sujet      VARCHAR(200),
    message    TEXT         NOT NULL,
    statut     ENUM('Non lu','Lu','Traité') DEFAULT 'Non lu',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 6 : services
-- Services proposés par SuperCar (gérés depuis l'admin)
-- ============================================================
CREATE TABLE IF NOT EXISTS services (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titre       VARCHAR(200) NOT NULL,
    description TEXT,
    icone       VARCHAR(10),
    actif       TINYINT(1)   DEFAULT 1
);

-- ============================================================
-- TABLE 7 : admins
-- Comptes administrateurs — SÉPARÉS des clients
-- Accessible uniquement depuis admin/login.php
-- ============================================================
CREATE TABLE IF NOT EXISTS admins (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    username           VARCHAR(100) UNIQUE NOT NULL,
    mot_de_passe       VARCHAR(255) NOT NULL,  -- SHA-256 hash
    nom_complet        VARCHAR(200),
    role               ENUM('super_admin','moderateur') DEFAULT 'moderateur',
    derniere_connexion DATETIME,
    created_at         DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- PROCÉDURE STOCKÉE : GetStatsDashboard
-- Appelée dans admin/dashboard.php pour afficher les stats
-- Retourne les compteurs en une seule requête
-- ============================================================
DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS GetStatsDashboard()
BEGIN
    SELECT
        (SELECT COUNT(*) FROM voitures       WHERE actif = 1)          AS total_voitures,
        (SELECT COUNT(*) FROM demandes_essai WHERE statut = 'En attente') AS essais_en_attente,
        (SELECT COUNT(*) FROM demandes_essai WHERE statut = 'Confirmé')   AS essais_confirmes,
        (SELECT COUNT(*) FROM contacts       WHERE statut = 'Non lu')     AS messages_non_lus,
        (SELECT COUNT(*) FROM clients        WHERE actif = 1)            AS total_clients,
        (SELECT COUNT(*) FROM marques        WHERE actif = 1)            AS total_marques;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER : after_essai_insert
-- S'exécute automatiquement après chaque nouvelle demande d'essai
-- Objectif : journaliser les nouvelles demandes pour l'admin
-- ============================================================

-- Table de log utilisée par le trigger
CREATE TABLE IF NOT EXISTS log_essais (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    essai_id    INT,
    action      VARCHAR(50),
    effectue_le DATETIME DEFAULT CURRENT_TIMESTAMP
);

DELIMITER $$
CREATE TRIGGER IF NOT EXISTS after_essai_insert
AFTER INSERT ON demandes_essai
FOR EACH ROW
BEGIN
    -- À chaque nouvelle demande, on enregistre son ID et l'action
    INSERT INTO log_essais (essai_id, action)
    VALUES (NEW.id, 'NOUVELLE_DEMANDE');
END$$
DELIMITER ;

-- ============================================================
-- DONNÉES : Marques (3 marques comme demandé)
-- ============================================================
INSERT INTO marques (nom, pays_origine, description) VALUES
('BMW',           'Allemagne', 'Bayerische Motoren Werke — Excellence bavaroise depuis 1916.'),
('Mercedes-Benz', 'Allemagne', 'Le summum du luxe et de l\'ingénierie automobile mondiale.'),
('Toyota',        'Japon',     'Fiabilité légendaire et pionnier de l\'hybride mondial.');

-- ============================================================
-- DONNÉES : Voitures (3 par marque = 9 voitures au total)
-- ============================================================
INSERT INTO voitures (marque_id, modele, annee, categorie, prix, chevaux, carburant, couleur, description, badge) VALUES
-- BMW (marque_id = 1)
(1, 'Série 5 530i',    2025, 'Berline',    2500000, 245, 'Essence',    'Blanc Alpin',   'La berline executive par excellence. Confort et dynamisme réunis.',           'NOUVEAU'),
(1, 'X5 xDrive40i',   2024, 'SUV',        4100000, 340, 'Essence',    'Noir Saphir',   'Le SUV luxueux qui redéfinit l\'espace et la performance.',                  'BEST-SELLER'),
(1, 'M3 Competition', 2025, 'Sport',      5200000, 510, 'Essence',    'Rouge Toronto', 'La berline sport ultime. Performances de circuit, confort de route.',        'SPORT'),
-- Mercedes-Benz (marque_id = 2)
(2, 'Classe C 220d',   2025, 'Berline',   2800000, 197, 'Diesel',     'Gris Sélénite', 'Élégance et sophistication dans chaque détail. L\'art de conduire.',         'PREMIUM'),
(2, 'GLC 300 4MATIC',  2024, 'SUV',      3600000, 258, 'Essence',    'Blanc Polaire', 'Le SUV qui allie luxe et polyvalence avec une finesse remarquable.',         'EXCLUSIF'),
(2, 'EQS 450+',        2025, 'Électrique',5800000, 333, 'Électrique', 'Bleu Spectral', 'Le futur du luxe électrique. Autonomie 780km, technologie MBUX Hyperscreen.','ECO'),
-- Toyota (marque_id = 3)
(3, 'Camry 2.5 Hybrid',2025, 'Berline',   1400000, 218, 'Hybride',    'Argent Lunaire','La référence mondiale en fiabilité et en économie de carburant.',            ''),
(3, 'RAV4 Hybrid',     2025, 'SUV',       1750000, 222, 'Hybride',    'Vert Everest',  'Le SUV hybride le plus vendu au monde. Robuste et économique.',              'OFFRE'),
(3, 'GR Supra A91',    2024, 'Sport',     3200000, 387, 'Essence',    'Jaune Advance', 'La renaissance de la légende Toyota. ADN course, âme de route.',            'SPORT');

-- ============================================================
-- DONNÉES : Admin
-- Mot de passe : admin2026 (hashé SHA-256)
-- ⚠️  CHANGER avant mise en ligne !
-- ============================================================
INSERT INTO admins (username, mot_de_passe, nom_complet, role) VALUES
('admin', SHA2('admin2026', 256), 'Administrateur SuperCar', 'super_admin');

-- ============================================================
-- DONNÉES : Clients de test
-- Mot de passe : client123 (hashé SHA-256)
-- ============================================================
INSERT INTO clients (prenom, nom, email, telephone, mot_de_passe) VALUES
('Ravi',  'Gobin', 'ravi.gobin@email.mu',  '+230 5700 0001', SHA2('client123', 256)),
('Priya', 'Nair',  'priya.nair@email.mu',  '+230 5700 0002', SHA2('client123', 256));

-- ============================================================
-- DONNÉES : Services
-- ============================================================
INSERT INTO services (titre, description, icone) VALUES
('Maintenance & SAV',    'Service après-vente complet par techniciens certifiés constructeur.',          '🔧'),
('Garantie Étendue',     'Protection jusqu\'à 3 ans sur toutes nos voitures neuves, pièces incluses.',  '🛡️'),
('Livraison à Domicile', 'Votre voiture livrée depuis nos 4 entrepôts directement chez vous.',          '🏠'),
('Financement Auto',     'Solutions de crédit auto dès 2.5%/an avec nos partenaires bancaires agréés.', '💳');
