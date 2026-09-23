# Sixteen Prod — V1 archivée

Cette version conserve le portfolio PHP d’origine, ses gabarits et sa gestion MariaDB. Les pages de galerie, de tarifs, d’avis, de réservation et de contact partent d’une base vide. Les contenus personnels, les anciennes coordonnées et les photographies originales ont été retirés. Le formulaire de contact enregistre les messages dans la base locale.

## Consultation locale

Utiliser PHP 8.2 avec mysqli, MariaDB et Apache sur une instance locale qui applique les protections des fichiers .htaccess. Servir une copie exportée du tag pour éviter d’exposer le dépôt Git. Certaines pages chargent les bibliothèques d’interface d’origine depuis leurs CDN.

1. Créer une base neuve `sixteen_prod_v1_archive` en UTF-8 et importer `sql/schema.sql`. Utiliser un compte dédié à cette seule base, avec SELECT, INSERT, UPDATE et DELETE.
2. Copier `config.example.php` vers `config.local.php` et renseigner le compte local. Utiliser un port adapté à l’instance de test. Le port par défaut est 3308.
3. Générer localement un hachage avec `password_hash` à partir d’un mot de passe neuf lu par une saisie masquée. Renseigner uniquement le hachage dans `admin_hash`.
4. Utiliser des données fictives et, pour la galerie, uniquement des images dont les droits sont établis.

La V1 est un instantané historique destiné à la consultation locale. Pour présenter le projet, utiliser la V2 qui dispose d’une racine HTTP dédiée et de protections applicatives supplémentaires.
