/* 
A copier dans SQL de phpMyAdmin 
TOUT COPIER !!
*/

CREATE DATABASE gestionNotes;
USE gestionNotes;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    genre ENUM('Homme', 'Femme') NOT NULL,
    password VARCHAR(255),
    role ENUM('etudiant', 'professeur', 'administrateur') DEFAULT 'etudiant',
    classe VARCHAR(50) DEFAULT NULL
);

CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    matiere VARCHAR(100),
    note FLOAT,
    appreciation VARCHAR(50),
    date_note DATE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
