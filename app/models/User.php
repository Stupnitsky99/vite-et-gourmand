<?php

require_once __DIR__ . '/../config/Database.php';

class User
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM utilisateurs WHERE email = :email LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO utilisateurs
                (nom, prenom, email, telephone, adresse, mot_de_passe, role)
                VALUES
                (:nom, :prenom, :email, :telephone, :adresse, :mot_de_passe, 'utilisateur')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'adresse' => $data['adresse'],
            'mot_de_passe' => password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
        ]);
    }
}