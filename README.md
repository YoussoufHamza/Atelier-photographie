# Sixteen Prod V2

Portfolio de photographie en PHP, HTML, CSS et JavaScript, avec une base MariaDB. La démonstration réunit une galerie filtrable avec agrandissement, des tarifs en MAD, des avis fictifs, un parcours de réservation avec récapitulatif et un formulaire de contact sans envoi de courriel.

L’administration permet de modifier la galerie et les tarifs, de suivre les indicateurs et de consulter les réservations, messages et avis de démonstration.

## Architecture

| Dossier | Rôle |
| --- | --- |
| `public/` | Pages accessibles par HTTP, feuilles de style, scripts et polices |
| `app/` | Logique PHP, contrôleurs, authentification, accès aux données et vues |
| `sql/` | Schéma et jeux de données fictifs créés pour la démo |
| `bin/` | Configuration locale du mot de passe et préparation des photos |

PHP 8.2 avec `mysqli` et MariaDB 10.4 ou version compatible. GD avec WebP sert à préparer les photos. L’application utilise les polices Inter et Playfair Display. Leurs licences SIL OFL sont fournies dans `public/assets/fonts/`.

## Installation locale

Garder le dossier du projet hors d’un répertoire déjà servi par Apache. La racine HTTP doit pointer sur `public/`.

1. Créer une base neuve appelée `sixteen_prod_portfolio`, en `utf8mb4`. Sous un compte d’installation, importer `sql/schema.sql` puis `sql/demo.sql` une seule fois. Par exemple, dans le client MariaDB ouvert depuis la racine du projet, utiliser `SOURCE sql/schema.sql` puis `SOURCE sql/demo.sql`. Les fichiers ciblent cette base et les valeurs seedées sont fictives.
2. Créer un compte MariaDB dédié, limité à cette base et à la machine locale. Accorder les droits table par table indiqués ci-dessous. 
3. Copier `config.example.json` vers `config.local.json` et renseigner le compte MariaDB et son mot de passe. Le port par défaut est 3308. Protéger le fichier local par les permissions du système.
4. Créer le mot de passe d’administration avec `./bin/Definir-MotDePasse.ps1` dans PowerShell. On peut préciser le chemin avec `-Php C:\xampp\php\php.exe`. Sous Bash, utiliser la saisie masquée ci-dessous. Le mot de passe doit faire 12 à 72 octets UTF-8 sans caractères de contrôle. Aucun identifiant utilisateur n’est requis dans le formulaire d’administration.
5. Démarrer le serveur PHP depuis la racine avec `php -d display_errors=0 -S 127.0.0.1:8080 -t public`. Ouvrir `http://127.0.0.1:8080/` ou `http://127.0.0.1:8080/admin.php` pour l’administration. Si PHP n’est pas dans le PATH, remplacer `php` par son chemin local.

```bash
read -rs -p 'Mot de passe administrateur : ' SIXTEEN_PASSWORD
printf '\n'
printf '%s' "$SIXTEEN_PASSWORD" | php bin/configurer-admin.php
unset SIXTEEN_PASSWORD
```

| Table | Droits du compte applicatif |
| --- | --- |
| `galerie` | SELECT, INSERT, DELETE |
| `tarifs` | SELECT, INSERT, UPDATE, DELETE |
| `avis`, `reservations`, `contacts` | SELECT, INSERT |

## Photographies

Les douze références sont créditées par auteur et par lien sur `credits.php` et dans [CRÉDITS](CREDITS.md). Les photos de démonstration ne sont pas des réalisations de Sixteen Prod.

Le dépôt distribue les références. Pour reconstituer les visuels localement, télécharger les JPEG sur les pages des auteurs indiquées dans les crédits, les nommer avec le nom de fichier spécifié, puis lancer `php bin/preparer-photos.php chemin/vers/photos-source`. Choisir une définition dont la largeur est au moins celle indiquée dans les crédits. Les WebP générés dans `public/assets/photos/` restent locaux. En l’absence d’images, les emplacements et les crédits restent visibles.

## Sécurité et limites

L’application valide les données côté serveur, utilise des requêtes préparées pour les valeurs, échappe les données affichées et protège les actions POST avec des jetons CSRF. L’administration utilise `password_hash` avec `password_verify`, des cookies HttpOnly et SameSite, la régénération de la session et la vérification des droits sur chaque page protégée. Les tentatives de connexion sont limitées globalement et journalisées par type d’événement et date. Le processus PHP doit pouvoir écrire l’état et le journal dans `app/`. Aucun téléversement arbitraire n’est proposé.

La démo utilise des formulaires à choix fictifs, sans service de paiement ni envoi de courriel. Le serveur PHP intégré convient à la démonstration locale.
