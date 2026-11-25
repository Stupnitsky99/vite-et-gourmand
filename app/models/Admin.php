<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Admin
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    // Vérifier les droits administrateur.
    public function isAdmin(int $userId): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT id
            FROM utilisateurs
            WHERE id = :id
              AND role = 'administrateur'
              AND actif = 1
        ");

        $stmt->execute(['id' => $userId]);

        return $stmt->fetchColumn() !== false;
    }

    // Récupérer les comptes employés.
    public function findEmployees(): array
    {
        $stmt = $this->pdo->query("
            SELECT id,
                   nom,
                   prenom,
                   email,
                   actif,
                   date_creation
            FROM utilisateurs
            WHERE role = 'employe'
            ORDER BY actif DESC, nom ASC, prenom ASC
        ");

        return $stmt->fetchAll();
    }

    // Vérifier si une adresse email existe.
    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT id
            FROM utilisateurs
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->execute(['email' => $email]);

        return $stmt->fetchColumn() !== false;
    }

    // Créer un compte employé.
    public function createEmployee(array $data): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO utilisateurs (
                nom,
                prenom,
                email,
                mot_de_passe,
                role,
                actif
            ) VALUES (
                :nom,
                :prenom,
                :email,
                :mot_de_passe,
                'employe',
                1
            )
        ");

        $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'mot_de_passe' => password_hash(
                $data['mot_de_passe'],
                PASSWORD_DEFAULT
            )
        ]);
    }

    // Activer ou désactiver uniquement un employé.
    public function setEmployeeActive(
        int $employeeId,
        bool $active
    ): void {
        $stmt = $this->pdo->prepare("
            UPDATE utilisateurs
            SET actif = :actif
            WHERE id = :id
              AND role = 'employe'
        ");

        $stmt->execute([
            'actif' => $active ? 1 : 0,
            'id' => $employeeId
        ]);

        if ($stmt->rowCount() === 0) {
            $stmt = $this->pdo->prepare("
                SELECT id
                FROM utilisateurs
                WHERE id = :id
                  AND role = 'employe'
            ");

            $stmt->execute(['id' => $employeeId]);

            if ($stmt->fetchColumn() === false) {
                throw new RuntimeException(
                    'Compte employé introuvable.'
                );
            }
        }
    }

    // Indicateurs de gestion MySQL.
    public function getStatistics(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                (
                    SELECT COUNT(*)
                    FROM utilisateurs
                    WHERE role = 'employe'
                      AND actif = 1
                ) AS employes_actifs,

                (
                    SELECT COUNT(*)
                    FROM utilisateurs
                    WHERE role = 'employe'
                      AND actif = 0
                ) AS employes_inactifs,

                (
                    SELECT COUNT(*)
                    FROM utilisateurs
                    WHERE role = 'utilisateur'
                ) AS clients,

                (
                    SELECT COUNT(*)
                    FROM menus
                ) AS menus
        ");

        return $stmt->fetch();
    }
}