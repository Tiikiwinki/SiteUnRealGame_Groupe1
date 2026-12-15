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
    theme_jeu VARCHAR(50),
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
 INSERT INTO participants (nom, prenom, sexe, date_naissance, telephone, ville, mail) VALUES
('AGUINET', 'Maxence', 'M', '2005-07-26', '02 31 45 34 61', 'Caen', 'aguinem@gmail.com'),
('AVEL', 'Joyce', 'F', '2005-12-08', '03 12 42 36 54', 'Strasbourg', 'avelj@gmail.com'),
('BARBATIR', 'Tristan', 'M', '2005-03-06', '05 25 34 12 45', 'Bordeaux', 'barbatirt@gmail.com'),
('BATRIL', 'Nicolas', 'M', '2005-03-03', '02 33 12 09 11', 'Saint-Lô', 'batriln@gmail.com'),
('BENEAU', 'Fatima', 'F', '2005-01-15', '02 33 45 29 95', 'Coutances', 'beneauf@gmail.com'),
('BREAVOINE', 'Maxime', 'M', '2005-04-07', '02 33 74 12 34', 'Cherbourg', 'breavoinem@gmail.com'),
('BURELI', 'Martine', 'F', '2005-11-05', '02 31 31 23 22', 'Caen', 'burelim@gmail.com'),
('CHOUREAU', 'Kevin', 'M', '2005-12-24', '05 38 12 56 23', 'Toulouse', 'choureauk@gmail.com'),
('COMTE', 'Esteban', 'M', '2004-05-27', '05 47 26 12 58', 'Poitiers', 'comtee@gmail.com'),
('DUGRET', 'Marilyne', 'F', '2004-03-04', '01 25 36 45 33', 'Paris', 'dugretm@gmail.com'),
('ENALLIER', 'Mustapha', 'M', '2004-05-01', '01 78 56 48 95', 'Paris', 'enallierm@gmail.com');

INSERT INTO jeux_roles (nom_jeu, theme_jeu) VALUES
('Château Falkenstein', 'Fantastique'),
('L''Appel de Cthulhu', 'Horreur'),
('Tenebrae', 'Fantastique'),
('Deadlands', 'Horreur'),
('WarsaW', 'Science-Fiction'),
('Terra Incognita : Voyages aux pays de nulle part', 'Fantastique'),
('Cold City', 'Science-Fiction'),
('La Brigade Chimérique', 'Fantastique'),
('Keltia', 'Fantastique'),
('Qin', 'Historique'),
('Aventures dans le Monde Intérieur', 'Fantastique'),
('Yggdrasill', 'Fantastique'),
('Les Lames du Cardinal', 'Fantastique'),
('Magic', 'Fantastique');
 
-- 3. UTILISATEUR SQL ET DONNÉES DE TEST

CREATE USER 'user_unreal_g1'@'localhost' IDENTIFIED BY 'AZER123';
    GRANT SELECT,INSERT,UPDATE,DELETE ON bdd_unreal_groupe1.* TO 'user_unreal_g1'@'localhost';

INSERT INTO jouer (id_participant,id_jeu) VALUES (1,1), (1,2), (1,3), (2,1), (2,2), (3,1), (3,2);

INSERT INTO utilisateurs (login, mot_de_passe, role) VALUES ('admin', 'admin123', 'admin');