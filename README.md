# Campus activités

Application web de gestion et d'inscription aux activités du campus, réalisée en binôme dans le cadre du projet **BTS SIO SLAM** par **GASSAMA Mahamadou** et **NKANGA Abraham**.

## Fonctionnalités réalisées

- **Catalogue et consultation (`public/activites.php`, `public/activite.php`) :** affichage des activités à venir avec leur catégorie, lieu, date, capacité et nombre de places disponibles.
- **Gestion des comptes (`public/inscription.php`, `public/connexion.php`, `public/deconnexion.php`) :** création de compte avec hachage sécurisé des mots de passe (`password_hash`), connexion par session PHP et déconnexion.
- **Inscriptions des participants (`public/mes_inscriptions.php`) :** inscription en un clic à une activité dans la limite des places disponibles, consultation de ses réservations et désistement.
- **Gestion CRUD des activités (`public/creer_activite.php`, `public/modifier_activite.php`) :** création, modification et suppression d'activités depuis l'interface web pour les utilisateurs connectés.

## Lancer le projet en local

1. Démarrer **MySQL / MariaDB** (via Wampserver).
2. Vérifier la présence du fichier `config/connexion.local.php` (copié depuis `config/connexion.exemple.php` avec vos identifiants MySQL).
3. Ouvrir un terminal à la racine du projet et lancer le serveur PHP intégré :
   ```bash
   php -S 127.0.0.1:8000