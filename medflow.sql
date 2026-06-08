-- =====================================================
-- medflow.sql  — Version corrigée
-- Ajout: user.password, doctor.status
-- =====================================================

CREATE DATABASE IF NOT EXISTS medflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medflow ;

drop  DATABASE medflow ;

-- =========================
-- TABLE ROLE
-- =========================
CREATE TABLE role (
    id_role  INT AUTO_INCREMENT PRIMARY KEY,
    nom_role VARCHAR(50) NOT NULL
);

-- =========================
-- TABLE USER
-- =========================
CREATE TABLE user (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    nom      VARCHAR(100) NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL DEFAULT '',   -- ← AJOUT
    role_id  INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES role(id_role)
);

-- =========================
-- TABLE SPECIALITE
-- =========================
CREATE TABLE specialite (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    description TEXT
);

-- =========================
-- TABLE PATIENT
-- =========================
CREATE TABLE patient (
    id_patient INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL UNIQUE,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);

-- =========================
-- TABLE DOCTOR
-- =========================
CREATE TABLE doctor (
    id_doctor    INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL UNIQUE,
    specialite_id INT NOT NULL,
    status       VARCHAR(20) DEFAULT 'actif',    -- ← AJOUT
    FOREIGN KEY (user_id)      REFERENCES user(id)       ON DELETE CASCADE,
    FOREIGN KEY (specialite_id) REFERENCES specialite(id)
);

-- =========================
-- TABLE ADMIN
-- =========================
CREATE TABLE admin (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
);

-- =========================
-- TABLE DISPONIBILITE
-- =========================
CREATE TABLE disponibilite (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATETIME NOT NULL,
    date_fin   DATETIME NOT NULL,
    disponible BOOLEAN  DEFAULT TRUE,
    id_medcin  INT NOT NULL,
    FOREIGN KEY (id_medcin) REFERENCES doctor(id_doctor)
);

-- =========================
-- TABLE RENDEZVOUS
-- =========================
CREATE TABLE rendezvous (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    statut           VARCHAR(50) DEFAULT 'en_attente',
    dateCreation     DATETIME    DEFAULT CURRENT_TIMESTAMP,
    patient_id       INT NOT NULL,
    disponibilite_id INT NOT NULL,
    FOREIGN KEY (patient_id)       REFERENCES patient(id_patient),
    FOREIGN KEY (disponibilite_id) REFERENCES disponibilite(id)
);

-- =========================
-- TABLE ORDONNANCE
-- =========================
CREATE TABLE ordonnance (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    contenu       TEXT NOT NULL,
    dateCreation  DATETIME DEFAULT CURRENT_TIMESTAMP,
    rendezVous_id INT NOT NULL,
    FOREIGN KEY (rendezVous_id) REFERENCES rendezvous(id)
);

-- =====================================================
-- DONNÉES DE TEST
-- NOTE: Les mots de passe sont hashés via password_hash('password', PASSWORD_DEFAULT)
-- Mot de passe de test pour tous les comptes : "password"
-- =====================================================

INSERT INTO role (nom_role) VALUES ('Admin'), ('Doctor'), ('Patient');

INSERT INTO specialite (nom, description) VALUES
('Cardiologue',   'Spécialiste du cœur'),
('Dermatologue',  'Spécialiste de la peau'),
('Pédiatre',      'Spécialiste des enfants'),
('Généraliste',   'Médecin général');

-- Mot de passe "password" hashé
INSERT INTO user (nom, email, password, role_id) VALUES
('Admin One',       'admin@medflow.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Dr Hassan',       'hassan@medflow.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
('Dr Sara',         'sara@medflow.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
('Yassine Patient', 'yassine@medflow.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3),
('Omar Patient',    'omar@medflow.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3),
('Salma Patient',   'salma@medflow.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3);

INSERT INTO admin  (user_id) VALUES (1);
INSERT INTO doctor (user_id, specialite_id, status) VALUES (2, 1, 'actif'), (3, 2, 'actif');
INSERT INTO patient (user_id) VALUES (4), (5), (6);

INSERT INTO disponibilite (date_debut, date_fin, disponible, id_medcin) VALUES
('2026-06-10 09:00:00', '2026-06-10 10:00:00', TRUE,  1),
('2026-06-10 10:00:00', '2026-06-10 11:00:00', FALSE, 1),
('2026-06-10 11:00:00', '2026-06-10 12:00:00', TRUE,  1),
('2026-06-11 09:00:00', '2026-06-11 10:00:00', TRUE,  1),
('2026-06-11 10:00:00', '2026-06-11 11:00:00', FALSE, 1),
('2026-06-12 09:00:00', '2026-06-12 10:00:00', TRUE,  2),
('2026-06-12 10:00:00', '2026-06-12 11:00:00', TRUE,  2),
('2026-06-13 14:00:00', '2026-06-13 15:00:00', TRUE,  2),
('2026-06-13 15:00:00', '2026-06-13 16:00:00', FALSE, 2);

INSERT INTO rendezvous (statut, dateCreation, patient_id, disponibilite_id) VALUES
('en_attente', '2026-06-09 08:30:00', 1, 1),
('confirme',   '2026-06-09 09:15:00', 1, 2),
('annule',     '2026-06-09 10:00:00', 2, 3),
('en_attente', '2026-06-10 11:20:00', 2, 4),
('en_attente', '2026-06-10 14:45:00', 3, 5),
('en_attente', '2026-06-11 09:00:00', 1, 6),
('confirme',   '2026-06-11 09:30:00', 2, 7);

INSERT INTO ordonnance (contenu, rendezVous_id) VALUES
('Paracetamol 500mg - 3 jours', 2),
('Amoxicilline 1g - 7 jours',   7);
