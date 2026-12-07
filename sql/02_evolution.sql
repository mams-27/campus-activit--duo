
CREATE TABLE IF NOT EXISTS categorie (
                                         id_categorie INT AUTO_INCREMENT PRIMARY KEY,
                                         libelle VARCHAR(100) NOT NULL UNIQUE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS compte (
                                      id_compte INT AUTO_INCREMENT PRIMARY KEY,
                                      nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO categorie (id_categorie, libelle) VALUES
                                                  (1, 'Atelier'),
                                                  (2, 'Conférence & Rencontre'),
                                                  (3, 'Numérique & Code'),
                                                  (4, 'Vie du campus');


INSERT INTO compte (id_compte, nom, prenom, email, mot_de_passe) VALUES
    (1, 'Campus', 'Organisation', 'organisateur@campus.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');


ALTER TABLE activite
    ADD COLUMN etat VARCHAR(20) NOT NULL DEFAULT 'ouverte',
    ADD COLUMN id_categorie INT NOT NULL DEFAULT 1,
    ADD COLUMN id_organisateur INT NOT NULL DEFAULT 1;

UPDATE activite SET id_categorie = 1, id_organisateur = 1 WHERE id = 1;
UPDATE activite SET id_categorie = 3, id_organisateur = 1 WHERE id = 2;
UPDATE activite SET id_categorie = 2, id_organisateur = 1 WHERE id = 3;
UPDATE activite SET id_categorie = 4, id_organisateur = 1 WHERE id >= 4;

ALTER TABLE activite
    ADD CONSTRAINT fk_activite_categorie FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie),
    ADD CONSTRAINT fk_activite_organisateur FOREIGN KEY (id_organisateur) REFERENCES compte(id_compte);


CREATE TABLE IF NOT EXISTS inscription (
                                           id_compte INT NOT NULL,
                                           id_activite INT NOT NULL,
                                           date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                           PRIMARY KEY (id_compte, id_activite),
    CONSTRAINT fk_inscription_compte FOREIGN KEY (id_compte) REFERENCES compte(id_compte) ON DELETE CASCADE,
    CONSTRAINT fk_inscription_activite FOREIGN KEY (id_activite) REFERENCES activite(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;