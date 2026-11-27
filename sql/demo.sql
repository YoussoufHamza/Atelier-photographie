-- Données de démonstration créées pour le portfolio.
USE sixteen_prod_portfolio;
SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO galerie (visuel) VALUES
    ('clair-obscur'),
    ('promesse-soir'),
    ('cote-silence'),
    ('scene-vivante'),
    ('silence-studio'),
    ('mains-alliance'),
    ('ombres-beton'),
    ('table-bougies'),
    ('voile-foret'),
    ('cretes-brume'),
    ('profil-nuit'),
    ('plis-dores');

INSERT INTO tarifs (pack, prix) VALUES
    ('essentiel', 750),
    ('premium', 1450),
    ('evenement', 2900);

INSERT INTO avis (pseudo, prestation, note, commentaire) VALUES
    ('Nora Démo', 'Portrait', 5, 'Dès les premières minutes, les indications m’ont mise à l’aise. Les portraits gardent des expressions naturelles et une lumière douce.'),
    ('Samir Démo', 'Mariage', 5, 'La sélection revient autant sur les petits gestes que sur la cérémonie. En parcourant les images, on retrouve vraiment le rythme de la journée.'),
    ('Lina Démo', 'Événement', 4, 'Le reportage restitue bien l’ambiance, même dans une salle sombre. J’ai surtout apprécié de retrouver des moments que je n’avais pas vus.'),
    ('Noé Démo', 'Paysage', 5, 'Les variations de lumière donnent du relief à la série. La composition laisse de la place au paysage et invite à regarder chaque détail.'),
    ('Inès Démo', 'Création artistique', 5, 'La préparation nous a permis de préciser le rendu. Le travail sur les ombres et les matières donne à la série une vraie cohérence.'),
    ('Adam Démo', 'Portrait', 4, 'Le choix des images était simple et la retouche a gardé la texture naturelle. J’aurais aimé essayer un décor supplémentaire, mais la série est réussie.');

INSERT INTO reservations (pseudo, prestation, jour, pack, prix_mad) VALUES
    ('Équipe Démo B', 'Mariage', DATE_ADD(CURRENT_DATE, INTERVAL 12 DAY), 'premium', 1450),
    ('Équipe Démo C', 'Événement', DATE_ADD(CURRENT_DATE, INTERVAL 19 DAY), 'evenement', 2900);

INSERT INTO contacts (pseudo, sujet, message) VALUES
    ('Équipe Démo A', 'Disponibilités', 'Je voudrais vérifier une disponibilité de démonstration.'),
    ('Équipe Démo B', 'Exemple de devis', 'Merci de me présenter les options possibles.');

COMMIT;
