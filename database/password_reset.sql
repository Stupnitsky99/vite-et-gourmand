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