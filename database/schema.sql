
-- ============================================
-- VITE & GOURMAND
-- Base de données : vite_et_gourmand
-- ============================================

-- 1. TABLE UTILISATEURS

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    adresse TEXT,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'employe', 'administrateur')
        NOT NULL DEFAULT 'utilisateur',
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- 2. TABLE THEMES

CREATE TABLE IF NOT EXISTS themes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE
);


-- 3. TABLE REGIMES

CREATE TABLE IF NOT EXISTS regimes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE
);


-- 4. TABLE MENUS

CREATE TABLE IF NOT EXISTS menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    theme_id INT NOT NULL,
    regime_id INT NOT NULL,
    nombre_personnes_min INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    conditions TEXT NOT NULL,
    stock_disponible INT NOT NULL DEFAULT 0,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_menus_theme
        FOREIGN KEY (theme_id)
        REFERENCES themes(id),

    CONSTRAINT fk_menus_regime
        FOREIGN KEY (regime_id)
        REFERENCES regimes(id),

    CONSTRAINT chk_menus_personnes
        CHECK (nombre_personnes_min > 0),

    CONSTRAINT chk_menus_prix
        CHECK (prix >= 0),

    CONSTRAINT chk_menus_stock
        CHECK (stock_disponible >= 0)
);


-- 5. TABLE PLATS

CREATE TABLE IF NOT EXISTS plats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    categorie ENUM('entree', 'plat', 'dessert') NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- 6. TABLE DE LIAISON MENU_PLATS

CREATE TABLE IF NOT EXISTS menu_plats (
    menu_id INT NOT NULL,
    plat_id INT NOT NULL,

    PRIMARY KEY (menu_id, plat_id),

    CONSTRAINT fk_menu_plats_menu
        FOREIGN KEY (menu_id)
        REFERENCES menus(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_menu_plats_plat
        FOREIGN KEY (plat_id)
        REFERENCES plats(id)
        ON DELETE CASCADE
);


-- 7. TABLE ALLERGENES

CREATE TABLE IF NOT EXISTS allergenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);


-- 8. TABLE DE LIAISON PLAT_ALLERGENES

CREATE TABLE IF NOT EXISTS plat_allergenes (
    plat_id INT NOT NULL,
    allergene_id INT NOT NULL,

    PRIMARY KEY (plat_id, allergene_id),

    CONSTRAINT fk_plat_allergenes_plat
        FOREIGN KEY (plat_id)
        REFERENCES plats(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_plat_allergenes_allergene
        FOREIGN KEY (allergene_id)
        REFERENCES allergenes(id)
        ON DELETE CASCADE
);


-- 9. TABLE MENU_IMAGES

CREATE TABLE IF NOT EXISTS menu_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    chemin VARCHAR(255) NOT NULL,
    texte_alternatif VARCHAR(255) NOT NULL,
    ordre_affichage INT NOT NULL DEFAULT 0,

    CONSTRAINT fk_menu_images_menu
        FOREIGN KEY (menu_id)
        REFERENCES menus(id)
        ON DELETE CASCADE
);


-- 10. TABLE COMMANDES

CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    menu_id INT NOT NULL,

    nombre_personnes INT NOT NULL,
    date_prestation DATE NOT NULL,
    heure_livraison TIME NOT NULL,
    adresse_livraison TEXT NOT NULL,

    prix_menu DECIMAL(10,2) NOT NULL,
    frais_livraison DECIMAL(10,2) NOT NULL DEFAULT 0,
    reduction DECIMAL(10,2) NOT NULL DEFAULT 0,
    prix_total DECIMAL(10,2) NOT NULL,

    statut VARCHAR(50) NOT NULL DEFAULT 'en attente',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    motif_annulation TEXT NULL,
    mode_contact_annulation ENUM('telephone', 'email') NULL,
    date_annulation DATETIME NULL,

    CONSTRAINT fk_commandes_utilisateur
        FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateurs(id),

    CONSTRAINT fk_commandes_menu
        FOREIGN KEY (menu_id)
        REFERENCES menus(id),

    CONSTRAINT chk_commandes_personnes
        CHECK (nombre_personnes > 0),

    CONSTRAINT chk_commandes_prix
        CHECK (
            prix_menu >= 0
            AND frais_livraison >= 0
            AND reduction >= 0
            AND prix_total >= 0
        )
);


-- 11. TABLE HISTORIQUE_STATUTS

CREATE TABLE IF NOT EXISTS historique_statuts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    statut VARCHAR(50) NOT NULL,
    date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_historique_statuts_commande
        FOREIGN KEY (commande_id)
        REFERENCES commandes(id)
        ON DELETE CASCADE
);


-- 12. TABLE AVIS

CREATE TABLE IF NOT EXISTS avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    commande_id INT NOT NULL,
    note INT NOT NULL,
    commentaire TEXT NOT NULL,
    statut ENUM('en_attente', 'valide', 'refuse')
        NOT NULL DEFAULT 'en_attente',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_avis_utilisateur
        FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateurs(id),

    CONSTRAINT fk_avis_commande
        FOREIGN KEY (commande_id)
        REFERENCES commandes(id),

    CONSTRAINT chk_avis_note
        CHECK (note BETWEEN 1 AND 5),

    CONSTRAINT uq_avis_commande
        UNIQUE (commande_id)
);


-- 13. TABLE HORAIRES

CREATE TABLE IF NOT EXISTS horaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jour ENUM(
        'lundi',
        'mardi',
        'mercredi',
        'jeudi',
        'vendredi',
        'samedi',
        'dimanche'
    ) NOT NULL UNIQUE,

    heure_ouverture TIME DEFAULT NULL,
    heure_fermeture TIME DEFAULT NULL,
    ferme BOOLEAN NOT NULL DEFAULT FALSE,

    CONSTRAINT chk_horaires
        CHECK (
            ferme = TRUE
            OR (
                heure_ouverture IS NOT NULL
                AND heure_fermeture IS NOT NULL
                AND heure_fermeture > heure_ouverture
            )
        )
);

CREATE TABLE IF NOT EXISTS password_resets (
    utilisateur_id INT NOT NULL PRIMARY KEY,

    token_hash CHAR(64)
        CHARACTER SET ascii COLLATE ascii_bin
        NOT NULL UNIQUE,

    expires_at DATETIME NOT NULL,

    created_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_password_resets_utilisateur
        FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateurs(id)
        ON DELETE CASCADE

) ENGINE=InnoDB;






