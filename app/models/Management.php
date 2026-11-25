<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Management
{
    private PDO $pdo;

    public const JOURS = [
        'lundi',
        'mardi',
        'mercredi',
        'jeudi',
        'vendredi',
        'samedi',
        'dimanche'
    ];

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    // ==========================================
    // GESTION DES HORAIRES
    // ==========================================

    public function findHoraires(): array
    {
        $stmt = $this->pdo->query("
            SELECT *
            FROM horaires
        ");

        $horaires = [];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $horaire) {
            $horaires[$horaire['jour']] = $horaire;
        }

        return $horaires;
    }

    public function saveHoraires(array $horaires): void
    {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                INSERT INTO horaires (
                    jour,
                    heure_ouverture,
                    heure_fermeture,
                    ferme
                ) VALUES (
                    :jour,
                    :ouverture,
                    :fermeture,
                    :ferme
                )
                ON DUPLICATE KEY UPDATE
                    heure_ouverture = VALUES(heure_ouverture),
                    heure_fermeture = VALUES(heure_fermeture),
                    ferme = VALUES(ferme)
            ");

            foreach ($horaires as $horaire) {
                $stmt->execute([
                    'jour' => $horaire['jour'],
                    'ouverture' => $horaire['ouverture'],
                    'fermeture' => $horaire['fermeture'],
                    'ferme' => $horaire['ferme']
                ]);
            }

            $this->pdo->commit();

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // ==========================================
    // GESTION DES AVIS
    // ==========================================

    public function findAvis(string $statut = ''): array
    {
        $sql = "
            SELECT a.*,
                   u.nom,
                   u.prenom,
                   m.titre AS menu_titre
            FROM avis a
            INNER JOIN utilisateurs u
                ON u.id = a.utilisateur_id
            INNER JOIN commandes c
                ON c.id = a.commande_id
            INNER JOIN menus m
                ON m.id = c.menu_id
        ";

        $params = [];

        if ($statut !== '') {
            $sql .= " WHERE a.statut = :statut";
            $params['statut'] = $statut;
        }

        $sql .= "
            ORDER BY
                CASE WHEN a.statut = 'en_attente'
                     THEN 0 ELSE 1 END,
                a.date_creation DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function moderateAvis(
        int $id,
        string $statut
    ): void {
        if (!in_array($statut, ['valide', 'refuse'], true)) {
            throw new InvalidArgumentException(
                'Statut invalide.'
            );
        }

        $stmt = $this->pdo->prepare("
            UPDATE avis
            SET statut = :statut
            WHERE id = :id
              AND statut = 'en_attente'
        ");

        $stmt->execute([
            'id' => $id,
            'statut' => $statut
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                'Avis introuvable ou déjà traité.'
            );
        }
    }
}
