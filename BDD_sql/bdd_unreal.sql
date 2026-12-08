-- 1. TABLES
 
CREATE DATABASE bdd_unreal_groupe1
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
 
USE bdd_unreal_groupe1;
 
 
CREATE TABLE participants (
    id_participant INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    sexe VARCHAR(1),
    date_naissance DATE,
    telephone VARCHAR(15),
    ville VARCHAR(50),
    mail VARCHAR(100)
);


CREATE TABLE jeux_roles (
    id_jeu INT AUTO_INCREMENT PRIMARY KEY,
    nom_jeu VARCHAR(50) NOT NULL,
    theme_jeu VARCHAR(50) NOT NULL,
    description TEXT
);


CREATE TABLE jouer ( 
    id_participant INT,
    id_jeu INT,
    PRIMARY KEY (id_participant, id_jeu),
    FOREIGN KEY (id_participant) REFERENCES participants(id_participant),
    FOREIGN KEY (id_jeu) REFERENCES jeux_roles(id_jeu)
);


CREATE TABLE utilisateurs (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(50)
);

-- 2. INSERTIONS
 
 
-- 3. UTILISATEUR SQL ET DONNÉES DE TEST