-- ---------------------6E---------------------------
DROP TABLE IF EXISTS utilisateur;
CREATE TABLE utilisateur (
    uNom VARCHAR(20),
    uMotDePasse VARCHAR(20),
    uRole VARCHAR(10),
    uMeilleurScore INT(3) DEFAULT 0,
    PRIMARY KEY (uNom)
);


INSERT INTO utilisateur (uNom, uMotDePasse, uRole, uMeilleurScore) VALUES
('sio', 'sio', 'admin', 56),
('root', 'root', 'admin', 21),
('bob', '123', 'user', 45),
('alice', '456', 'user', 36);

COMMIT;