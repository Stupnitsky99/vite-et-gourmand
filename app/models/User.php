<?php

declare(strict_types=1);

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
        $sql = "SELECT * FROM utilisateurs
                WHERE email = :email LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM utilisateurs
                WHERE id = :id LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO utilisateurs
                (nom, prenom, email, telephone, adresse,
                 mot_de_passe, role)
                VALUES
                (:nom, :prenom, :email, :telephone, :adresse,
                 :mot_de_passe, 'utilisateur')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'adresse' => $data['adresse'],
            'mot_de_passe' => password_hash(
                $data['mot_de_passe'],
                PASSWORD_DEFAULT
            )
        ]);
    }

    public function updateProfile(int $id, array $data): bool
    {
        $sql = "UPDATE utilisateurs
                SET nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone,
                    adresse = :adresse
                WHERE id = :id
                AND actif = 1
                AND role = 'utilisateur'";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'telephone' => $data['telephone'],
            'adresse' => $data['adresse']
        ]);
    }

    public static function validateProfile(array $data): array
    {
        $errors = [];

        foreach ([
            'nom' => 100,
            'prenom' => 100,
            'email' => 150,
            'telephone' => 20,
            'adresse' => 255
        ] as $field => $max) {

            if (
                empty($data[$field]) ||
                mb_strlen($data[$field]) > $max
            ) {
                $errors[] = "Champ invalide : $field.";
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse email invalide.';
        }

        if (!preg_match('/^[0-9+().\s-]{7,20}$/', $data['telephone'])) {
            $errors[] = 'Numéro de téléphone invalide.';
        }

        return $errors;
    }

    public static function profileData(array $input): array
    {
        $data = [];

        foreach ([
            'nom',
            'prenom',
            'email',
            'telephone',
            'adresse'
        ] as $field) {

            $value = $input[$field] ?? '';

            $data[$field] = is_string($value)
                ? trim($value)
                : '';
        }

        $data['email'] = strtolower($data['email']);

        return $data;
    }
}