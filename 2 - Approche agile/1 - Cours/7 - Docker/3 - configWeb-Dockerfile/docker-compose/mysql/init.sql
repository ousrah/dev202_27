CREATE DATABASE IF NOT EXISTS ismo;

USE ismo;

CREATE TABLE IF NOT EXISTS stagiaire (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    filiere VARCHAR(50)
);

INSERT INTO stagiaire (nom, prenom, filiere)
VALUES
('Alami', 'Ahmed', 'Full Stack'),
('Amrani', 'Sara', 'Full Stack'),
('Bennani', 'Youssef', 'Full Stack'),
('Idrissi', 'Salma', 'Full Stack'),
('Alaoui', 'Omar', 'Full Stack');