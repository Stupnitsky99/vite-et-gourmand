-- VITE & GOURMAND
-- Données initiales de démonstration
-- À importer après schema.sql dans une base vide.

SET NAMES utf8mb4;

START TRANSACTION;

-- 1. Thèmes

INSERT INTO themes (id, libelle) VALUES
(1, 'Noël'),
(2, 'Pâques'),
(3, 'Événement familial'),
(4, 'Événement professionnel');

-- 2. Régimes

INSERT INTO regimes (id, libelle) VALUES
(1, 'Classique'),
(2, 'Végétarien'),
(3, 'Végétalien'),
(4, 'Sans gluten');

-- 3. Allergènes

INSERT INTO allergenes (id, nom) VALUES
(1, 'Gluten'),
(2, 'Lait'),
(3, 'Œufs'),
(4, 'Poissons'),
(5, 'Crustacés'),
(6, 'Fruits à coque'),
(7, 'Soja'),
(8, 'Moutarde'),
(9, 'Céleri'),
(10, 'Sésame'),
(11, 'Sulfites'),
(12, 'Arachides'),
(13, 'Lupin'),
(14, 'Mollusques');

-- 4. Plats

INSERT INTO plats
(id, nom, description, categorie, date_creation)
VALUES
(1, 'Foie gras maison',
 'Foie gras accompagné de pain grillé.',
 'entree', '2026-11-21 12:11:26'),

(2, 'Saumon fumé',
 'Saumon fumé et crème citronnée.',
 'entree', '2026-11-21 12:11:26'),

(3, 'Velouté de légumes',
 'Soupe de légumes de saison.',
 'entree', '2026-11-21 12:11:26'),

(4, 'Chapon rôti',
 'Chapon accompagné de pommes de terre.',
 'plat', '2026-11-21 12:11:26'),

(5, 'Risotto aux champignons',
 'Risotto crémeux aux champignons.',
 'plat', '2026-11-21 12:11:26'),

(6, 'Filet de bœuf',
 'Filet de bœuf et légumes de saison.',
 'plat', '2026-11-21 12:11:26'),

(7, 'Bûche de Noël',
 'Bûche traditionnelle au chocolat.',
 'dessert', '2026-11-21 12:11:26'),

(8, 'Tarte aux fruits',
 'Tarte aux fruits de saison.',
 'dessert', '2026-11-21 12:11:26'),

(9, 'Fondant au chocolat',
 'Fondant au chocolat noir.',
 'dessert', '2026-11-21 12:11:26');

-- 5. Menus

INSERT INTO menus
(
    id,
    titre,
    description,
    theme_id,
    regime_id,
    nombre_personnes_min,
    prix,
    conditions,
    stock_disponible,
    date_creation
)
VALUES
(
    1,
    'Menu de Noël Traditionnel',
    'Un menu festif avec des saveurs traditionnelles.',
    1, 1, 4, 120.00,
    'Commander au moins 7 jours à l''avance.',
    19,
    '2026-11-21 12:08:17'
),
(
    2,
    'Menu Végétarien Gourmand',
    'Une sélection de plats savoureux sans viande.',
    3, 2, 2, 65.00,
    'Commander au moins 48 heures à l''avance.',
    14,
    '2026-11-21 12:08:17'
),
(
    3,
    'Menu Réception Professionnelle',
    'Un menu raffiné pour vos événements professionnels.',
    4, 1, 10, 250.00,
    'Commander au moins 5 jours à l''avance.',
    7,
    '2026-11-21 12:08:17'
),
(
    4,
    'Menu découverte test',
    'Menu de démonstration.',
    3, 1, 1, 145.00,
    'Commander 48 heures à l''avance.',
    7,
    '2026-11-24 23:27:46'
);

-- 6. Associations menus / plats

INSERT INTO menu_plats (menu_id, plat_id) VALUES
(1, 1),
(1, 4),
(1, 7),
(2, 3),
(2, 5),
(2, 8),
(3, 2),
(3, 6),
(3, 9),
(4, 1),
(4, 6),
(4, 8);

-- 7. Associations plats / allergènes

INSERT INTO plat_allergenes (plat_id, allergene_id) VALUES
(1, 1),
(2, 4),
(4, 2),
(5, 2),
(7, 1),
(7, 2),
(7, 3),
(8, 1),
(8, 2),
(8, 3),
(9, 1),
(9, 2),
(9, 3);

-- 8. Images des menus
-- Textes alternatifs provisoires à vérifier.

INSERT INTO menu_images
(id, menu_id, chemin, texte_alternatif, ordre_affichage)
VALUES
(
    1,
    4,
    '/uploads/menus/52b361c6b319c41f98a4e4640d553c2a.jpg',
    'Photographie du menu découverte',
    0
),
(
    2,
    4,
    '/uploads/menus/2b32c3973d4a43aabcdb53064f7d742e.jpg',
    'Deuxième photographie du menu découverte',
    0
);

-- 9. Horaires d'ouverture

INSERT INTO horaires
(id, jour, heure_ouverture, heure_fermeture, ferme)
VALUES
(1, 'lundi',    '09:00:00', '18:00:00', 0),
(2, 'mardi',    '09:00:00', '18:00:00', 0),
(3, 'mercredi', '09:00:00', '18:00:00', 0),
(4, 'jeudi',    '09:00:00', '18:00:00', 0),
(5, 'vendredi', '09:00:00', '19:00:00', 0),
(6, 'samedi',   '09:00:00', '19:00:00', 0),
(7, 'dimanche', '09:00:00', '13:00:00', 0);

COMMIT;