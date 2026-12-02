-- Compte de DÉMONSTRATION pour tester la connexion (API-01) sur une base LOCALE.
-- Mot de passe : fourni à part (jamais dans le dépôt). Pour en choisir un autre :
--   php bin/console security:hash-password puis remplacer l'empreinte ci-dessous.
-- Haché en bcrypt comme le site : le compte fonctionne aussi sur le site.
-- À exécuter dans phpMyAdmin (onglet SQL) sur site_vitrine. Ne jamais l'utiliser en production.
INSERT INTO utilisateur (Login, Password, Prenom, Nom, Role, Date_inscription)
VALUES ('demo@voyages.test', '$2y$13$PqWjhQk0E2V1.ca8fonRuOK7uhGoNUUwqHNdC/xKBwoWJFzAE8SpO', 'Démo', 'Membre', 'user', CURDATE());