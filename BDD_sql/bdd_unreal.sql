-- 1. TABLES
 
CREATE DATABASE bdd_unreal_groupe1
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
 
USE bdd_unreal_groupe1;
 
 
CREATE TABLE participants (
    id_participant INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    sexe VARCHAR(1),
    date_naissance DATE,
    telephone VARCHAR(15),
    ville VARCHAR(50),
    mail VARCHAR(100),
);
-- 2. INSERTIONS
 
 
-- 3. UTILISATEUR SQL ET DONNÉES DE TEST