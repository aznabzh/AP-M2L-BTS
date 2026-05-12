CREATE DATABASE IF NOT EXISTS m2l CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE m2l;

DROP TABLE IF EXISTS bulletin_paie;
DROP TABLE IF EXISTS contrat;
DROP TABLE IF EXISTS intervenant;
DROP TABLE IF EXISTS fonction;
DROP TABLE IF EXISTS structure_rattachement;

CREATE TABLE structure_rattachement (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_structure ENUM('m2l', 'ligue', 'club') NOT NULL,
    nom VARCHAR(120) NOT NULL,
    ville VARCHAR(100) DEFAULT '',
    actif TINYINT(1) NOT NULL DEFAULT 1
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE fonction (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT ''
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE intervenant (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(80) NOT NULL,
    prenom VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL,
    telephone VARCHAR(30) DEFAULT '',
    adresse VARCHAR(255) DEFAULT '',
    type_intervenant ENUM('salarie', 'benevole') NOT NULL,
    role_connexion ENUM('responsable_rh', 'salarie', 'benevole') NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    fonction_id INT NOT NULL,
    structure_id INT NOT NULL,
    date_arrivee DATE DEFAULT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_intervenant_fonction
        FOREIGN KEY (fonction_id) REFERENCES fonction(id),
    CONSTRAINT fk_intervenant_structure
        FOREIGN KEY (structure_id) REFERENCES structure_rattachement(id)
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contrat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intervenant_id INT NOT NULL,
    type_contrat VARCHAR(80) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE DEFAULT NULL,
    temps_travail VARCHAR(60) DEFAULT '',
    salaire_brut DECIMAL(10,2) NOT NULL,
    commentaire VARCHAR(255) DEFAULT '',
    CONSTRAINT fk_contrat_intervenant
        FOREIGN KEY (intervenant_id) REFERENCES intervenant(id)
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE bulletin_paie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contrat_id INT NOT NULL,
    mois TINYINT NOT NULL,
    annee SMALLINT NOT NULL,
    nom_original VARCHAR(255) NOT NULL,
    chemin_stockage VARCHAR(255) NOT NULL,
    date_upload DATETIME NOT NULL,
    UNIQUE KEY uk_bulletin_periode (contrat_id, mois, annee),
    CONSTRAINT fk_bulletin_contrat
        FOREIGN KEY (contrat_id) REFERENCES contrat(id)
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO structure_rattachement (type_structure, nom, ville) VALUES
('m2l', 'Maison des Ligues de Lorraine', 'Nancy'),
('ligue', 'Ligue de Handball Grand Est', 'Metz'),
('club', 'Club Nautique de Nancy', 'Nancy');

INSERT INTO fonction (libelle, description) VALUES
('Responsable RH', 'Gestion administrative des intervenants et des bulletins'),
('Educateur sportif', 'Intervenant salarie sur les activites sportives'),
('Animateur benevole', 'Soutien ponctuel aux clubs et aux ligues');

INSERT INTO intervenant (
    nom, prenom, email, telephone, adresse, type_intervenant, role_connexion,
    login, mot_de_passe, fonction_id, structure_id, date_arrivee, actif
) VALUES
(
    'Durand', 'Camille', 'camille.durand@m2l.local', '0300000001', '13 rue de la M2L, Nancy',
    'salarie', 'responsable_rh', 'rh.m2l',
    '$2y$10$/DJv53wXWL.S6def2ca11uhRZokkMEGOBL/ke1vRnmoiPjnM2J49K',
    1, 1, '2024-09-01', 1
),
(
    'Dupont', 'Alex', 'alex.dupont@m2l.local', '0300000002', '4 avenue des Sports, Metz',
    'salarie', 'salarie', 'salarie.dupont',
    '$2y$10$5PyNTyLEGPgChKxUmUvpvODcKoFC//qmMaJiNC1etWZ7GBpkgMike',
    2, 2, '2025-01-10', 1
),
(
    'Martin', 'Julie', 'julie.martin@m2l.local', '0300000003', '8 rue du Stade, Nancy',
    'benevole', 'benevole', 'benevole.martin',
    '$2y$10$5PyNTyLEGPgChKxUmUvpvODcKoFC//qmMaJiNC1etWZ7GBpkgMike',
    3, 3, '2025-02-15', 1
);

INSERT INTO contrat (
    intervenant_id, type_contrat, date_debut, date_fin, temps_travail, salaire_brut, commentaire
) VALUES
(
    1, 'CDI', '2024-09-01', NULL, 'Temps plein', 2800.00,
    'Responsable RH de la M2L'
),
(
    2, 'CDD', '2025-01-10', '2025-12-31', '35h', 2100.00,
    'Educateur sportif rattache a la ligue'
);
