DROP DATABASE IF EXISTS veillehub ;

CREATE DATABASE veillehub ;

SHOW DATABASES ;

USE veillehub ;

CREATE Table Formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    Nom_Prenom VARCHAR(100) NOT NULL ,
    Email VARCHAR(150) NOT NULL UNIQUE
);

create table Sujets (
    id INT AUTO_INCREMENT PRIMARY KEY ,
    Titre VARCHAR(150) NOT NULL ,
    Catégorie VARCHAR(20) NOT NULL CHECK (Catégorie IN ("front","back","bdd","outils","soft_skills")) ,
    Description TEXT ,
    Difficulte INT NOT NULL CHECK (Difficulte IN (1 , 2 , 3)) ,
    Data_creation DATE NOT NULL DEFAULT (CURRENT_DATE) ,
    Formateur_id INT NOT NULL ,
    FOREIGN KEY (Formateur_id) REFERENCES Formateurs(id)
);

CREATE TABLE Apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Nom_Prenom VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE,
    Classe VARCHAR(50) DEFAULT 'A1'
);

CREATE TABLE Presentation (
    id INT AUTO_INCREMENT  PRIMARY KEY ,
    Apprenant_id INT NOT NULL ,
    Date_creation DATE NOT NULL ,
    Note INT NOT NULL ,
    Feedback TEXT ,
    Sujet_id INT NOT NULL ,
    FOREIGN KEY (Apprenant_id) REFERENCES Apprenants(id) ON DELETE CASCADE ,
    FOREIGN KEY (Sujet_id) REFERENCES Sujets(id)
);

