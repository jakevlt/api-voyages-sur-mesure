# CONTEXT — API REST « Voyages sur mesure » (Jake Volante, BTS SIO SLAM 2e année)

À lire en premier. Niveau : BTS 2e année → code simple, expliqué, une fonctionnalité à la fois, testée avant de passer à la suivante.

## État (02/12/2026)
- Fait : analyse de la base, conception (`docs/conception/`), squelette Symfony 7.4 + API Platform 5 + Doctrine ORM 3 + migrations + JWT (lexik) + rate limiter + CORS + MakerBundle (commit du 20/11).
- Pas encore fait : connexion à la base, entités, routes. `src/Entity`, `src/ApiResource`, `src/Controller` sont vides.
- Cahiers des charges : `docs/cahier-des-charges/cahier-des-charges-API.pdf` (contrat des routes § 6.1, base § 6.3, user stories API-01…15) et `cahier-des-charges-site-V03.pdf`.

## Environnement (Windows + XAMPP)
- Projet : `C:\Users\Utilisateur\Documents\api-voyages-sur-mesure`. Site de l'équipe : `...\Documents\voyage-poc-dev` (port 8000).
- À coller à chaque nouveau PowerShell :
  `$env:PHPRC = "C:\xampp\php"` puis `function php { & C:\xampp\php\php.exe @args }` et `function composer { & C:\xampp\php\php.exe C:\Users\Utilisateur\Documents\voyage-poc-dev\composer.phar @args }`
- Base : MariaDB 10.4 (XAMPP, affiché « MySQL »), base `site_vitrine` = export de l'équipe du 19/11.
- Lancer l'API : `php -S 127.0.0.1:8001 -t public` → doc sur http://127.0.0.1:8001/api/docs

## Base `site_vitrine` (noms EXACTS des colonnes — les entités doivent les reprendre)
- utilisateur (IdUser, Nom, Prenom, Login=email, Password, Contact, Telephone, Role, Admin_principal, Date_inscription, Date_suppression)
- simulation (IdSimulation, Date_soumission, Budget, Date_Depart, Date_Retour, Ville_Depart, Ville_Retour, Besoin_Specifique, Attentes, Animaux, Statut, Date_Envoie, #IdUser, #IdDestination, #IdTheme, #IdLogement, #IdTransport, #IdTypeSejour)
- destination (IdDestination, Ville, Region) · theme (IdTheme, Theme) · logement (IdLogement, Type_Logement) · transport (IdTransport, Type_Transport) · type_sejour (IdTypeSejour, Type_Sejour) · type_activite (IdType, Type) · voyageur (IdVoyageur, Type_Voyageur)
- inclu_type (#IdSimulation, #IdType) · inclu_voyageur (#IdSimulation, #IdVoyageur, nbre_voyageur) · journal_admin (IdJournal, Admin_nom, Action, Cible, Cible_type, Cible_id, Date_action, #IdAdmin)
- À AJOUTER par migration (API) : simulation_rapide (IdSimulationRapide, Budget, Duree, Email, Telephone, Consentement_rappel, Date_consentement, Code_reprise_hash, Date_creation, #IdDestination, #IdUser) ; utilisateur.Actif (défaut 1), utilisateur.Nb_echecs_connexion (défaut 0).
- Modèle utile : les entités du site dans `voyage-poc-dev/src/Entity` ont déjà le bon mapping (#[ORM\Column(name: 'IdUser')]…).

## Décisions
- Symfony + API Platform : même langage que le site (PHP), l'équipe pourra reprendre l'API.
- L'API partage la base du site : seulement des AJOUTS (tables/colonnes), jamais de suppression ni de renommage.
- Compte MySQL dédié `api_voyages` (droits SELECT/INSERT/UPDATE/DELETE) + `api_migrations` pour les migrations → `docs/base/comptes-mysql.sql`.
- Table de suivi des migrations propre à l'API : `api_migration_versions`.
- Application cliente : web pour l'instant (mobile plus tard, même API). Pas de Docker.

## Pièges
- NE JAMAIS lancer `doctrine:schema:update` : il modifierait/supprimerait les tables du site. Toujours passer par une migration relue.
- La migration `Version20261118120000` (réparation) est DÉJÀ dans la base du 19/11 → ne pas l'exécuter. La marquer comme faite :
  `php bin/console doctrine:migrations:version "DoctrineMigrations\Version20261118120000" --add`
- `.env` est sur GitHub : `JWT_PASSPHRASE` y est en clair → la déplacer dans `.env.local` (jamais commité) et régénérer les clés (`lexik:jwt:generate-keypair --overwrite`).
- `DATABASE_URL` de `.env` pointe sur PostgreSQL (valeur par défaut) → la vraie valeur va dans `.env.local` :
  `DATABASE_URL="mysql://api_voyages:api_dev_password@127.0.0.1:3306/site_vitrine?serverVersion=10.4.32-MariaDB&charset=utf8mb4"`
- Avertissements « Module … already loaded » / sodium manquant = mauvais php.ini (Scoop) → `$env:PHPRC` ci-dessus.
- `security.yaml` utilise encore `users_in_memory` → à remplacer par l'entité User (propriété `Login`).
- Sauvegarder la base (export phpMyAdmin) avant chaque migration.

## Prochaine étape
1. Connexion à la base : exécuter `docs/base/comptes-mysql.sql` dans phpMyAdmin, créer `.env.local`, tester `php bin/console dbal:run-sql "SELECT COUNT(*) FROM destination"`.
2. Marquer la migration du 18/11 comme faite (voir Pièges).
3. API-05 référentiels : entités `Destination`, `Theme`, `TypeActivite` en lecture seule (`#[ApiResource(operations: [new GetCollection(), new Get()])]`), routes `/api/destinations`, `/api/themes`, `/api/types-activite`, publiques. Tester dans /api/docs.
4. Puis API-01 connexion JWT (`POST /api/auth/connexion`, jeton 30 min, même message d'erreur login/mot de passe), API-02, API-03/04, API-06…
