
CREATE DATABASE IF NOT EXISTS ismotest;

USE ismotest;

CREATE TABLE IF NOT EXISTS stagaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150)
);

insert into stagaires values(
    1,'test','test2','test'
);
