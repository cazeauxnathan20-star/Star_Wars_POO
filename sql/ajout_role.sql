-- Ajout des rôles (admin / user) et hachage des mots de passe
-- A exécuter une seule fois dans phpMyAdmin sur la base starwars_db

ALTER TABLE utilisateur ADD role VARCHAR(20) NOT NULL DEFAULT 'user';

UPDATE utilisateur SET role = 'admin' WHERE pseudo = 'admin';

-- Les mots de passe sont maintenant hachés avec password_hash() en PHP
-- (les mots de passe restent les mêmes pour se connecter)
UPDATE utilisateur SET mot_de_passe = '$2y$12$97oc01cDaEu1JBItX7uxF.PipHxAeTKGk0QfzUiRTPD46Fb51WTB2' WHERE pseudo = 'admin';
UPDATE utilisateur SET mot_de_passe = '$2y$12$LFw1BQAyQ9TDGw0Ka18DJuOR.vfJwc0hxLM3vyXi4OjA4BZk2yyGS' WHERE pseudo = 'luke_fan';
UPDATE utilisateur SET mot_de_passe = '$2y$12$ljhSwqpEHsLSo4ba5KU4ouQgvwogc05.182D3sSUkzFll4xyVAfOW' WHERE pseudo = 'dark_side';
UPDATE utilisateur SET mot_de_passe = '$2y$12$.cjZo8N2dXEKf5ZqBkkW0eG.OSzPBrdOiU9CLoARvo5qRzqMOkNM.' WHERE pseudo = 'Nathan';
